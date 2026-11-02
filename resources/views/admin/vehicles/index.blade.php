@extends('layouts.dashboard')
@section('title', 'Vehicles')
@section('topbar_actions')<a href="{{ route('admin.vehicles.create') }}" class="btn btn--sm">Add vehicle</a>@endsection

@section('content')
<div class="dash-panel">
    <form method="GET" class="dash-actions" style="margin-bottom:16px">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Make / model / stock" style="background:var(--ink-2);border:1px solid var(--line);border-radius:9px;color:var(--text);padding:.6em .9em">
        <select name="status" onchange="this.form.submit()" style="background:var(--ink-2);border:1px solid var(--line);border-radius:9px;color:var(--text);padding:.6em .9em">
            <option value="">Any status</option>
            @foreach(config('broker.vehicle_statuses') as $s)<option value="{{ $s }}" @selected(request('status') === $s)>{{ ucfirst($s) }}</option>@endforeach
        </select>
        <select name="source" onchange="this.form.submit()" style="background:var(--ink-2);border:1px solid var(--line);border-radius:9px;color:var(--text);padding:.6em .9em">
            <option value="">All sources</option>
            <option value="platform" @selected(request('source') === 'platform')>Platform (admin)</option>
            <option value="dealer" @selected(request('source') === 'dealer')>Dealer</option>
        </select>
        <button class="btn btn--sm">Filter</button>
    </form>

    @if($vehicles->isEmpty())
        <p class="muted">No vehicles.</p>
    @else
        <div class="dash-wrap-x"><table class="dash-table">
            <thead><tr><th></th><th>Vehicle</th><th>Source</th><th>Price</th><th>Status</th><th></th></tr></thead>
            <tbody>
            @foreach($vehicles as $v)
                <tr>
                    <td><img class="thumb" src="{{ $v->primaryImageUrl() }}" alt=""></td>
                    <td><b>{{ $v->title() }}</b><br><span class="muted mono" style="font-size:.76rem">{{ $v->body_type }}, {{ $v->stock_number ?: 'no stock #' }}</span></td>
                    <td>{{ $v->dealer?->business_name ?? 'Platform' }}</td>
                    <td>{{ $v->price ? '$'.number_format($v->price).($v->price_public ? '' : ' (hidden)') : ' ' }}</td>
                    <td><span class="badge badge--{{ $v->status }}">{{ $v->status }}</span></td>
                    <td class="dash-actions">
                        <a href="{{ route('admin.vehicles.edit', $v) }}" class="vehicle-card__link">Edit</a>
                        <form method="POST" action="{{ route('admin.vehicles.destroy', $v) }}" onsubmit="return confirm('Delete vehicle?')">@csrf @method('DELETE')<button class="vehicle-card__link" style="background:none;border:none;color:var(--bad)">Delete</button></form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table></div>
        <div style="margin-top:18px">{{ $vehicles->links() }}</div>
    @endif
</div>
@endsection
