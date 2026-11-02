@extends('layouts.site')
@section('title', 'Services')

@section('content')
<section class="section" style="padding-top:clamp(120px,16vw,190px)">
    <div class="shell">
        <span class="eyebrow">What we do</span>
        <h1 class="h-lg" data-split style="margin:12px 0 10px">Services</h1>
        <p class="lede">Five ways Tampa Auto Broker gets you into the right vehicle. Or fixes what's stopping you.</p>

        <div class="grid grid--2" style="margin-top:38px">
            @foreach($services as $slug => $service)
                <a href="{{ route('services.show', $slug) }}" class="feature-card reveal">
                    <span class="feature-card__icon"><x-icon :name="$service['icon']" :size="24" /></span>
                    <h3>{{ $service['title'] }}</h3>
                    <p>{{ $service['blurb'] }}</p>
                    <span class="feature-card__more">Learn more <x-icon name="arrow" :size="13" /></span>
                </a>
            @endforeach
        </div>

        <div class="cta-band reveal" style="margin-top:48px">
            <h2 class="h-md">Not sure which fits? Send a query. We'll point you the right way.</h2>
            <a href="{{ route('home') }}#query" class="btn btn--dark btn--lg magnetic">Start a query</a>
        </div>
    </div>
</section>
@endsection
