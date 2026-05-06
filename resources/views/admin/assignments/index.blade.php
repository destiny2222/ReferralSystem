@extends('layouts.master')
@section('content')
    <div class="card w-100 position-relative overflow-hidden">
        <div class="px-4 py-3 border-bottom d-flex align-items-center justify-content-between">
            <div>
                <h4 class="card-title mb-0">Grade Student Submissions</h4>
                <small class="text-muted">View and grade assignments submitted by students</small>
            </div>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createAssignmentModal">
                <i class="ti ti-plus me-1"></i> Manual Submission
            </button>
        </div>

        <div class="card-body p-4">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <!-- Info Banner -->
            <div class="alert alert-info d-flex align-items-center mb-4" role="alert">
                <i class="ti ti-info-circle me-2"></i>
                <div>
                    <strong>Grading Interface:</strong> This page is for grading student submissions. 
                    To create assignment templates for courses, go to 
                    <a href="{{ route('admin.course-assignments.index') }}" class="alert-link">Assignment Templates</a>.
                </div>
            </div>

            <!-- Filters -->
            <form method="GET" action="{{ route('admin.assignments.index') }}" class="mb-4">
                <div class="row g-3">
                    <div class="col-md-3">
                        <select name="course_id" class="form-select">
                            <option value="">All Courses</option>
                            @foreach($courses ?? [] as $course)
                                <option value="{{ $course->id }}" {{ request('course_id') == $course->id ? 'selected' : '' }}>
                                    {{ $course->title }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select name="cohort_id" class="form-select">
                            <option value="">All Cohorts</option>
                            @foreach($cohorts ?? [] as $cohort)
                                <option value="{{ $cohort->id }}" {{ request('cohort_id') == $cohort->id ? 'selected' : '' }}>
                                    {{ $cohort->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select name="is_released" class="form-select">
                            <option value="">All Release Status</option>
                            <option value="1" {{ request('is_released') === '1' ? 'selected' : '' }}>Released</option>
                            <option value="0" {{ request('is_released') === '0' ? 'selected' : '' }}>Not Released</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select name="status" class="form-select">
                            <option value="">All Statuses</option>
                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="submitted" {{ request('status') == 'submitted' ? 'selected' : '' }}>Submitted</option>
                            <option value="graded" {{ request('status') == 'graded' ? 'selected' : '' }}>Graded</option>
                            <option value="returned" {{ request('status') == 'returned' ? 'selected' : '' }}>Returned</option>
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
                            <th><h6 class="fs-4 fw-semibold mb-0">Student</h6></th>
                            <th><h6 class="fs-4 fw-semibold mb-0">Course</h6></th>
                            <th><h6 class="fs-4 fw-semibold mb-0">Week</h6></th>
                            <th><h6 class="fs-4 fw-semibold mb-0">Submission</h6></th>
                            <th><h6 class="fs-4 fw-semibold mb-0">Status</h6></th>
                            <th><h6 class="fs-4 fw-semibold mb-0">Score</h6></th>
                            <th><h6 class="fs-4 fw-semibold mb-0">Actions</h6></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($assignments as $assignment)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    <h6 class="fs-4 fw-semibold mb-0">{{ $assignment->user->name ?? 'N/A' }}</h6>
                                    <small class="text-muted">{{ $assignment->user->email ?? '' }}</small>
                                </td>
                                <td>
                                    @if($assignment->course)
                                        <span class="badge bg-info-subtle text-info">{{ $assignment->course->title }}</span>
                                    @else
                                        <span class="text-muted">N/A</span>
                                    @endif
                                </td>
                                <td>
                                    {{ $assignment->week_number ?? '-' }}
                                </td>
                                <td>
                                    @if($assignment->is_released)
                                        <span class="badge bg-success-subtle text-success">
                                            <i class="ti ti-check"></i> Released
                                        </span>
                                        @if($assignment->released_at)
                                            <small class="d-block text-muted">{{ $assignment->released_at->format('M d, Y') }}</small>
                                        @endif
                                    @else
                                        <span class="badge bg-warning-subtle text-warning">
                                            <i class="ti ti-clock"></i> Pending
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge {{ 
                                        $assignment->status == 'graded' ? 'bg-success-subtle text-success' : 
                                        ($assignment->status == 'returned' ? 'bg-primary-subtle text-primary' : 
                                        ($assignment->status == 'submitted' ? 'bg-info-subtle text-info' : 'bg-warning-subtle text-warning')) 
                                    }}">
                                        {{ ucfirst($assignment->status ?? 'pending') }}
                                    </span>
                                </td>
                                <td>
                                    <small class="d-block">Asgn: <strong>{{ $assignment->score ?? 'N/A' }}</strong> / {{ $assignment->max_score ?? 100 }}</small>
                                    <small class="d-block">Attn: <strong>{{ $assignment->attendance_score ?? 'N/A' }}</strong></small>
                                </td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <a href="{{ route('admin.assignments.show', $assignment->id) }}" class="btn btn-sm btn-outline-info">
                                            <i class="ti ti-eye"></i>
                                        </a>
                                        @if(!$assignment->is_released)
                                            <form action="{{ route('admin.assignments.release', $assignment->id) }}" method="POST" style="display:inline-block;">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-outline-success" title="Release">
                                                    <i class="ti ti-send"></i>
                                                </button>
                                            </form>
                                        @else
                                            <form action="{{ route('admin.assignments.unrelease', $assignment->id) }}" method="POST" style="display:inline-block;">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-outline-warning" title="Unrelease">
                                                    <i class="ti ti-eye-off"></i>
                                                </button>
                                            </form>
                                        @endif
                                        <form action="{{ route('admin.assignments.destroy', $assignment->id) }}" method="POST" style="display:inline-block;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this assignment?')">
                                                <i class="ti ti-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-4">No assignments found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Create Assignment Modal -->
    <div class="modal fade" id="createAssignmentModal" tabindex="-1" aria-labelledby="createAssignmentModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="createAssignmentModalLabel">Add Manual Submission</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('admin.assignments.store') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Student <span class="text-danger">*</span></label>
                                <select name="user_id" class="form-select" required>
                                    <option value="">Select Student</option>
                                    <!-- Students would be loaded via API or passed from controller -->
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Course <span class="text-danger">*</span></label>
                                <select name="course_id" class="form-select" required>
                                    <option value="">Select Course</option>
                                    @foreach($courses ?? [] as $course)
                                        <option value="{{ $course->id }}">
                                            {{ $course->title }} ({{ $course->total_assignments ?? 0 }} assignments)
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Cohort (Optional)</label>
                                <select name="cohort_id" class="form-select">
                                    <option value="">No Specific Cohort</option>
                                    @foreach($cohorts ?? [] as $cohort)
                                        <option value="{{ $course->id }}">{{ $cohort->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Week Number</label>
                                <input type="number" name="week_number" class="form-control" min="1" placeholder="e.g., 1">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Title</label>
                                <input type="text" name="title" class="form-control" placeholder="Assignment title">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Max Score</label>
                                <input type="number" name="max_score" class="form-control" value="100" min="1">
                            </div>
                            <div class="col-12 mb-3">
                                <label class="form-label">Description</label>
                                <textarea name="description" class="form-control" rows="3" placeholder="Assignment description"></textarea>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Status</label>
                                <select name="status" class="form-select">
                                    <option value="pending">Pending</option>
                                    <option value="submitted">Submitted</option>
                                    <option value="graded">Graded</option>
                                    <option value="returned">Returned</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Score</label>
                                <input type="number" name="score" class="form-control" step="0.01" placeholder="Enter score">
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" name="is_released" id="is_released" value="1">
                                    <label class="form-check-label" for="is_released">Release to Students</label>
                                </div>
                                <small class="text-muted">Released assignments are visible to students and count towards progress</small>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Release Date</label>
                                <input type="datetime-local" name="released_at" class="form-control">
                                <small class="text-muted">Leave empty to release immediately</small>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Create Assignment</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
