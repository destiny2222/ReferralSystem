@extends('layouts.master')
@section('content')
    <div class="card w-100 position-relative overflow-hidden">
        <div class="px-4 py-3 border-bottom d-flex align-items-center justify-content-between">
            <div>
                <h4 class="card-title mb-0">Announcement Details</h4>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.announcements.edit', $announcement->id) }}" class="btn btn-primary">
                    <i class="ti ti-edit me-1"></i> Edit
                </a>
                <a href="{{ route('admin.announcements.index') }}" class="btn btn-secondary">
                    <i class="ti ti-arrow-left me-1"></i> Back
                </a>
            </div>
        </div>

        <div class="card-body p-4">
            <div class="row">
                <div class="col-lg-8">
                    <h3>{{ $announcement->title }}</h3>
                    
                    <div class="d-flex gap-3 mb-4">
                        <span class="badge bg-info-subtle text-info">{{ $announcement->type_label }}</span>
                        
                        @if($announcement->target === 'cohort' && $announcement->cohort)
                            <span class="badge bg-primary-subtle text-primary">{{ $announcement->cohort->name }}</span>
                        @elseif($announcement->target === 'admin')
                            <span class="badge bg-warning-subtle text-warning">Admins Only</span>
                        @else
                            <span class="badge bg-secondary-subtle text-secondary">All Users</span>
                        @endif

                        @if($announcement->is_published)
                            <span class="badge bg-success-subtle text-success">Published</span>
                        @else
                            <span class="badge bg-warning-subtle text-warning">Draft</span>
                        @endif

                        @if($announcement->send_to_telegram)
                            <span class="badge bg-success-subtle text-success"><i class="ti ti-send me-1"></i> Telegram</span>
                        @endif
                    </div>

                    @if($announcement->image_url)
                        <div class="mb-4">
                            <img src="{{ $announcement->image_url }}" alt="{{ $announcement->title }}" class="img-fluid rounded" style="max-height: 400px;">
                        </div>
                    @endif

                    <div class="content mb-4">
                        <p style="white-space: pre-wrap;">{{ $announcement->content }}</p>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="card bg-light">
                        <div class="card-body">
                            <h5 class="card-title">Details</h5>
                            
                            <div class="mb-3">
                                <small class="text-muted d-block">Created By</small>
                                <strong>{{ $announcement->creator?->name ?? 'Unknown' }}</strong>
                            </div>

                            <div class="mb-3">
                                <small class="text-muted d-block">Created At</small>
                                <strong>{{ $announcement->created_at->format('M d, Y H:i') }}</strong>
                            </div>

                            @if($announcement->scheduled_at)
                                <div class="mb-3">
                                    <small class="text-muted d-block">Scheduled At</small>
                                    <strong>{{ $announcement->scheduled_at->format('M d, Y H:i') }}</strong>
                                </div>
                            @endif

                            @if($announcement->expires_at)
                                <div class="mb-3">
                                    <small class="text-muted d-block">Expires At</small>
                                    <strong>{{ $announcement->expires_at->format('M d, Y H:i') }}</strong>
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="mt-3">
                        <form action="{{ route('admin.announcements.toggle-publish', $announcement->id) }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-{{ $announcement->is_published ? 'warning' : 'success' }} w-100 mb-2">
                                <i class="ti ti-{{ $announcement->is_published ? 'eye-off' : 'send' }} me-1"></i>
                                {{ $announcement->is_published ? 'Unpublish' : 'Publish' }}
                            </button>
                        </form>

                        <form action="{{ route('admin.announcements.destroy', $announcement->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger w-100" onclick="return confirm('Are you sure you want to delete this announcement?')">
                                <i class="ti ti-trash me-1"></i> Delete
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
