<?php

namespace Tests\Feature;

use App\Models\ReferralCode;
use App\Models\ReferralUsage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReferralCodeApiTest extends TestCase
{
    use RefreshDatabase;

    private string $apiKey = 'test-api-key-12345';

    protected function setUp(): void
    {
        parent::setUp();
        config(['referral.api_key' => $this->apiKey]);
    }

    private function withApiKey(): array
    {
        return ['Authorization' => "Bearer {$this->apiKey}"];
    }

    // ── Auth ──────────────────────────────────────────────────────────────────

    public function test_unauthenticated_request_is_rejected(): void
    {
        $this->getJson('/api/v1/codes')->assertUnauthorized();
    }

    public function test_wrong_api_key_is_rejected(): void
    {
        $this->getJson('/api/v1/codes', ['Authorization' => 'Bearer wrong-key'])->assertUnauthorized();
    }

    // ── Index ─────────────────────────────────────────────────────────────────

    public function test_lists_all_referral_codes(): void
    {
        ReferralCode::factory()->count(3)->create();

        $this->getJson('/api/v1/codes', $this->withApiKey())
            ->assertOk()
            ->assertJsonCount(3, 'data');
    }

    public function test_filters_by_user_id(): void
    {
        ReferralCode::factory()->create(['user_id' => 'user-1']);
        ReferralCode::factory()->create(['user_id' => 'user-2']);

        $this->getJson('/api/v1/codes?user_id=user-1', $this->withApiKey())
            ->assertOk()
            ->assertJsonCount(1, 'data');
    }

    public function test_filters_by_type(): void
    {
        ReferralCode::factory()->create(['type' => 'premium']);
        ReferralCode::factory()->create(['type' => 'standard']);

        $this->getJson('/api/v1/codes?type=premium', $this->withApiKey())
            ->assertOk()
            ->assertJsonCount(1, 'data');
    }

    public function test_filters_by_is_active(): void
    {
        ReferralCode::factory()->create(['is_active' => true]);
        ReferralCode::factory()->inactive()->create();

        $this->getJson('/api/v1/codes?is_active=false', $this->withApiKey())
            ->assertOk()
            ->assertJsonCount(1, 'data');
    }

    // ── Store ─────────────────────────────────────────────────────────────────

    public function test_creates_a_referral_code(): void
    {
        $payload = [
            'user_id' => 'ext-user-99',
            'owner_name' => 'Jane Doe',
            'type' => 'affiliate',
            'usage_limit' => 10,
        ];

        $response = $this->postJson('/api/v1/codes', $payload, $this->withApiKey())
            ->assertCreated();

        $response->assertJsonFragment(['user_id' => 'ext-user-99', 'type' => 'affiliate']);
        $this->assertNotEmpty($response->json('data.code'));
        $this->assertDatabaseHas('referral_codes', ['user_id' => 'ext-user-99']);
    }

    public function test_creates_code_with_custom_code_string(): void
    {
        $this->postJson('/api/v1/codes', ['code' => 'MYCODE99'], $this->withApiKey())
            ->assertCreated()
            ->assertJsonPath('data.code', 'MYCODE99');
    }

    public function test_rejects_duplicate_code(): void
    {
        ReferralCode::factory()->create(['code' => 'DUPE1234']);

        $this->postJson('/api/v1/codes', ['code' => 'DUPE1234'], $this->withApiKey())
            ->assertUnprocessable();
    }

    public function test_rejects_past_expiry_date(): void
    {
        $this->postJson('/api/v1/codes', ['expires_at' => now()->subDay()->toIso8601String()], $this->withApiKey())
            ->assertUnprocessable();
    }

    // ── Show ──────────────────────────────────────────────────────────────────

    public function test_shows_a_referral_code(): void
    {
        $code = ReferralCode::factory()->create();

        $this->getJson("/api/v1/codes/{$code->id}", $this->withApiKey())
            ->assertOk()
            ->assertJsonPath('data.id', $code->id);
    }

    public function test_returns_404_for_missing_code(): void
    {
        $this->getJson('/api/v1/codes/999', $this->withApiKey())->assertNotFound();
    }

    // ── Update ────────────────────────────────────────────────────────────────

    public function test_updates_a_referral_code(): void
    {
        $code = ReferralCode::factory()->create(['is_active' => true]);

        $this->patchJson("/api/v1/codes/{$code->id}", ['is_active' => false], $this->withApiKey())
            ->assertOk()
            ->assertJsonPath('data.is_active', false);
    }

    // ── Destroy ───────────────────────────────────────────────────────────────

    public function test_deletes_a_referral_code(): void
    {
        $code = ReferralCode::factory()->create();

        $this->deleteJson("/api/v1/codes/{$code->id}", [], $this->withApiKey())->assertOk();
        $this->assertDatabaseMissing('referral_codes', ['id' => $code->id]);
    }

    // ── Redeem ────────────────────────────────────────────────────────────────

    public function test_redeems_a_valid_code(): void
    {
        $code = ReferralCode::factory()->create(['code' => 'WELCOME99', 'usage_limit' => 5, 'usage_count' => 0]);

        $payload = [
            'code' => 'WELCOME99',
            'referred_user_id' => 'new-user-42',
            'referred_user_name' => 'New User',
            'app_identifier' => 'my-app',
        ];

        $this->postJson('/api/v1/codes/redeem', $payload, $this->withApiKey())
            ->assertOk()
            ->assertJsonPath('referral_code.usage_count', 1);

        $this->assertDatabaseHas('referral_usages', ['referred_user_id' => 'new-user-42']);
        $this->assertDatabaseHas('referral_codes', ['id' => $code->id, 'usage_count' => 1]);
    }

    public function test_returns_404_when_redeeming_unknown_code(): void
    {
        $this->postJson('/api/v1/codes/redeem', ['code' => 'UNKNOWN'], $this->withApiKey())
            ->assertNotFound()
            ->assertJsonFragment(['message' => 'Referral code not found.']);
    }

    public function test_redeem_without_code_skips_referral(): void
    {
        $this->postJson('/api/v1/codes/redeem', ['referred_user_id' => 'new-user-42'], $this->withApiKey())
            ->assertOk()
            ->assertJson([
                'message' => 'No referral code provided.',
                'usage' => null,
                'referral_code' => null,
            ]);

        $this->assertDatabaseCount('referral_usages', 0);
    }

    public function test_cannot_redeem_inactive_code(): void
    {
        $code = ReferralCode::factory()->inactive()->create(['code' => 'INACTIVE1']);

        $this->postJson('/api/v1/codes/redeem', ['code' => 'INACTIVE1'], $this->withApiKey())
            ->assertUnprocessable()
            ->assertJsonFragment(['message' => 'This referral code is inactive.']);
    }

    public function test_cannot_redeem_expired_code(): void
    {
        $code = ReferralCode::factory()->expired()->create(['code' => 'EXPIRED1']);

        $this->postJson('/api/v1/codes/redeem', ['code' => 'EXPIRED1'], $this->withApiKey())
            ->assertUnprocessable()
            ->assertJsonFragment(['message' => 'This referral code has expired.']);
    }

    public function test_cannot_redeem_code_that_reached_limit(): void
    {
        $code = ReferralCode::factory()->limitReached()->create(['code' => 'LIMITED1']);

        $this->postJson('/api/v1/codes/redeem', ['code' => 'LIMITED1'], $this->withApiKey())
            ->assertUnprocessable()
            ->assertJsonFragment(['message' => 'This referral code has reached its usage limit.']);
    }

    public function test_unlimited_code_can_be_redeemed_multiple_times(): void
    {
        $code = ReferralCode::factory()->unlimited()->create(['code' => 'UNLIMITED1']);

        $this->postJson('/api/v1/codes/redeem', ['code' => 'UNLIMITED1', 'referred_user_id' => 'u1'], $this->withApiKey())->assertOk();
        $this->postJson('/api/v1/codes/redeem', ['code' => 'UNLIMITED1', 'referred_user_id' => 'u2'], $this->withApiKey())->assertOk();

        $this->assertDatabaseCount('referral_usages', 2);
    }

    // ── Usages ────────────────────────────────────────────────────────────────

    public function test_lists_usages_for_a_code(): void
    {
        $code = ReferralCode::factory()->create();
        ReferralUsage::factory()->count(3)->create(['referral_code_id' => $code->id]);

        $this->getJson("/api/v1/codes/{$code->id}/usages", $this->withApiKey())
            ->assertOk()
            ->assertJsonCount(3, 'data');
    }

    public function test_filters_usages_by_app_identifier(): void
    {
        $code = ReferralCode::factory()->create();
        ReferralUsage::factory()->create(['referral_code_id' => $code->id, 'app_identifier' => 'app-a']);
        ReferralUsage::factory()->create(['referral_code_id' => $code->id, 'app_identifier' => 'app-b']);

        $this->getJson("/api/v1/codes/{$code->id}/usages?app_identifier=app-a", $this->withApiKey())
            ->assertOk()
            ->assertJsonCount(1, 'data');
    }
}
