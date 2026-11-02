@extends('layouts.dashboard')
@section('title', 'Overview')
@section('topbar_actions')<a href="{{ route('admin.vehicles.create') }}" class="btn btn--sm">Add vehicle</a>@endsection

@section('content')
@php $area = 'admin'; @endphp
<div class="dash-cards">
    <div class="dash-stat"><b>{{ $stats['vehicles'] }}</b><span>Vehicles</span></div>
    <div class="dash-stat"><b>{{ $stats['vehicles_published'] }}</b><span>Published</span></div>
    <div class="dash-stat"><b>{{ $stats['vehicles_pending'] }}</b><span>Pending review</span></div>
    <div class="dash-stat"><b>{{ $stats['dealers'] }}</b><span>Dealers</span></div>
    <div class="dash-stat"><b>{{ $stats['dealers_pending'] }}</b><span>Dealers pending</span></div>
    <div class="dash-stat"><b>{{ $stats['inquiries_new'] }}</b><span>New queries</span></div>
    <div class="dash-stat"><b>{{ $stats['unassigned'] }}</b><span>Unassigned queries</span></div>
    <div class="dash-stat"><b>{{ $stats['messages_new'] }}</b><span>New messages</span></div>
</div>

@if($pendingDealers->isNotEmpty())
<div class="dash-panel">
    <h2>Dealers awaiting approval</h2>
    <div class="dash-wrap-x"><table class="dash-table">
        <thead><tr><th>Business</th><th>Contact</th><th>Registered</th><th></th></tr></thead>
        <tbody>
        @foreach($pendingDealers as $d)
            <tr>
                <td><b>{{ $d->business_name }}</b></td>
                <td>{{ $d->user->name }}<br><span class="muted mono" style="font-size:.76rem">{{ $d->user->email }}</span></td>
                <td class="muted mono" style="font-size:.78rem">{{ $d->created_at->diffForHumans() }}</td>
                <td class="dash-actions">
                    <form method="POST" action="{{ route('admin.dealers.status', $d) }}">@csrf @method('PATCH')<input type="hidden" name="status" value="approved"><button class="btn btn--sm">Approve</button></form>
                    <a href="{{ route('admin.dealers.show', $d) }}" class="vehicle-card__link">View</a>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table></div>
</div>
@endif

<div class="dash-panel">
    <h2>Latest queries</h2>
    <div class="dash-wrap-x"><table class="dash-table">
        <thead><tr><th>Ref</th><th>Buyer</th><th>Wants</th><th>Routed to</th><th>Status</th><th></th></tr></thead>
        <tbody>
        @foreach($recentInquiries as $q)
            <tr>
                <td class="mono">{{ $q->reference }}</td>
                <td>{{ $q->full_name }}</td>
                <td>{{ trim($q->make.' '.$q->model) ?: ucfirst(str_replace('_',' ',$q->service_type)) }}</td>
                <td>{{ $q->dealer?->business_name ?? ($q->vehicle ? 'Vehicle dealer' : 'Unassigned') }}</td>
                <td><span class="badge badge--{{ $q->status }}">{{ $q->statusLabel() }}</span></td>
                <td><a href="{{ route('admin.inquiries.show', $q) }}" class="vehicle-card__link">Open</a></td>
            </tr>
        @endforeach
        </tbody>
    </table></div>
</div>
@endsection
