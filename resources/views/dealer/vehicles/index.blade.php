@extends('layouts.dashboard')
@section('title', 'My vehicles')
@section('topbar_actions')<a href="{{ route('dealer.vehicles.create') }}" class="btn btn--sm">Add a vehicle</a>@endsection

@section('content')
<div class="dash-panel">
    <form method="GET" class="dash-actions" style="margin-bottom:16px">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Search make / model" class="field" style="background:var(--ink-2);border:1px solid var(--line);border-radius:9px;color:var(--text);padding:.6em .9em">
        <select name="status" onchange="this.form.submit()" style="background:var(--ink-2);border:1px solid var(--line);border-radius:9px;color:var(--text);padding:.6em .9em">
            <option value="">All statuses</option>
            @foreach(config('broker.vehicle_statuses') as $s)
                <option value="{{ $s }}" @selected(request('status') === $s)>{{ ucfirst($s) }}</option>
            @endforeach
        </select>
        <button class="btn btn--sm">Filter</button>
    </form>

    @if($vehicles->isEmpty())
        <p class="muted">No vehicles found. <a href="{{ route('dealer.vehicles.create') }}" style="color:var(--rust-2)">Add one</a>.</p>
    @else
        <div class="dash-wrap-x">
            <table class="dash-table">
                <thead><tr><th></th><th>Vehicle</th><th>Stock</th><th>Price</th><th>Status</th><th>Photos</th><th></th></tr></thead>
                <tbody>
                @foreach($vehicles as $v)
                    <tr>
                        <td><img class="thumb" src="{{ $v->primaryImageUrl() }}" alt=""></td>
                        <td><b>{{ $v->title() }}</b><br><span class="muted mono" style="font-size:.78rem">{{ $v->body_type }}, {{ $v->mileage ? number_format($v->mileage).' mi' : ' ' }}</span></td>
                        <td class="mono">{{ $v->stock_number ?: ' ' }}</td>
                        <td>{{ $v->price ? ($v->price_public ? '$'.number_format($v->price) : '$'.number_format($v->price).' (hidden)') : ' ' }}</td>
                        <td><span class="badge badge--{{ $v->status }}">{{ $v->status }}</span></td>
                        <td>{{ $v->images->count() }}</td>
                        <td class="dash-actions">
                            <a href="{{ route('dealer.vehicles.edit', $v) }}" class="vehicle-card__link">Edit</a>
                            <form method="POST" action="{{ route('dealer.vehicles.destroy', $v) }}" onsubmit="return confirm('Remove this vehicle?')">
                                @csrf @method('DELETE')
                                <button class="vehicle-card__link" style="background:none;border:none;color:var(--bad)">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <div style="margin-top:18px">{{ $vehicles->links() }}</div>
    @endif
</div>
@endsection
