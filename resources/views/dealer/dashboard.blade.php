@extends('layouts.dashboard')
@section('title', 'Overview')
@section('topbar_actions')
    <a href="{{ route('dealer.vehicles.create') }}" class="btn btn--sm">Add a vehicle</a>
@endsection

@section('content')
<div class="dash-cards">
    <div class="dash-stat"><b>{{ $stats['vehicles_total'] }}</b><span>Total vehicles</span></div>
    <div class="dash-stat"><b>{{ $stats['vehicles_published'] }}</b><span>Published</span></div>
    <div class="dash-stat"><b>{{ $stats['vehicles_draft'] }}</b><span>Draft / pending</span></div>
    <div class="dash-stat"><b>{{ $stats['inquiries_new'] }}</b><span>New queries</span></div>
    <div class="dash-stat"><b>{{ $stats['inquiries_open'] }}</b><span>Open queries</span></div>
</div>

<div class="dash-panel">
    <h2>Latest queries</h2>
    @if($recentInquiries->isEmpty())
        <p class="muted">No queries yet. They'll appear here the moment a buyer submits one on your listings.</p>
    @else
        <div class="dash-wrap-x">
            <table class="dash-table">
                <thead><tr><th>Ref</th><th>Buyer</th><th>Vehicle</th><th>Status</th><th></th></tr></thead>
                <tbody>
                @foreach($recentInquiries as $q)
                    <tr>
                        <td class="mono">{{ $q->reference }}</td>
                        <td>{{ $q->full_name }}</td>
                        <td>{{ $q->vehicle?->title() ?? trim($q->make.' '.$q->model) ?: 'General' }}</td>
                        <td><span class="badge badge--{{ $q->status }}">{{ $q->statusLabel() }}</span></td>
                        <td><a href="{{ route('dealer.inquiries.show', $q) }}" class="vehicle-card__link">Open</a></td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

<div class="dash-panel">
    <h2>Your recent vehicles</h2>
    @if($recentVehicles->isEmpty())
        <p class="muted">No vehicles yet. <a href="{{ route('dealer.vehicles.create') }}" style="color:var(--rust-2)">Add your first one</a>.</p>
    @else
        <div class="grid grid--4">
            @foreach($recentVehicles as $v)
                <a href="{{ route('dealer.vehicles.edit', $v) }}" class="vehicle-card">
                    <span class="vehicle-card__media"><img src="{{ $v->primaryImageUrl() }}" alt=""></span>
                    <span class="vehicle-card__body">
                        <b class="vehicle-card__title">{{ $v->title() }}</b>
                        <span class="badge badge--{{ $v->status }}">{{ $v->status }}</span>
                    </span>
                </a>
            @endforeach
        </div>
    @endif
</div>
@endsection
