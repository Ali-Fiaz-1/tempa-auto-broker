@extends('layouts.dashboard')
@section('title', $testimonial->exists ? 'Edit testimonial' : 'New testimonial')

@section('content')
<form method="POST" action="{{ $testimonial->exists ? route('admin.testimonials.update', $testimonial) : route('admin.testimonials.store') }}"
      enctype="multipart/form-data" class="dash-form" style="max-width:620px">
    @csrf
    @if($testimonial->exists) @method('PUT') @endif
    <div class="dash-panel">
        <div class="field-grid">
            <div class="field"><label>Name *</label><input type="text" name="name" required value="{{ old('name', $testimonial->name) }}"></div>
            <div class="field"><label>Role</label><input type="text" name="role" value="{{ old('role', $testimonial->role) }}"></div>
            <div class="field"><label>Location</label><input type="text" name="location" value="{{ old('location', $testimonial->location) }}"></div>
            <div class="field"><label>Rating *</label>
                <select name="rating" required>@for($i=5;$i>=1;$i--)<option value="{{ $i }}" @selected((int) old('rating', $testimonial->rating) === $i)>{{ $i }} stars</option>@endfor</select>
            </div>
            <div class="field"><label>Sort</label><input type="number" name="sort" value="{{ old('sort', $testimonial->sort ?? 0) }}"></div>
        </div>
        <div class="field" style="margin-top:12px"><label>Quote *</label><textarea name="quote" rows="4" required>{{ old('quote', $testimonial->quote) }}</textarea></div>
        <div class="field" style="margin-top:12px"><label>Avatar</label><input type="file" name="avatar" accept="image/*"></div>
        <div class="check-row" style="margin-top:12px">
            <label class="check-pill"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $testimonial->is_active ?? true))><span>Active</span></label>
        </div>
    </div>
    <div class="dash-actions">
        <button class="btn">{{ $testimonial->exists ? 'Save' : 'Create' }}</button>
        <a href="{{ route('admin.testimonials.index') }}" class="btn btn--ghost">Cancel</a>
    </div>
</form>
@endsection
