@extends('layouts.dashboard')
@section('title', $vehicle->exists ? 'Edit vehicle' : 'Add vehicle')

@section('content')
@php $area = 'dealer'; @endphp
<form method="POST"
      action="{{ $vehicle->exists ? route('dealer.vehicles.update', $vehicle) : route('dealer.vehicles.store') }}"
      enctype="multipart/form-data">
    @csrf
    @if($vehicle->exists) @method('PUT') @endif

    @include('partials.vehicle-fields')

    <div class="dash-actions">
        <button type="submit" class="btn">{{ $vehicle->exists ? 'Save vehicle' : 'Create vehicle' }}</button>
        <a href="{{ route('dealer.vehicles.index') }}" class="btn btn--ghost">Cancel</a>
        @if($vehicle->exists && $vehicle->status === 'published')
            <a href="{{ route('inventory.show', $vehicle->slug) }}" target="_blank" class="btn btn--ghost btn--sm">View live</a>
        @endif
    </div>
</form>
@endsection
