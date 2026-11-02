@extends('layouts.site')
@section('title', $category->name.' vehicles')

@section('content')
<section class="section" style="padding-top:clamp(140px,18vw,220px)">
    <div class="shell shell--wide">
        <p class="breadcrumb"><a href="{{ route('inventory.index') }}">Inventory</a> / <span class="muted">{{ $category->name }}</span></p>
        <h1 class="h1 reveal" data-split style="margin:14px 0 10px">{{ $category->name }}</h1>
        @if($category->description)<p class="lede reveal">{{ $category->description }}</p>@endif

        <div style="margin-top:clamp(40px,6vw,72px)">
            @if($vehicles->isEmpty())
                <div class="alert">Nothing in this category yet. <a href="{{ route('home') }}#inquiry" style="color:var(--accent-2)">Start an inquiry</a> and we'll source one.</div>
            @else
                <div class="vgrid">
                    @foreach($vehicles as $vehicle)
                        <x-vehicle-card :vehicle="$vehicle" />
                    @endforeach
                </div>
                <div style="margin-top:48px">{{ $vehicles->links() }}</div>
            @endif
        </div>
    </div>
</section>
@endsection
