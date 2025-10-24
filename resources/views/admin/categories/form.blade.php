@csrf

<div class="row">
    {{-- Category Name --}}
    <div class="col-md-6 mb-3">
        <label class="form-label">Category Name <span class="text-danger">*</span></label>
        <input type="text" name="name" class="form-control border px-3" placeholder="Enter category name"
            value="{{ old('name', $category->name ?? '') }}" required>
        @error('name')
        <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    {{-- Slug --}}
    <div class="col-md-6 mb-3">
        <label class="form-label">Slug <span class="text-danger">*</span></label>
        <input type="text" name="slug" class="form-control border px-3" placeholder="Enter slug"
            value="{{ old('slug', $category->slug ?? '') }}">
        @error('slug')
        <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    {{-- Description --}}
    <div class="col-12 mb-3">
        <label class="form-label">Description</label>
        <textarea name="description" class="form-control border px-3" placeholder="Enter category description"
            rows="3">{{ old('description', $category->description ?? '') }}</textarea>
        @error('description')
        <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    {{-- Parent Category --}}
    <div class="col-md-6 mb-3">
        <label class="form-label">Parent Category</label>
        <select name="parent_category_id" class="form-control border px-3">
            <option value="">-- None --</option>
            @foreach($categories as $parent)
            <option value="{{ $parent->id }}"
                {{ old('parent_category_id', $category->parent_category_id ?? '') == $parent->id ? 'selected' : '' }}>
                {{ $parent->name }}
            </option>
            @endforeach
        </select>
        @error('parent_category_id')
        <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    {{-- Display Order --}}
    <div class="col-md-6 mb-3">
        <label class="form-label">Display Order</label>
        <input type="number" name="display_order" class="form-control border px-3" placeholder="0"
            value="{{ old('display_order', $category->display_order ?? 0) }}">
        @error('display_order')
        <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    {{-- Submit --}}
    <div class="col-12 text-end mt-3">
        <button type="submit" class="btn bg-gradient-dark">
            {{ isset($category) ? 'Update Category' : 'Create Category' }}
        </button>
    </div>
</div>