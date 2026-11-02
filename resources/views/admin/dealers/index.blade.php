@extends('layouts.dashboard')
@section('title', 'Dealers')

@section('content')
<div class="dash-panel">
    <form method="GET" class="dash-actions" style="margin-bottom:16px">
        <select name="status" onchange="this.form.submit()" style="background:var(--ink-2);border:1px solid var(--line);border-radius:9px;color:var(--text);padding:.6em .9em">
            <option value="">All</option>
            @foreach(['pending','approved','suspended'] as $s)<option value="{{ $s }}" @selected(request('status') === $s)>{{ ucfirst($s) }}</option>@endforeach
        </select>
    </form>
    <div class="dash-wrap-x"><table class="dash-table">
        <thead><tr><th>Business</th><th>Owner</th><th>Vehicles</th><th>Queries</th><th>Status</th><th></th></tr></thead>
        <tbody>
        @foreach($dealers as $d)
            <tr>
                <td><b>{{ $d->business_name }}</b><br><span class="muted mono" style="font-size:.76rem">{{ $d->city }}{{ $d->license_no ? ', Lic '.$d->license_no : '' }}</span></td>
                <td>{{ $d->user->name }}<br><span class="muted mono" style="font-size:.76rem">{{ $d->user->email }}</span></td>
                <td>{{ $d->vehicles_count }}</td>
                <td>{{ $d->inquiries_count }}</td>
                <td><span class="badge badge--{{ $d->status }}">{{ $d->status }}</span></td>
                <td class="dash-actions">
                    <a href="{{ route('admin.dealers.show', $d) }}" class="vehicle-card__link">View</a>
                    @if($d->status !== 'approved')
                        <form method="POST" action="{{ route('admin.dealers.status', $d) }}">@csrf @method('PATCH')<input type="hidden" name="status" value="approved"><button class="vehicle-card__link" style="background:none;border:none;color:var(--ok)">Approve</button></form>
                    @endif
                    @if($d->status !== 'suspended')
                        <form method="POST" action="{{ route('admin.dealers.status', $d) }}">@csrf @method('PATCH')<input type="hidden" name="status" value="suspended"><button class="vehicle-card__link" style="background:none;border:none;color:var(--bad)">Suspend</button></form>
                    @endif
                </td>
            </tr>
        @endforeach
        </tbody>
    </table></div>
    <div style="margin-top:18px">{{ $dealers->links() }}</div>
</div>
@endsection
