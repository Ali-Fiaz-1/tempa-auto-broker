@extends('layouts.dashboard')
@section('title', 'Queries')

@section('content')
<div class="dash-panel">
    <form method="GET" class="dash-actions" style="margin-bottom:16px">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Name / email / ref" style="background:var(--ink-2);border:1px solid var(--line);border-radius:9px;color:var(--text);padding:.6em .9em">
        <select name="status" onchange="this.form.submit()" style="background:var(--ink-2);border:1px solid var(--line);border-radius:9px;color:var(--text);padding:.6em .9em">
            <option value="">Any status</option>
            @foreach(config('broker.inquiry_statuses') as $s)<option value="{{ $s }}" @selected(request('status') === $s)>{{ ucfirst(str_replace('_',' ',$s)) }}</option>@endforeach
        </select>
        <select name="assignment" onchange="this.form.submit()" style="background:var(--ink-2);border:1px solid var(--line);border-radius:9px;color:var(--text);padding:.6em .9em">
            <option value="">All</option>
            <option value="unassigned" @selected(request('assignment') === 'unassigned')>Unassigned</option>
            <option value="assigned" @selected(request('assignment') === 'assigned')>Assigned</option>
        </select>
        <button class="btn btn--sm">Filter</button>
    </form>

    <div class="dash-wrap-x"><table class="dash-table">
        <thead><tr><th>Ref</th><th>Buyer</th><th>Wants</th><th>Vehicle</th><th>Routed to</th><th>Status</th><th></th></tr></thead>
        <tbody>
        @foreach($inquiries as $q)
            <tr>
                <td class="mono">{{ $q->reference }}</td>
                <td>{{ $q->full_name }}<br><span class="muted mono" style="font-size:.74rem">{{ $q->email }}</span></td>
                <td>{{ trim($q->make.' '.$q->model) ?: ucfirst(str_replace('_',' ',$q->service_type)) }}</td>
                <td>{{ $q->vehicle?->title() ?? ' ' }}</td>
                <td>{{ $q->dealer?->business_name ?? ' ' }}</td>
                <td><span class="badge badge--{{ $q->status }}">{{ $q->statusLabel() }}</span></td>
                <td><a href="{{ route('admin.inquiries.show', $q) }}" class="vehicle-card__link">Open</a></td>
            </tr>
        @endforeach
        </tbody>
    </table></div>
    <div style="margin-top:18px">{{ $inquiries->links() }}</div>
</div>
@endsection
