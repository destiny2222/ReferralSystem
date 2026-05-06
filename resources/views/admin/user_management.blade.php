@extends('layouts.master')
@section('content')
    <div class="card w-100 position-relative overflow-hidden">
        <div class="px-4 py-3 border-bottom">
            <h4 class="card-title mb-0">User Management</h4>
        </div>

        <div class="card-body p-4">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="table-responsive mb-4 border rounded-1">
                <table class="table text-nowrap mb-0 align-middle">
                    <thead class="text-dark fs-4 bg-light">
                        <tr>
                            <th>
                                <h6 class="fs-4 fw-semibold mb-0">#</h6>
                            </th>
                            <th>
                                <h6 class="fs-4 fw-semibold mb-0">Name</h6>
                            </th>
                            <th>
                                <h6 class="fs-4 fw-semibold mb-0">Email</h6>
                            </th>
                            <th>
                                <h6 class="fs-4 fw-semibold mb-0">Role</h6>
                            </th>
                            <th>
                                <h6 class="fs-4 fw-semibold mb-0">Referral Code</h6>
                            </th>
                            <th>
                                <h6 class="fs-4 fw-semibold mb-0">Joined</h6>
                            </th>
                            <th>
                                <h6 class="fs-4 fw-semibold mb-0">Actions</h6>
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($users as $user)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        @if ($user->profile_picture)
                                            <img src="{{ $user->profile_picture }}" class="rounded-circle me-2"
                                                width="35" height="35" alt="{{ $user->name }}">
                                        @else
                                            <div class="rounded-circle bg-primary-subtle text-primary d-flex align-items-center justify-content-center me-2"
                                                style="width:35px;height:35px;">
                                                {{ strtoupper(substr($user->name ?? 'U', 0, 1)) }}
                                            </div>
                                        @endif
                                        <h6 class="fs-4 fw-semibold mb-0">{{ $user->name }}</h6>
                                    </div>
                                </td>
                                <td>{{ $user->email }}</td>
                                <td><span
                                        class="badge bg-primary-subtle text-primary">{{ ucfirst($user->role ?? 'user') }}</span>
                                </td>
                                <td>
                                    @if ($user->referral_code)
                                        <span class="badge bg-success-subtle text-success">{{ $user->referral_code }}</span>
                                    @else
                                        <span class="text-muted fs-2">None</span>
                                    @endif
                                </td>
                                <td>{{ $user->created_at?->format('M d, Y') }}</td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <a href="{{ route('admin.users.show', $user->id) }}"
                                            class="btn btn-sm btn-outline-info"><i class="ti ti-eye"></i></a>
                                        <a href="{{ route('admin.users.edit', $user->id) }}"
                                            class="btn btn-sm btn-outline-primary"><i class="ti ti-edit"></i></a>
                                        <form action="{{ route('admin.users.delete', $user->id) }}" method="POST"
                                            style="display:inline-block;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger"
                                                onclick="return confirm('Delete this user?')">
                                                <i class="ti ti-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4">No users found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
