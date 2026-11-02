@extends('layouts.site')
@section('title', $service['title'])

@section('content')
@php
    $copy = [
        'financing' => ['We work with a wide network of lenders plus in-house Buy Here Pay Here options. Whatever your credit looks like, there is usually a path. We find it and structure it around a payment you can actually live with.',
            ['Prime and subprime lenders', 'Buy Here Pay Here approvals', 'First-time buyer programs', 'No credit pulled from the query form']],
        'leasing' => ['Leasing keeps you in a newer vehicle with a lower monthly outlay. Tell us the model, your annual mileage and your target payment. We source the car and negotiate the lease terms.',
            ['New and pre-owned lease structures', 'Mileage packages to match your driving', 'Lease-end buyout guidance', 'Early upgrade planning']],
        'credit-restoration' => ['A structured plan to clean up and rebuild your credit profile so your next approval lands on stronger terms. We map the steps, you work the plan, we re-run the numbers.',
            ['Report review and dispute guidance', 'Rebuild strategy and timeline', 'Lender-ready preparation', 'Re-application when the time is right']],
        'vehicle-purchase' => ['You name the vehicle. We source it from our dealer network, inspect it, verify history, and handle every piece of paperwork through to delivery.',
            ['Nationwide sourcing', 'Independent inspection', 'History and title verification', 'Paperwork and delivery handled']],
        'negotiation' => ['Already found a car? Hand us the deal. Fifteen years on the dealer side means we know the levers. Price, trade value, rate, add-ons. And we pull them for you.',
            ['Price and out-the-door negotiation', 'Trade-in value defence', 'Finance and rate review', 'Add-on and fee removal']],
    ][$slug] ?? ['', []];
@endphp

<section class="section" style="padding-top:clamp(120px,16vw,190px)">
    <div class="shell">
        <p class="breadcrumb"><a href="{{ route('services.index') }}">Services</a> / <span class="muted">{{ $service['title'] }}</span></p>
        <div class="grid grid--2" style="gap:48px;margin-top:16px;align-items:start">
            <div class="flow">
                <span class="feature-card__icon"><x-icon :name="$service['icon']" :size="24" /></span>
                <h1 class="h-lg" data-split>{{ $service['title'] }}</h1>
                <p class="lede">{{ $service['blurb'] }}</p>
                <p class="muted">{{ $copy[0] }}</p>
                <ul style="list-style:none;padding:0;display:grid;gap:12px;margin:6px 0 0">
                    @foreach($copy[1] as $point)
                        <li style="display:flex;gap:10px"><x-icon name="check" :size="18" /> {{ $point }}</li>
                    @endforeach
                </ul>
                <div style="display:flex;gap:12px;flex-wrap:wrap;margin-top:10px">
                    <a href="{{ route('home') }}#query" class="btn btn--lg magnetic">Start a query</a>
                    <a href="{{ config('broker.business.phone_href') }}" class="btn btn--ghost btn--lg magnetic">Call {{ config('broker.business.phone') }}</a>
                </div>
            </div>

            <aside class="query-card flow">
                <h2 class="h-sm">Other services</h2>
                @foreach($services as $s => $meta)
                    @continue($s === $slug)
                    <a href="{{ route('services.show', $s) }}" style="display:flex;gap:12px;align-items:center;padding:12px 0;border-bottom:1px solid var(--line-soft)">
                        <span class="feature-card__icon" style="width:40px;height:40px"><x-icon :name="$meta['icon']" :size="18" /></span>
                        <span><b style="font-family:var(--font-display)">{{ $meta['title'] }}</b></span>
                    </a>
                @endforeach
            </aside>
        </div>
    </div>
</section>
@endsection
