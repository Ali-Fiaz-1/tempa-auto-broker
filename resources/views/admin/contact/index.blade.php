@extends('layouts.dashboard')
@section('title', 'Messages')

@section('content')
<div class="dash-panel">
    @if($messages->isEmpty())
        <p class="muted">No messages.</p>
    @else
        <div class="dash-wrap-x"><table class="dash-table">
            <thead><tr><th>From</th><th>Subject</th><th>Received</th><th>Status</th><th></th></tr></thead>
            <tbody>
            @foreach($messages as $m)
                <tr>
                    <td><b>{{ $m->name }}</b><br><span class="muted mono" style="font-size:.76rem">{{ $m->email }}</span></td>
                    <td>{{ $m->subject ?: ' ' }}</td>
                    <td class="muted mono" style="font-size:.78rem">{{ $m->created_at->diffForHumans() }}</td>
                    <td><span class="badge badge--{{ $m->status }}">{{ $m->status }}</span></td>
                    <td><a href="{{ route('admin.contact.show', $m) }}" class="vehicle-card__link">Read</a></td>
                </tr>
            @endforeach
            </tbody>
        </table></div>
        <div style="margin-top:18px">{{ $messages->links() }}</div>
    @endif
</div>
@endsection
