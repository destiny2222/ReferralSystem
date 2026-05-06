@extends('layouts.master')
@section('content')
    <div class="card w-100 position-relative overflow-hidden">
        <div class="px-4 py-3 border-bottom">
            <h4 class="card-title mb-0">Create Announcement</h4>
            <small class="text-muted">Create a new announcement or notification for users</small>
        </div>

        <div class="card-body p-4">
            <form action="{{ route('admin.announcements.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                
                <div class="row">
                    <div class="col-lg-8">
                        <div class="mb-3">
                            <label class="form-label">Title <span class="text-danger">*</span></label>
                            <input type="text" name="title" class="form-control" value="{{ old('title') }}" required maxlength="255">
                            @error('title')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Content <span class="text-danger">*</span></label>
                            <textarea name="content" class="form-control" rows="6" required>{{ old('content') }}</textarea>
                            @error('content')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                            <small class="text-muted">This content will be sent to users via dashboard and optionally via Telegram</small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Image (Optional)</label>
                            <input type="file" name="image" class="form-control" accept="image/*">
                            @error('image')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                            <small class="text-muted">Max size: 5MB. Supported: jpeg, png, jpg, gif, webp</small>
                        </div>
                    </div>

                    <div class="col-lg-4">
                        <div class="card bg-light">
                            <div class="card-body">
                                <h5 class="card-title">Settings</h5>
                                
                                <div class="mb-3">
                                    <label class="form-label">Type <span class="text-danger">*</span></label>
                                    <select name="type" class="form-select" required>
                                        @foreach($types as $key => $label)
                                            <option value="{{ $key }}" {{ old('type') == $key ? 'selected' : '' }}>
                                                {{ $label }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Target Audience <span class="text-danger">*</span></label>
                                    <select name="target" class="form-select" id="targetSelect" required>
                                        @foreach($targets as $key => $label)
                                            <option value="{{ $key }}" {{ old('target') == $key ? 'selected' : '' }}>
                                                {{ $label }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="mb-3 d-none" id="cohortSelectDiv">
                                    <label class="form-label">Select Cohort</label>
                                    <select name="cohort_id" class="form-select">
                                        <option value="">Select Cohort</option>
                                        @foreach($cohorts as $cohort)
                                            <option value="{{ $cohort->id }}" {{ old('cohort_id') == $cohort->id ? 'selected' : '' }}>
                                                {{ $cohort->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Schedule (Optional)</label>
                                    <input type="datetime-local" name="scheduled_at" class="form-control" value="{{ old('scheduled_at') }}">
                                    <small class="text-muted">Leave empty to publish immediately</small>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Expiry Date (Optional)</label>
                                    <input type="datetime-local" name="expires_at" class="form-control" value="{{ old('expires_at') }}">
                                </div>

                                <div class="mb-3">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" name="is_published" id="is_published" value="1" {{ old('is_published', true) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="is_published">Publish immediately</label>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" name="send_to_telegram" id="send_to_telegram" value="1" {{ old('send_to_telegram') ? 'checked' : '' }}>
                                        <label class="form-check-label" for="send_to_telegram">Send to Telegram</label>
                                    </div>
                                    <small class="text-muted">Send this announcement to the cohorts Telegram channel</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Create Announcement</button>
                    <a href="{{ route('admin.announcements.index') }}" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.getElementById('targetSelect').addEventListener('change', function() {
            const cohortDiv = document.getElementById('cohortSelectDiv');
            if (this.value === 'cohort') {
                cohortDiv.classList.remove('d-none');
            } else {
                cohortDiv.classList.add('d-none');
            }
        });

        // Trigger on load
        document.getElementById('targetSelect').dispatchEvent(new Event('change'));
    </script>
@endsection
