@extends('layouts.dashboard')
@section('title', $category->exists ? 'Edit category' : 'New category')

@section('content')
<form method="POST" action="{{ $category->exists ? route('admin.categories.update', $category) : route('admin.categories.store') }}"
      enctype="multipart/form-data" class="dash-form" style="max-width:640px">
    @csrf
    @if($category->exists) @method('PUT') @endif

    <div class="dash-panel">
        <div class="field-grid">
            <div class="field"><label>Name *</label><input type="text" name="name" required value="{{ old('name', $category->name) }}"></div>
            <div class="field"><label>Slug</label><input type="text" name="slug" value="{{ old('slug', $category->slug) }}" placeholder="auto"></div>
            <div class="field"><label>Sort</label><input type="number" name="sort" value="{{ old('sort', $category->sort ?? 0) }}"></div>
            <div class="field"><label>Icon key</label><input type="text" name="icon" value="{{ old('icon', $category->icon) }}" placeholder="car / suv / truck"></div>
        </div>
        <div class="field" style="margin-top:12px"><label>Description</label><textarea name="description" rows="3">{{ old('description', $category->description) }}</textarea></div>
        <div class="field" style="margin-top:12px"><label>Image</label><input type="file" name="image" accept="image/*"></div>
        @if($category->image_path)<img src="{{ \Storage::url($category->image_path) }}" class="thumb" style="width:120px;height:80px;margin-top:10px" alt="">@endif
        <div class="check-row" style="margin-top:14px">
            <label class="check-pill"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $category->is_active ?? true))><span>Active</span></label>
            <label class="check-pill"><input type="checkbox" name="show_on_home" value="1" @checked(old('show_on_home', $category->show_on_home ?? true))><span>Show on home</span></label>
        </div>
    </div>

    <div class="dash-actions">
        <button class="btn">{{ $category->exists ? 'Save' : 'Create' }}</button>
        <a href="{{ route('admin.categories.index') }}" class="btn btn--ghost">Cancel</a>
    </div>
</form>
@endsection
