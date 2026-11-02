@extends('layouts.site')
@section('title', 'About')

@section('content')
@php $biz = config('broker.business'); @endphp
<section class="section" style="padding-top:clamp(120px,16vw,190px)">
    <div class="shell">
        <div class="grid grid--2" style="gap:48px;align-items:center">
            <div class="flow">
                <span class="eyebrow">About</span>
                <h1 class="h-lg" data-split>{{ $biz['years'] }} years in the car business, now on your side of it</h1>
                <p class="lede">{{ $biz['name'] }} is run by {{ $biz['owner'] }}, based in the {{ $biz['address'] }}.
                    After 15 years in retail car sales, the idea here is simple. We represent the buyer, not the lot.</p>
                <p class="muted">We source vehicles from a dealer network, arrange financing and leasing for any credit
                    situation, run credit restoration plans, and negotiate deals buyers bring to us. One point of contact,
                    open {{ $biz['hours'] }}, across {{ $biz['service_area'] }}.</p>
                <div style="display:flex;gap:12px;flex-wrap:wrap;margin-top:8px">
                    <a href="{{ route('home') }}#query" class="btn btn--lg magnetic">Start a query</a>
                    <a href="{{ route('contact') }}" class="btn btn--ghost btn--lg magnetic">Contact us</a>
                </div>
            </div>
            <div class="cat-tile" style="aspect-ratio:4/5">
                <img src="{{ public_asset('cars/Land Rover/Range Rover.jpg') }}" alt="">
            </div>
        </div>

        <div class="grid grid--4" style="margin-top:56px">
            @foreach($services as $slug => $service)
                <a href="{{ route('services.show', $slug) }}" class="feature-card reveal">
                    <span class="feature-card__icon"><x-icon :name="$service['icon']" :size="22" /></span>
                    <h3 style="font-size:1.05rem">{{ $service['title'] }}</h3>
                </a>
            @endforeach
        </div>

        <div class="grid grid--3" style="margin-top:44px">
            <div class="step"><h3><x-icon name="phone" :size="18" /> Call</h3><p><a href="{{ $biz['phone_href'] }}">{{ $biz['phone'] }}</a></p></div>
            <div class="step"><h3><x-icon name="mail" :size="18" /> Email</h3><p><a href="mailto:{{ $biz['email'] }}">{{ $biz['email'] }}</a></p></div>
            <div class="step"><h3><x-icon name="pin" :size="18" /> Area</h3><p>{{ $biz['address'] }}</p></div>
        </div>
    </div>
</section>
@endsection
