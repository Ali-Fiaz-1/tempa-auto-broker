@extends('layouts.dashboard')
@section('title', 'Categories')
@section('topbar_actions')<a href="{{ route('admin.categories.create') }}" class="btn btn--sm">New category</a>@endsection

@section('content')
<div class="dash-panel">
    @if($categories->isEmpty())
        <p class="muted">No categories yet.</p>
    @else
        <div class="dash-wrap-x"><table class="dash-table">
            <thead><tr><th>Name</th><th>Slug</th><th>Vehicles</th><th>Home</th><th>Active</th><th></th></tr></thead>
            <tbody>
            @foreach($categories as $c)
                <tr>
                    <td><b>{{ $c->name }}</b></td>
                    <td class="mono">{{ $c->slug }}</td>
                    <td>{{ $c->vehicles_count }}</td>
                    <td>{!! $c->show_on_home ? '<span class="badge badge--published">Yes</span>' : '<span class="badge">No</span>' !!}</td>
                    <td>{!! $c->is_active ? '<span class="badge badge--published">Active</span>' : '<span class="badge badge--archived">Off</span>' !!}</td>
                    <td class="dash-actions">
                        <a href="{{ route('admin.categories.edit', $c) }}" class="vehicle-card__link">Edit</a>
                        <form method="POST" action="{{ route('admin.categories.destroy', $c) }}" onsubmit="return confirm('Delete category?')">@csrf @method('DELETE')<button class="vehicle-card__link" style="background:none;border:none;color:var(--bad)">Delete</button></form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table></div>
    @endif
</div>
@endsection
