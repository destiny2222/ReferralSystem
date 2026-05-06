@extends('layouts.master')
@section('content')
    <div class="card w-100 position-relative overflow-hidden">
        <div class="px-4 py-3 border-bottom d-flex justify-content-between align-items-center">
            <h4 class="card-title mb-0">Referral Codes Management</h4>
            <a href="{{ route('admin.referral-codes.create') }}" class="btn btn-primary">Create New Code</a>
        </div>

        <div class="card-body p-4">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="table-responsive mb-4 border rounded-1">
                <table class="table text-nowrap mb-0 align-middle">
                    <thead class="text-dark fs-4 bg-light">
                        <tr>
                            <th><h6 class="fs-4 fw-semibold mb-0">Code</h6></th>
                            <th><h6 class="fs-4 fw-semibold mb-0">Owner</h6></th>
                            <th><h6 class="fs-4 fw-semibold mb-0">Type</h6></th>
                            <th><h6 class="fs-4 fw-semibold mb-0">Usage</h6></th>
                            <th><h6 class="fs-4 fw-semibold mb-0">Status</h6></th>
                            <th><h6 class="fs-4 fw-semibold mb-0">Expires</h6></th>
                            <th><h6 class="fs-4 fw-semibold mb-0">Actions</h6></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($referralCodes as $code)
                            <tr>
                                <td><span class="fw-bold text-primary">{{ $code->code }}</span></td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <h6 class="fs-4 fw-semibold mb-0">{{ $code->owner_name ?? ($code->user->name ?? 'System') }}</h6>
                                    </div>
                                    <span class="fs-2 text-muted">{{ $code->user->email ?? '' }}</span>
                                </td>
                                <td>
                                    <span class="badge bg-info-subtle text-info">{{ ucfirst($code->type) }}</span>
                                </td>
                                <td>
                                    <div class="d-flex flex-column">
                                        <span class="fw-medium">{{ $code->usage_count }} / {{ $code->usage_limit ?? '∞' }}</span>
                                        @if($code->usage_limit)
                                            <div class="progress mt-1" style="height: 4px; width: 60px;">
                                                <div class="progress-bar bg-info" style="width: {{ ($code->usage_count / $code->usage_limit) * 100 }}%"></div>
                                            </div>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    <form action="{{ route('admin.referral-codes.toggle', $code->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-sm {{ $code->is_active ? 'btn-success' : 'btn-danger' }}">
                                            {{ $code->is_active ? 'Active' : 'Inactive' }}
                                        </button>
                                    </form>
                                </td>
                                <td>
                                    {{ $code->expires_at ? $code->expires_at->format('M d, Y') : 'Never' }}
                                </td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <a href="{{ route('admin.referral-codes.usages', $code->id) }}" class="btn btn-sm btn-outline-info" title="View Usages"><i class="ti ti-list-details"></i></a>
                                        <a href="{{ route('admin.referral-codes.edit', $code->id) }}" class="btn btn-sm btn-outline-primary" title="Edit"><i class="ti ti-edit"></i></a>
                                        <form action="{{ route('admin.referral-codes.destroy', $code->id) }}" method="POST" style="display:inline-block;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete" onclick="return confirm('Delete this code?')">
                                                <i class="ti ti-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4">No referral codes found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
