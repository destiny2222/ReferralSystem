@extends('layouts.master')
@section('content')
    <div class="card w-100 position-relative overflow-hidden">
        <div class="px-4 py-3 border-bottom d-flex justify-content-between align-items-center">
            <div>
                <h4 class="card-title mb-0">Usages: <span class="text-primary">{{ $referralCode->code }}</span></h4>
                <small class="text-muted">Owner: {{ $referralCode->owner_name ?? 'System' }} &bull; Total: {{ $referralCode->usage_count }} / {{ $referralCode->usage_limit ?? '∞' }}</small>
            </div>
            <a href="{{ route('admin.referral-codes.index') }}" class="btn btn-sm btn-outline-secondary">Back to List</a>
        </div>

        <div class="card-body p-4">
            <div class="table-responsive mb-4 border rounded-1">
                <table class="table text-nowrap mb-0 align-middle">
                    <thead class="text-dark fs-4 bg-light">
                        <tr>
                            <th><h6 class="fs-4 fw-semibold mb-0">#</h6></th>
                            <th><h6 class="fs-4 fw-semibold mb-0">Referred User</h6></th>
                            <th><h6 class="fs-4 fw-semibold mb-0">App</h6></th>
                            <th><h6 class="fs-4 fw-semibold mb-0">Metadata</h6></th>
                            <th><h6 class="fs-4 fw-semibold mb-0">Date</h6></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($usages as $usage)
                            <tr>
                                <td class="text-muted">{{ $usage->id }}</td>
                                <td>
                                    <div class="fw-semibold">{{ $usage->referred_user_name ?? '—' }}</div>
                                    <small class="text-muted">{{ $usage->referred_user_id ?? '' }}</small>
                                </td>
                                <td>
                                    @if($usage->app_identifier)
                                        <span class="badge bg-secondary-subtle text-secondary">{{ $usage->app_identifier }}</span>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                                <td>
                                    @if($usage->metadata)
                                        <code class="fs-2">{{ json_encode($usage->metadata) }}</code>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                                <td>{{ $usage->created_at->format('M d, Y H:i') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4">No usages recorded yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $usages->links() }}
        </div>
    </div>
@endsection
