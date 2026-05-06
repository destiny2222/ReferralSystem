@extends('layouts.master')
@section('content')
    <div class="card w-100 position-relative overflow-hidden mb-4">
        <div class="px-4 py-3 border-bottom d-flex justify-content-between align-items-center">
            <h4 class="card-title mb-0">Edit User: {{ $userToEdit->name }}</h4>
            <a href="{{ route('admin.user-management') }}" class="btn btn-sm btn-outline-secondary">Back to Users</a>
        </div>

        <div class="card-body p-4">
            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <form action="{{ route('admin.users.update', $userToEdit->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Full Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                            value="{{ old('name', $userToEdit->name) }}" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Email Address <span class="text-danger">*</span></label>
                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                            value="{{ old('email', $userToEdit->email) }}" required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Role</label>
                        <select name="role" class="form-select @error('role') is-invalid @enderror">
                            <option value="">Select Role</option>
                            <option value="" {{ old('role', $userToEdit->role) == '' ? 'selected' : '' }}>Individual User
                            </option>
                            <option value="member" {{ old('role', $userToEdit->role) == 'member' ? 'selected' : '' }}>Organization User
                            </option>
                            <option value="admin" {{ old('role', $userToEdit->role) == 'admin' ? 'selected' : '' }}>Admin
                            </option>
                        </select>
                        @error('role')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Account Type</label>
                        <select name="account_type" class="form-select @error('account_type') is-invalid @enderror">
                            <option value="individual"
                                {{ old('account_type', $userToEdit->account_type) == 'individual' ? 'selected' : '' }}>
                                Individual</option>
                            <option value="organization_member"
                                {{ old('account_type', $userToEdit->account_type) == 'organization_member' ? 'selected' : '' }}>
                                Organization Member</option>
                        </select>
                        @error('account_type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="d-flex gap-2 mt-3">
                    <button type="submit" class="btn btn-primary">Update User</button>
                    <a href="{{ route('admin.user-management') }}" class="btn btn-outline-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection
