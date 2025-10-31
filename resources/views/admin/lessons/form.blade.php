@csrf

<div class="row">
    {{-- Course --}}
    <div class="col-md-6 mb-3">
        <label class="form-label">Course <span class="text-danger">*</span></label>
        <select name="course_id" class="form-control border px-3" required>
            <option value="">Select Course</option>
            @foreach($courses as $course)
                <option value="{{ $course->id }}"
                    {{ old('course_id', $lesson->course_id ?? '') == $course->id ? 'selected' : '' }}>
                    {{ $course->title }}
                </option>
            @endforeach
        </select>
        @error('course_id')
        <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    {{-- Title --}}
    <div class="col-md-6 mb-3">
        <label class="form-label">Title <span class="text-danger">*</span></label>
        <input type="text" name="title" class="form-control border px-3"
               value="{{ old('title', $lesson->title ?? '') }}" required>
        @error('title')
        <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    {{-- Video URL --}}
    <div class="col-md-6 mb-3">
        <label class="form-label">Video URL</label>
        <input type="text" name="video_url" class="form-control border px-3"
               value="{{ old('video_url', $lesson->video_url ?? '') }}">
        @error('video_url')
        <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    {{-- Duration --}}
    <div class="col-md-3 mb-3">
        <label class="form-label">Duration (minutes)</label>
        <input type="number" name="duration_minutes" class="form-control border px-3"
               value="{{ old('duration_minutes', $lesson->duration_minutes ?? 0) }}">
        @error('duration_minutes')
        <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    {{-- Order Index --}}
    <div class="col-md-3 mb-3">
        <label class="form-label">Order Index</label>
        <input type="number" name="order_index" class="form-control border px-3"
               value="{{ old('order_index', $lesson->order_index ?? 0) }}">
        @error('order_index')
        <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    {{-- Lesson Type --}}
    <div class="col-md-6 mb-3">
        <label class="form-label">Lesson Type</label>
        <select name="lesson_type" class="form-control border px-3">
            @foreach(['video', 'quiz', 'assignment', 'reading'] as $type)
                <option value="{{ $type }}"
                    {{ old('lesson_type', $lesson->lesson_type ?? 'video') == $type ? 'selected' : '' }}>
                    {{ ucfirst($type) }}
                </option>
            @endforeach
        </select>
        @error('lesson_type')
        <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    {{-- Content --}}
    <div class="col-md-12 mb-3">
        <label class="form-label">Content</label>
        <textarea name="content" class="form-control border px-3" rows="4">{{ old('content', $lesson->content ?? '') }}</textarea>
        @error('content')
        <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    {{-- Is Preview --}}
    <div class="col-md-6 mb-3 d-flex align-items-center">
        <div class="form-check mt-4">
            <input type="checkbox" name="is_preview" class="form-check-input" id="isPreview"
                {{ old('is_preview', $lesson->is_preview ?? false) ? 'checked' : '' }}>
            <label class="form-check-label" for="isPreview">Preview Available</label>
        </div>
    </div>
</div>

<div class="mt-4 text-end">
    <button type="submit" class="btn bg-gradient-dark">{{ $buttonText ?? (isset($lesson) ? 'Update Lesson' : 'Create Lesson') }}</button>
    <a href="{{ route('lessons.index') }}" class="btn btn-secondary">Back</a>
</div>
