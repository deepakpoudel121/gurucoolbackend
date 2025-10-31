@csrf

<div class="row">
    {{-- Instructor --}}
    <div class="col-md-6 mb-3">
        <label class="form-label">Instructor <span class="text-danger">*</span></label>
        <select name="instructor_id" class="form-control border px-3" required>
            <option value="">Select Instructor</option>
            @foreach($instructors as $instructor)
                <option value="{{ $instructor->id }}"
                    {{ old('instructor_id', $course->instructor_id ?? '') == $instructor->id ? 'selected' : '' }}>
                    {{ $instructor->first_name }} {{$instructor->last_name}}
                </option>
            @endforeach
        </select>
        @error('instructor_id')
        <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    {{-- Category --}}
    <div class="col-md-6 mb-3">
        <label class="form-label">Category <span class="text-danger">*</span></label>
        <select name="category_id" class="form-control border px-3" required>
            <option value="">Select Category</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}"
                    {{ old('category_id', $course->category_id ?? '') == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
        @error('category_id')
        <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    {{-- Title --}}
    <div class="col-md-6 mb-3">
        <label class="form-label">Title <span class="text-danger">*</span></label>
        <input type="text" name="title" class="form-control border px-3"
               value="{{ old('title', $course->title ?? '') }}" required>
        @error('title')
        <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    {{-- Price --}}
    <div class="col-md-6 mb-3">
        <label class="form-label">Price (USD)</label>
        <input type="number" step="0.01" name="price" class="form-control border px-3"
               value="{{ old('price', $course->price ?? 0) }}">
        @error('price')
        <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    {{-- Short Description --}}
    <div class="col-md-12 mb-3">
        <label class="form-label">Short Description</label>
        <textarea name="short_description" class="form-control border px-3" rows="2">{{ old('short_description', $course->short_description ?? '') }}</textarea>
        @error('short_description')
        <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    {{-- Full Description --}}
    <div class="col-md-12 mb-3">
        <label class="form-label">Full Description <span class="text-danger">*</span></label>
        <textarea name="description" class="form-control border px-3" rows="4" required>{{ old('description', $course->description ?? '') }}</textarea>
        @error('description')
        <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    {{-- Difficulty Level --}}
    <div class="col-md-6 mb-3">
        <label class="form-label">Difficulty Level</label>
        <select name="difficulty_level" class="form-control border px-3">
            @foreach(['beginner', 'intermediate', 'advanced'] as $level)
                <option value="{{ $level }}"
                    {{ old('difficulty_level', $course->difficulty_level ?? 'beginner') == $level ? 'selected' : '' }}>
                    {{ ucfirst($level) }}
                </option>
            @endforeach
        </select>
        @error('difficulty_level')
        <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    {{-- Duration --}}
    <div class="col-md-3 mb-3">
        <label class="form-label">Duration (hours)</label>
        <input type="number" name="duration_hours" class="form-control border px-3"
               value="{{ old('duration_hours', $course->duration_hours ?? 0) }}">
        @error('duration_hours')
        <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    {{-- Published --}}
    <div class="col-md-3 mb-3 d-flex align-items-center">
        <div class="form-check mt-4">
            <input type="checkbox" name="is_published" class="form-check-input" id="isPublished"
                   {{ old('is_published', $course->is_published ?? false) ? 'checked' : '' }}>
            <label class="form-check-label" for="isPublished">Published</label>
        </div>
    </div>

    {{-- Thumbnail --}}
    <div class="col-md-6 mb-3">
        <label class="form-label">Thumbnail URL</label>
        <input type="url" name="thumbnail_url" class="form-control border px-3"
               value="{{ old('thumbnail_url', $course->thumbnail_url ?? '') }}">
        @error('thumbnail_url')
        <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    {{-- Preview Video --}}
    <div class="col-md-6 mb-3">
        <label class="form-label">Preview Video URL</label>
        <input type="url" name="preview_video_url" class="form-control border px-3"
               value="{{ old('preview_video_url', $course->preview_video_url ?? '') }}">
        @error('preview_video_url')
        <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>
</div>

<div class="mt-4 text-end">
    <button type="submit" class="btn bg-gradient-dark">{{ $buttonText ?? (isset($course) ? 'Update Course' : 'Create Course') }}</button>
    <a href="{{ route('courses.index') }}" class="btn btn-secondary">Back</a>
</div>
