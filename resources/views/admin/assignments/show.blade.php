@extends('layouts.master')
@section('content')
    <div class="card w-100 position-relative overflow-hidden">
        <div class="px-4 py-3 border-bottom d-flex align-items-center justify-content-between">
            <h4 class="card-title mb-0">Assignment Details</h4>
            <a href="{{ route('admin.assignments.index') }}" class="btn btn-outline-secondary btn-sm">Back</a>
        </div>
        <div class="card-body p-4">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <table class="table">
                <tr>
                    <th width="200">User Name</th>
                    <td>{{ $assignment->user->name ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <th>User Email</th>
                    <td>{{ $assignment->user->email ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <th>Submitted File(s)</th>
                    <td>
                        @if ($assignment->file_paths)
                            @php
                                $files = json_decode($assignment->file_paths, true);
                                if (json_last_error() !== JSON_ERROR_NONE) {
                                    $files = [$assignment->file_paths];
                                }
                            @endphp
                            @foreach ($files as $file)
                                <a href="{{ $file }}" target="_blank" class="btn btn-sm btn-outline-primary mb-1">
                                    <i class="ti ti-download me-1"></i> View / Download File
                                </a><br>
                            @endforeach
                        @else
                            <span class="text-muted">No files submitted</span>
                        @endif
                    </td>
                </tr>
                <tr>
                    <th>Description</th>
                    <td>{{ $assignment->description ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <th>Status</th>
                    <td><span
                            class="badge {{ $assignment->status == 'graded' ? 'bg-success' : 'bg-warning' }}">{{ ucfirst($assignment->status ?? 'pending') }}</span>
                    </td>
                </tr>
                <tr>
                    <th>Assignment Score</th>
                    <td>{{ $assignment->score ?? 'Not graded' }}</td>
                </tr>
                <tr>
                    <th>Attendance Score</th>
                    <td>{{ $assignment->attendance_score ?? 'Not graded' }}</td>
                </tr>
                <tr>
                    <th>Remarks</th>
                    <td>{{ $assignment->remarks ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <th>Submitted At</th>
                    <td>{{ $assignment->created_at?->format('M d, Y H:i') }}</td>
                </tr>
            </table>

            <h5 class="mt-4">Grade Assignment</h5>
            <form action="{{ route('admin.assignments.update', $assignment->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Assignment Score</label>
                        <input type="number" name="score" class="form-control" value="{{ $assignment->score }}"
                            min="0" max="100">
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Attendance Score</label>
                        <input type="number" name="attendance_score" class="form-control"
                            value="{{ $assignment->attendance_score }}" min="0" max="100">
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="pending" {{ $assignment->status == 'pending' ? 'selected' : '' }}>Pending
                            </option>
                            <option value="submitted" {{ $assignment->status == 'submitted' ? 'selected' : '' }}>Submitted
                            </option>
                            <option value="graded" {{ $assignment->status == 'graded' ? 'selected' : '' }}>Graded</option>
                        </select>
                    </div>
                    <div class="col-md-12 mb-3">
                        <label class="form-label">Remarks</label>
                        <textarea name="remarks" class="form-control" rows="2">{{ $assignment->remarks }}</textarea>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">Update Grades</button>
            </form>
        </div>
    </div>
@endsection
