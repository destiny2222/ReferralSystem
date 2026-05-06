<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ReferralCode;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReferralCodeController extends Controller
{
    public function index(): View
    {
        $referralCodes = ReferralCode::latest()->paginate(20);

        return view('admin.referral_codes.index', compact('referralCodes'));
    }

    public function create(): View
    {
        return view('admin.referral_codes.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => 'required|string|unique:referral_codes,code|max:100',
            'owner_name' => 'required|string|max:255',
            'type' => 'required|string|in:agent,user,campaign',
            'usage_limit' => 'nullable|integer|min:1',
            'expires_at' => 'nullable|date|after:today',
        ]);

        ReferralCode::create($validated);

        return redirect()->route('admin.referral-codes.index')
            ->with('success', 'Referral code created successfully.');
    }

    public function edit(ReferralCode $referralCode): View
    {
        return view('admin.referral_codes.edit', compact('referralCode'));
    }

    public function update(Request $request, ReferralCode $referralCode): RedirectResponse
    {
        $validated = $request->validate([
            'code' => 'required|string|unique:referral_codes,code,'.$referralCode->id.'|max:100',
            'owner_name' => 'required|string|max:255',
            'type' => 'required|string|in:agent,user,campaign',
            'usage_limit' => 'nullable|integer|min:1',
            'expires_at' => 'nullable|date',
        ]);

        $referralCode->update($validated);

        return redirect()->route('admin.referral-codes.index')
            ->with('success', 'Referral code updated successfully.');
    }

    public function destroy(ReferralCode $referralCode): RedirectResponse
    {
        $referralCode->delete();

        return redirect()->route('admin.referral-codes.index')
            ->with('success', 'Referral code deleted successfully.');
    }

    public function toggle(ReferralCode $referralCode): RedirectResponse
    {
        $referralCode->update(['is_active' => ! $referralCode->is_active]);

        $status = $referralCode->is_active ? 'activated' : 'deactivated';

        return redirect()->route('admin.referral-codes.index')
            ->with('success', "Referral code {$status} successfully.");
    }

    public function usages(Request $request, ReferralCode $referralCode): View
    {
        $usages = $referralCode->usages()
            ->when($request->app_identifier, fn ($q, $v) => $q->where('app_identifier', $v))
            ->latest()
            ->paginate(20);

        return view('admin.referral_codes.usages', compact('referralCode', 'usages'));
    }
}
