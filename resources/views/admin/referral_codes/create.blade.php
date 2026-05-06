@extends('layouts.master')
@section('content')
    <div class="card w-100 position-relative overflow-hidden">
        <div class="px-4 py-3 border-bottom d-flex justify-content-between align-items-center">
            <h4 class="card-title mb-0">Create Referral Code</h4>
            <a href="{{ route('admin.referral-codes.index') }}" class="btn btn-sm btn-outline-secondary">Back to List</a>
        </div>

        <div class="card-body p-4">
            <form action="{{ route('admin.referral-codes.store') }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="code" class="form-label">Referral Code</label>
                        <div class="input-group">
                            <input type="text" class="form-control @error('code') is-invalid @enderror" id="code" name="code" value="{{ old('code', strtoupper(Str::random(8))) }}" required>
                            <button class="btn btn-outline-secondary" type="button" onclick="document.getElementById('code').value = Math.random().toString(36).substring(2, 10).toUpperCase()">Generate</button>
                        </div>
                        @error('code')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">Unique code for tracking.</div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="owner_name" class="form-label">Owner (Referrer Name)</label>
                        <input type="text" class="form-control @error('owner_name') is-invalid @enderror" id="owner_name" name="owner_name" value="{{ old('owner_name') }}" placeholder="Enter referrer name" required>
                        @error('owner_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4 mb-3">
                        <label for="type" class="form-label">Code Type</label>
                        <select class="form-select @error('type') is-invalid @enderror" id="type" name="type" required>
                            <option value="agent" {{ old('type') == 'agent' ? 'selected' : '' }}>Agent</option>
                            <option value="user" {{ old('type') == 'user' ? 'selected' : '' }}>User</option>
                            <option value="campaign" {{ old('type') == 'campaign' ? 'selected' : '' }}>Campaign</option>
                        </select>
                        @error('type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4 mb-3">
                        <label for="usage_limit" class="form-label">Usage Limit</label>
                        <input type="number" class="form-control @error('usage_limit') is-invalid @enderror" id="usage_limit" name="usage_limit" value="{{ old('usage_limit') }}" placeholder="Leave empty for unlimited">
                        @error('usage_limit')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4 mb-3">
                        <label for="expires_at" class="form-label">Expiration Date</label>
                        <input type="date" class="form-control @error('expires_at') is-invalid @enderror" id="expires_at" name="expires_at" value="{{ old('expires_at') }}">
                        @error('expires_at')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-primary d-flex align-items-center">
                        <i class="ti ti-plus me-2"></i> Create Referral Code
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
