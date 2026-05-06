@extends('layouts.master')
@section('content')
    <div class="card w-100 position-relative overflow-hidden mb-4">
        <div class="px-4 py-3 border-bottom d-flex justify-content-between align-items-center">
            <h4 class="card-title mb-0">User Profile: {{ $user->name }}</h4>
            <a href="{{ route('admin.user-management') }}" class="btn btn-sm btn-outline-secondary">Back to Users</a>
        </div>

        <div class="card-body p-4">
            <div class="row">
                <div class="col-md-4 text-center mb-4 mb-md-0">
                    <div class="mb-3">
                        @if ($user->profile_picture)
                            <img src="{{ $user->profile_picture }}" class="rounded-circle shadow" width="150"
                                height="150" alt="{{ $user->name }}" style="object-fit: cover;">
                        @else
                            <div class="rounded-circle bg-primary-subtle text-primary d-flex align-items-center justify-content-center mx-auto shadow"
                                style="width:150px;height:150px;font-size:4rem;">
                                {{ strtoupper(substr($user->name ?? 'U', 0, 1)) }}
                            </div>
                        @endif
                    </div>
                    <h5 class="fw-semibold">{{ $user->name }}</h5>
                    <p class="text-muted mb-2">{{ $user->email }}</p>
                    <span
                        class="badge bg-primary-subtle text-primary px-3 py-1 mt-1">{{ ucfirst($user->role ?? 'User') }}</span>
                </div>

                <div class="col-md-8">
                    <div class="card bg-light-subtle shadow-none mb-0 h-100">
                        <div class="card-body">
                            <h5 class="card-title fw-semibold mb-3">User Details</h5>

                            <div class="row mb-3">
                                <div class="col-sm-4 text-muted">Phone Number:</div>
                                <div class="col-sm-8 fw-medium">{{ $user->phone ?? 'Not provided' }}</div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-sm-4 text-muted">Account Type:</div>
                                <div class="col-sm-8 fw-medium">
                                    {{ ucwords(str_replace('_', ' ', $user->account_type ?? 'Individual')) }}</div>
                            </div>

                            @if ($user->organization)
                                <div class="row mb-3">
                                    <div class="col-sm-4 text-muted">Organization:</div>
                                    <div class="col-sm-8 fw-medium">{{ $user->organization->name }}</div>
                                </div>
                            @endif

                            <div class="row mb-3">
                                <div class="col-sm-4 text-muted">Admin Privileges:</div>
                                <div class="col-sm-8 fw-medium">
                                    @if ($user->is_admin)
                                        <span class="badge bg-success-subtle text-success">Yes</span>
                                    @else
                                        <span class="badge bg-danger-subtle text-danger">No</span>
                                    @endif
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-sm-4 text-muted">Referral Code:</div>
                                <div class="col-sm-8 fw-medium">
                                    @if ($user->referral_code)
                                        <span class="badge bg-success-subtle text-success">{{ $user->referral_code }}</span>
                                    @else
                                        <span class="text-muted">None</span>
                                    @endif
                                </div>
                            </div>

                            <div class="row mb-0">
                                <div class="col-sm-4 text-muted">Joined On:</div>
                                <div class="col-sm-8 fw-medium">{{ $user->created_at?->format('F d, Y h:i A') }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- User Enrollments Section -->
    <div class="card w-100 position-relative overflow-hidden">
        <div class="px-4 py-3 border-bottom">
            <h4 class="card-title mb-0">Cohort Enrollments</h4>
        </div>

        <div class="card-body p-4">
            <div class="table-responsive">
                <table class="table text-nowrap mb-0 align-middle">
                    <thead class="text-dark fs-4 bg-light">
                        <tr>
                            <th>
                                <h6 class="fs-4 fw-semibold mb-0">Cohort</h6>
                            </th>
                            <th>
                                <h6 class="fs-4 fw-semibold mb-0">Course</h6>
                            </th>
                            <th>
                                <h6 class="fs-4 fw-semibold mb-0">Status</h6>
                            </th>
                            <th>
                                <h6 class="fs-4 fw-semibold mb-0">Enrolled On</h6>
                            </th>
                            <th>
                                <h6 class="fs-4 fw-semibold mb-0">Progress</h6>
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($user->enrollments as $enrollment)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <h6 class="fs-4 fw-semibold mb-0">{{ $enrollment->cohort->name ?? 'N/A' }}</h6>
                                    </div>
                                </td>
                                <td>{{ $enrollment->course->title ?? 'N/A' }}</td>
                                <td>
                                    @if ($enrollment->status == 'active')
                                        <span class="badge bg-success-subtle text-success">Active</span>
                                    @elseif($enrollment->status == 'completed')
                                        <span class="badge bg-primary-subtle text-primary">Completed</span>
                                    @elseif($enrollment->status == 'dropped')
                                        <span class="badge bg-danger-subtle text-danger">Dropped</span>
                                    @else
                                        <span
                                            class="badge bg-secondary-subtle text-secondary">{{ ucfirst($enrollment->status) }}</span>
                                    @endif
                                </td>
                                <td>{{ $enrollment->enrolled_at ? \Carbon\Carbon::parse($enrollment->enrolled_at)->format('M d, Y') : '-' }}
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="progress bg-light" style="width: 100px; height: 6px;">
                                            <div class="progress-bar bg-primary" role="progressbar"
                                                style="width: {{ $enrollment->progress ?? 0 }}%;"
                                                aria-valuenow="{{ $enrollment->progress ?? 0 }}" aria-valuemin="0"
                                                aria-valuemax="100"></div>
                                        </div>
                                        <span class="ms-2 fs-3">{{ $enrollment->progress ?? 0 }}%</span>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4">This user is not enrolled in any cohorts.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
