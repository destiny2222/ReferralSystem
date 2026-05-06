@extends('layouts.master')
@section('content')
    <div class="card w-100 position-relative overflow-hidden">
        <div class="px-4 py-3 border-bottom d-flex align-items-center justify-content-between">
            <div>
                <h4 class="card-title mb-0">Announcements</h4>
                <small class="text-muted">Manage notifications and announcements for users</small>
            </div>
            <a href="{{ route('admin.announcements.create') }}" class="btn btn-primary">
                <i class="ti ti-plus me-1"></i> New Announcement
            </a>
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

            <!-- Filters -->
            <form method="GET" action="{{ route('admin.announcements.index') }}" class="mb-4">
                <div class="row g-3">
                    <div class="col-md-3">
                        <select name="type" class="form-select">
                            <option value="">All Types</option>
                            @foreach(\App\Models\Announcement::TYPES as $key => $label)
                                <option value="{{ $key }}" {{ request('type') == $key ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select name="target" class="form-select">
                            <option value="">All Targets</option>
                            @foreach(\App\Models\Announcement::TARGETS as $key => $label)
                                <option value="{{ $key }}" {{ request('target') == $key ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select name="status" class="form-select">
                            <option value="">All Status</option>
                            <option value="published" {{ request('status') == 'published' ? 'selected' : '' }}>Published</option>
                            <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-outline-primary w-100">Filter</button>
                    </div>
                </div>
            </form>

            <div class="table-responsive mb-4 border rounded-1">
                <table class="table text-nowrap mb-0 align-middle">
                    <thead class="text-dark fs-4 bg-light">
                        <tr>
                            <th><h6 class="fs-4 fw-semibold mb-0">#</h6></th>
                            <th><h6 class="fs-4 fw-semibold mb-0">Title</h6></th>
                            <th><h6 class="fs-4 fw-semibold mb-0">Type</h6></th>
                            <th><h6 class="fs-4 fw-semibold mb-0">Target</h6></th>
                            <th><h6 class="fs-4 fw-semibold mb-0">Image</h6></th>
                            <th><h6 class="fs-4 fw-semibold mb-0">Telegram</h6></th>
                            <th><h6 class="fs-4 fw-semibold mb-0">Status</h6></th>
                            <th><h6 class="fs-4 fw-semibold mb-0">Date</h6></th>
                            <th><h6 class="fs-4 fw-semibold mb-0">Actions</h6></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($announcements as $announcement)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    <h6 class="fs-4 fw-semibold mb-0">{{ Str::limit($announcement->title, 40) }}</h6>
                                    <small class="text-muted">{{ Str::limit($announcement->content, 60) }}</small>
                                </td>
                                <td>
                                    <span class="badge bg-info-subtle text-info">{{ $announcement->type_label }}</span>
                                </td>
                                <td>
                                    @if($announcement->target === 'cohort' && $announcement->cohort)
                                        <span class="badge bg-primary-subtle text-primary">{{ $announcement->cohort->name }}</span>
                                    @elseif($announcement->target === 'admin')
                                        <span class="badge bg-warning-subtle text-warning">Admins</span>
                                    @else
                                        <span class="badge bg-secondary-subtle text-secondary">All Users</span>
                                    @endif
                                </td>
                                <td>
                                    @if($announcement->image_url)
                                        <a href="{{ $announcement->image_url }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                            <i class="ti ti-image"></i> View
                                        </a>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    @if($announcement->send_to_telegram)
                                        <span class="badge bg-success-subtle text-success"><i class="ti ti-send"></i> Yes</span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    @if($announcement->is_published)
                                        <span class="badge bg-success-subtle text-success">Published</span>
                                    @else
                                        <span class="badge bg-warning-subtle text-warning">Draft</span>
                                    @endif
                                </td>
                                <td>
                                    <small class="d-block">{{ $announcement->created_at->format('M d, Y') }}</small>
                                    @if($announcement->scheduled_at)
                                        <small class="text-info">Scheduled: {{ $announcement->scheduled_at->format('M d, H:i') }}</small>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <a href="{{ route('admin.announcements.show', $announcement->id) }}" class="btn btn-sm btn-outline-info">
                                            <i class="ti ti-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.announcements.edit', $announcement->id) }}" class="btn btn-sm btn-outline-primary">
                                            <i class="ti ti-edit"></i>
                                        </a>
                                        <form action="{{ route('admin.announcements.toggle-publish', $announcement->id) }}" method="POST" style="display:inline-block;">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-outline-{{ $announcement->is_published ? 'warning' : 'success' }}" title="{{ $announcement->is_published ? 'Unpublish' : 'Publish' }}">
                                                <i class="ti ti-{{ $announcement->is_published ? 'eye-off' : 'send' }}"></i>
                                            </button>
                                        </form>
                                        <form action="{{ route('admin.announcements.destroy', $announcement->id) }}" method="POST" style="display:inline-block;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this announcement?')">
                                                <i class="ti ti-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center py-4">No announcements found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $announcements->links() }}
        </div>
    </div>
@endsection
