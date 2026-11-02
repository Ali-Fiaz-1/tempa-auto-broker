@extends('layouts.dashboard')
@section('title', $make->exists ? 'Edit make' : 'New make')

@section('content')
<div style="max-width:640px">
    <form method="POST" action="{{ $make->exists ? route('admin.makes.update', $make) : route('admin.makes.store') }}" class="dash-form">
        @csrf
        @if($make->exists) @method('PUT') @endif
        <div class="dash-panel">
            <div class="field-grid">
                <div class="field"><label>Name *</label><input type="text" name="name" required value="{{ old('name', $make->name) }}"></div>
                <div class="field"><label>Sort</label><input type="number" name="sort" value="{{ old('sort', $make->sort ?? 0) }}"></div>
            </div>
            <div class="check-row" style="margin-top:12px">
                <label class="check-pill"><input type="checkbox" name="is_popular" value="1" @checked(old('is_popular', $make->is_popular))><span>Popular make</span></label>
            </div>
        </div>
        <div class="dash-actions">
            <button class="btn">{{ $make->exists ? 'Save make' : 'Create make' }}</button>
            <a href="{{ route('admin.makes.index') }}" class="btn btn--ghost">Cancel</a>
        </div>
    </form>

    @if($make->exists)
        <form method="POST" action="{{ route('admin.makes.models', $make) }}" class="dash-form" style="margin-top:22px">
            @csrf @method('PUT')
            <div class="dash-panel">
                <h2>Models</h2>
                <p class="muted" style="font-size:.85rem;margin-bottom:10px">One per line. Optionally add a body type after a pipe: <span class="mono">Camry | Sedan</span></p>
                <div class="field">
                    <textarea name="models_text" rows="12">{{ $make->models->map(fn($m) => $m->name.($m->body_type ? ' | '.$m->body_type : ''))->implode("\n") }}</textarea>
                </div>
                <button class="btn btn--sm" style="margin-top:12px">Sync models</button>
            </div>
        </form>
    @endif
</div>
@endsection
