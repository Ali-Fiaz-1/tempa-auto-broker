@extends('layouts.dashboard')
@section('title', $dealer->business_name)

@section('content')
<div class="grid" style="grid-template-columns:1fr 1.4fr;gap:22px;align-items:start">
    <div class="dash-panel">
        <h2>Dealer</h2>
        <p style="margin:0"><b>{{ $dealer->business_name }}</b></p>
        <p class="muted mono" style="font-size:.84rem;margin:8px 0 0">
            {{ $dealer->user->name }}<br>{{ $dealer->user->email }}<br>{{ $dealer->phone ?: ' ' }}<br>
            {{ $dealer->address ?: '' }} {{ $dealer->city }}, {{ $dealer->state }} {{ $dealer->zip }}<br>
            @if($dealer->license_no)Licence {{ $dealer->license_no }}<br>@endif
        </p>
        @if($dealer->bio)<p class="muted" style="font-size:.88rem;margin-top:10px">{{ $dealer->bio }}</p>@endif
        <p style="margin-top:12px"><span class="badge badge--{{ $dealer->status }}">{{ $dealer->status }}</span></p>
        <div class="dash-actions" style="margin-top:14px">
            @foreach(['approved' => 'Approve', 'suspended' => 'Suspend', 'pending' => 'Set pending'] as $s => $label)
                @continue($dealer->status === $s)
                <form method="POST" action="{{ route('admin.dealers.status', $dealer) }}">@csrf @method('PATCH')<input type="hidden" name="status" value="{{ $s }}"><button class="btn btn--sm {{ $s === 'suspended' ? 'btn--ghost' : '' }}">{{ $label }}</button></form>
            @endforeach
        </div>
        <p class="muted mono" style="font-size:.78rem;margin-top:14px">{{ $dealer->vehicles_count }} vehicles, {{ $dealer->inquiries_count }} queries</p>
    </div>

    <div class="dash-panel">
        <h2>Recent vehicles</h2>
        @if($vehicles->isEmpty())
            <p class="muted">None yet.</p>
        @else
            <div class="grid grid--3">
                @foreach($vehicles as $v)
                    <a href="{{ route('admin.vehicles.edit', $v) }}" class="vehicle-card">
                        <span class="vehicle-card__media"><img src="{{ $v->primaryImageUrl() }}" alt=""></span>
                        <span class="vehicle-card__body"><b class="vehicle-card__title">{{ $v->title() }}</b><span class="badge badge--{{ $v->status }}">{{ $v->status }}</span></span>
                    </a>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
