@extends('layouts.dashboard')
@section('title', 'Testimonials')
@section('topbar_actions')<a href="{{ route('admin.testimonials.create') }}" class="btn btn--sm">New testimonial</a>@endsection

@section('content')
<div class="dash-panel">
    @if($testimonials->isEmpty())
        <p class="muted">No testimonials yet.</p>
    @else
        <div class="dash-wrap-x"><table class="dash-table">
            <thead><tr><th>Name</th><th>Quote</th><th>Rating</th><th>Active</th><th></th></tr></thead>
            <tbody>
            @foreach($testimonials as $t)
                <tr>
                    <td><b>{{ $t->name }}</b><br><span class="muted mono" style="font-size:.76rem">{{ $t->role }}{{ $t->location ? ', '.$t->location : '' }}</span></td>
                    <td class="muted" style="max-width:360px">{{ \Illuminate\Support\Str::limit($t->quote, 90) }}</td>
                    <td>{{ str_repeat('★', $t->rating) }}</td>
                    <td>{!! $t->is_active ? '<span class="badge badge--published">On</span>' : '<span class="badge">Off</span>' !!}</td>
                    <td class="dash-actions">
                        <a href="{{ route('admin.testimonials.edit', $t) }}" class="vehicle-card__link">Edit</a>
                        <form method="POST" action="{{ route('admin.testimonials.destroy', $t) }}" onsubmit="return confirm('Delete?')">@csrf @method('DELETE')<button class="vehicle-card__link" style="background:none;border:none;color:var(--bad)">Delete</button></form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table></div>
    @endif
</div>
@endsection
