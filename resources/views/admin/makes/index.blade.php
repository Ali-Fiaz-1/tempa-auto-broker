@extends('layouts.dashboard')
@section('title', 'Makes & models')
@section('topbar_actions')<a href="{{ route('admin.makes.create') }}" class="btn btn--sm">New make</a>@endsection

@section('content')
<div class="dash-panel">
    <p class="muted" style="font-size:.88rem;margin-bottom:14px">These feed the query-form dropdowns and the auto-fill engine that completes buyer queries.</p>
    <div class="dash-wrap-x"><table class="dash-table">
        <thead><tr><th>Make</th><th>Models</th><th>Popular</th><th></th></tr></thead>
        <tbody>
        @foreach($makes as $m)
            <tr>
                <td><b>{{ $m->name }}</b></td>
                <td>{{ $m->models_count }}</td>
                <td>{!! $m->is_popular ? '<span class="badge badge--published">Popular</span>' : '<span class="badge"> </span>' !!}</td>
                <td class="dash-actions">
                    <a href="{{ route('admin.makes.edit', $m) }}" class="vehicle-card__link">Edit</a>
                    <form method="POST" action="{{ route('admin.makes.destroy', $m) }}" onsubmit="return confirm('Delete make and its models?')">@csrf @method('DELETE')<button class="vehicle-card__link" style="background:none;border:none;color:var(--bad)">Delete</button></form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table></div>
</div>
@endsection
