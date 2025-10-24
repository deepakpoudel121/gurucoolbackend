@csrf

<div class="row">
    {{-- User Selection --}}
    <div class="col-md-6 mb-3">
        <label class="form-label">User <span class="text-danger">*</span></label>
        <select name="user_id" class="form-control border px-3" required>
            <option value="">-- Select User --</option>
            @foreach($users as $user)
            <option value="{{ $user->id }}"
                {{ old('user_id', $tutor->user_id ?? '') == $user->id ? 'selected' : '' }}>
                {{ $user->name }} ({{ $user->email }})
            </option>
            @endforeach
        </select>
        @error('user_id')
        <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    {{-- Hourly Rate --}}
    <div class="col-md-6 mb-3">
        <label class="form-label">Hourly Rate ($) <span class="text-danger">*</span></label>
        <input type="number" name="hourly_rate" class="form-control border px-3" placeholder="0.00" step="0.01"
            value="{{ old('hourly_rate', $tutor->hourly_rate ?? '') }}" required>
        @error('hourly_rate')
        <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    {{-- Years of Experience --}}
    <div class="col-md-6 mb-3">
        <label class="form-label">Years of Experience</label>
        <input type="number" name="years_of_experience" class="form-control border px-3" placeholder="0" min="0"
            value="{{ old('years_of_experience', $tutor->years_of_experience ?? 0) }}">
        @error('years_of_experience')
        <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    {{-- Profile Video URL --}}
    <div class="col-md-6 mb-3">
        <label class="form-label">Profile Video URL</label>
        <input type="url" name="profile_video_url" class="form-control border px-3" placeholder="https://example.com/video"
            value="{{ old('profile_video_url', $tutor->profile_video_url ?? '') }}">
        @error('profile_video_url')
        <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    {{-- Average Rating --}}
    <div class="col-md-6 mb-3">
        <label class="form-label">Average Rating</label>
        <input type="number" name="average_rating" class="form-control border px-3" placeholder="0.00" step="0.01" min="0" max="5"
            value="{{ old('average_rating', $tutor->average_rating ?? 0) }}">
        @error('average_rating')
        <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    {{-- Total Sessions --}}
    <div class="col-md-6 mb-3">
        <label class="form-label">Total Sessions</label>
        <input type="number" name="total_sessions" class="form-control border px-3" placeholder="0" min="0"
            value="{{ old('total_sessions', $tutor->total_sessions ?? 0) }}">
        @error('total_sessions')
        <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    {{-- Bio --}}
    <div class="col-12 mb-3">
        <label class="form-label">Bio</label>
        <textarea name="bio" class="form-control border px-3" placeholder="Enter tutor bio"
            rows="4">{{ old('bio', $tutor->bio ?? '') }}</textarea>
        @error('bio')
        <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    {{-- Qualifications --}}
    <div class="col-12 mb-3">
        <label class="form-label">Qualifications</label>
        <textarea name="qualifications" class="form-control border px-3" placeholder="Enter qualifications"
            rows="3">{{ old('qualifications', $tutor->qualifications ?? '') }}</textarea>
        @error('qualifications')
        <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    {{-- Verification Status --}}
    <div class="col-md-6 mb-3">
        <div class="form-check">
            <input class="form-check-input" type="checkbox" name="is_verified" value="1" 
                {{ old('is_verified', $tutor->is_verified ?? false) ? 'checked' : '' }}>
            <label class="form-check-label">Verified Tutor</label>
        </div>
        @error('is_verified')
        <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    {{-- Submit --}}
    <div class="col-12 text-end mt-3">
        <button type="submit" class="btn bg-gradient-dark">
            {{ isset($tutor) ? 'Update Tutor' : 'Create Tutor' }}
        </button>
    </div>
</div>