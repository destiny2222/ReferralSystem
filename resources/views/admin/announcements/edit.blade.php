@extends('layouts.master')
@section('content')
    <div class="card w-100 position-relative overflow-hidden">
        <div class="px-4 py-3 border-bottom">
            <h4 class="card-title mb-0">Edit Announcement</h4>
            <small class="text-muted">Update announcement details</small>
        </div>

        <div class="card-body p-4">
            <form action="{{ route('admin.announcements.update', $announcement->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                
                <div class="row">
                    <div class="col-lg-8">
                        <div class="mb-3">
                            <label class="form-label">Title <span class="text-danger">*</span></label>
                            <input type="text" name="title" class="form-control" value="{{ old('title', $announcement->title) }}" required maxlength="255">
                            @error('title')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Content <span class="text-danger">*</span></label>
                            <textarea name="content" class="form-control" rows="6" required>{{ old('content', $announcement->content) }}</textarea>
                            @error('content')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Image (Optional)</label>
                            @if($announcement->image_url)
                                <div class="mb-2">
                                    <img src="{{ $announcement->image_url }}" alt="Current image" class="img-thumbnail" style="max-height: 150px;">
                                    <div class="form-check mt-2">
                                        <input class="form-check-input" type="checkbox" name="remove_image" id="remove_image" value="1">
                                        <label class="form-check-label" for="remove_image">Remove current image</label>
                                    </div>
                                </div>
                            @endif
                            <input type="file" name="image" class="form-control" accept="image/*">
                            @error('image')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                            <small class="text-muted">Max size: 5MB. Leave empty to keep current image</small>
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
                                            <option value="{{ $key }}" {{ old('type', $announcement->type) == $key ? 'selected' : '' }}>
                                                {{ $label }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Target Audience <span class="text-danger">*</span></label>
                                    <select name="target" class="form-select" id="targetSelect" required>
                                        @foreach($targets as $key => $label)
                                            <option value="{{ $key }}" {{ old('target', $announcement->target) == $key ? 'selected' : '' }}>
                                                {{ $label }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="mb-3 {{ old('target', $announcement->target) != 'cohort' ? 'd-none' : '' }}" id="cohortSelectDiv">
                                    <label class="form-label">Select Cohort</label>
                                    <select name="cohort_id" class="form-select">
                                        <option value="">Select Cohort</option>
                                        @foreach($cohorts as $cohort)
                                            <option value="{{ $cohort->id }}" {{ old('cohort_id', $announcement->cohort_id) == $cohort->id ? 'selected' : '' }}>
                                                {{ $cohort->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Schedule (Optional)</label>
                                    <input type="datetime-local" name="scheduled_at" class="form-control" value="{{ old('scheduled_at', $announcement->scheduled_at?->format('Y-m-d\TH:i')) }}">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Expiry Date (Optional)</label>
                                    <input type="datetime-local" name="expires_at" class="form-control" value="{{ old('expires_at', $announcement->expires_at?->format('Y-m-d\TH:i')) }}">
                                </div>

                                <div class="mb-3">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" name="is_published" id="is_published" value="1" {{ old('is_published', $announcement->is_published) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="is_published">Published</label>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" name="send_to_telegram" id="send_to_telegram" value="1" {{ old('send_to_telegram', $announcement->send_to_telegram) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="send_to_telegram">Send to Telegram</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Update Announcement</button>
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
    </script>
@endsection
