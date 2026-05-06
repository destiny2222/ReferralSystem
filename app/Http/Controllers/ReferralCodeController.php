<?php

namespace App\Http\Controllers;

use App\Http\Resources\ReferralCodeResource;
use App\Http\Resources\ReferralUsageResource;
use App\Models\ReferralCode;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class ReferralCodeController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $codes = ReferralCode::query()
            ->when($request->user_id, fn ($q, $v) => $q->where('user_id', $v))
            ->when($request->type, fn ($q, $v) => $q->where('type', $v))
            ->when($request->has('is_active'), fn ($q) => $q->where('is_active', filter_var($request->is_active, FILTER_VALIDATE_BOOLEAN)))
            ->latest()
            ->paginate($request->integer('per_page', 20));

        return ReferralCodeResource::collection($codes);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'code' => 'nullable|string|unique:referral_codes,code|max:100',
            'user_id' => 'nullable|string|max:255',
            'owner_name' => 'nullable|string|max:255',
            'type' => 'nullable|string|max:100',
            'usage_limit' => 'nullable|integer|min:1',
            'is_active' => 'nullable|boolean',
            'expires_at' => 'nullable|date|after:now',
        ]);

        $validated['code'] = $validated['code'] ?? strtoupper(Str::random(8));
        $validated['type'] = $validated['type'] ?? 'standard';

        $referralCode = ReferralCode::create($validated);

        return (new ReferralCodeResource($referralCode))->response()->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(ReferralCode $referralCode): ReferralCodeResource
    {
        return new ReferralCodeResource($referralCode);
    }

    public function update(Request $request, ReferralCode $referralCode): ReferralCodeResource
    {
        $validated = $request->validate([
            'owner_name' => 'sometimes|nullable|string|max:255',
            'type' => 'sometimes|string|max:100',
            'usage_limit' => 'sometimes|nullable|integer|min:1',
            'is_active' => 'sometimes|boolean',
            'expires_at' => 'sometimes|nullable|date',
        ]);

        $referralCode->update($validated);

        return new ReferralCodeResource($referralCode);
    }

    public function destroy(ReferralCode $referralCode): JsonResponse
    {
        $referralCode->delete();

        return response()->json(['message' => 'Referral code deleted.'], Response::HTTP_OK);
    }

    public function redeem(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'code' => 'nullable|string|max:100',
            'referred_user_id' => 'nullable|string|max:255',
            'referred_user_name' => 'nullable|string|max:255',
            'app_identifier' => 'nullable|string|max:255',
            'metadata' => 'nullable|array',
        ]);

        if (! $request->filled('code')) {
            return response()->json([
                'message' => 'No referral code provided.',
                'usage' => null,
                'referral_code' => null,
            ], Response::HTTP_OK);
        }

        $referralCode = ReferralCode::where('code', $validated['code'])->first();

        if (! $referralCode) {
            return response()->json(['message' => 'Referral code not found.'], Response::HTTP_NOT_FOUND);
        }

        unset($validated['code']);

        if (!$referralCode->isRedeemable()) {
            $reason = match (true) {
                ! $referralCode->is_active => 'This referral code is inactive.',
                $referralCode->isExpired() => 'This referral code has expired.',
                $referralCode->hasReachedLimit() => 'This referral code has reached its usage limit.',
                default => 'This referral code cannot be redeemed.',
            };

            return response()->json(['message' => $reason], Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        $usage = $referralCode->usages()->create($validated);
        $referralCode->increment('usage_count');

        return response()->json([
            'message' => 'Referral code redeemed successfully.',
            'usage' => new ReferralUsageResource($usage),
            'referral_code' => new ReferralCodeResource($referralCode->fresh()),
        ], Response::HTTP_OK);
    }

    public function usages(Request $request, ReferralCode $referralCode): AnonymousResourceCollection
    {
        $usages = $referralCode->usages()
            ->when($request->app_identifier, fn ($q, $v) => $q->where('app_identifier', $v))
            ->latest()
            ->paginate($request->integer('per_page', 20));

        return ReferralUsageResource::collection($usages);
    }
}
