@extends('layouts.dashboard')
@section('title', 'Queries')

@section('content')
<div class="dash-panel">
    <form method="GET" class="dash-actions" style="margin-bottom:16px">
        <select name="status" onchange="this.form.submit()" style="background:var(--ink-2);border:1px solid var(--line);border-radius:9px;color:var(--text);padding:.6em .9em">
            <option value="">All statuses</option>
            @foreach(config('broker.inquiry_statuses') as $s)
                <option value="{{ $s }}" @selected(request('status') === $s)>{{ ucfirst(str_replace('_',' ',$s)) }}</option>
            @endforeach
        </select>
    </form>

    @if($inquiries->isEmpty())
        <p class="muted">No queries yet.</p>
    @else
        <div class="dash-wrap-x">
            <table class="dash-table">
                <thead><tr><th>Ref</th><th>Buyer</th><th>Wants</th><th>Vehicle</th><th>Received</th><th>Status</th><th></th></tr></thead>
                <tbody>
                @foreach($inquiries as $q)
                    <tr>
                        <td class="mono">{{ $q->reference }}</td>
                        <td>{{ $q->full_name }}<br><span class="muted mono" style="font-size:.76rem">{{ $q->phone }}</span></td>
                        <td>{{ trim($q->make.' '.$q->model) ?: ucfirst(str_replace('_',' ',$q->service_type)) }}
                            @if($q->budget_max)<br><span class="muted mono" style="font-size:.76rem">≤ ${{ number_format($q->budget_max) }}</span>@endif
                        </td>
                        <td>{{ $q->vehicle?->title() ?? ' ' }}</td>
                        <td class="muted mono" style="font-size:.78rem">{{ $q->created_at->diffForHumans() }}</td>
                        <td><span class="badge badge--{{ $q->status }}">{{ $q->statusLabel() }}</span></td>
                        <td><a href="{{ route('dealer.inquiries.show', $q) }}" class="vehicle-card__link">Open</a></td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <div style="margin-top:18px">{{ $inquiries->links() }}</div>
    @endif
</div>
@endsection
