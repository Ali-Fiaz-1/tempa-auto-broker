@extends('layouts.site')
@section('title', 'How it works')

@section('content')
<section class="section" style="padding-top:clamp(120px,16vw,190px)">
    <div class="shell">
        <span class="eyebrow">The process</span>
        <h1 class="h-lg" data-split style="margin:12px 0 10px">How it works</h1>
        <p class="lede">A broker model: you tell us the target, we do the legwork with dealers and lenders, and buyers never juggle multiple showrooms.</p>

        <div class="steps" style="margin-top:40px">
            <div class="step reveal">
                <h3>Submit the query</h3>
                <p>Use the form with make, model, year range and budget. Or just a body style and a monthly number. Add financing, trade-in or credit-restoration needs.</p>
            </div>
            <div class="step reveal">
                <h3>The system completes it</h3>
                <p>Missing details are auto-filled where possible. Body type from the model, a sensible year window, a suggested down payment. Everything is flagged for review.</p>
            </div>
            <div class="step reveal">
                <h3>A broker reviews &amp; finalises</h3>
                <p>A real person checks the record, corrects anything, and confirms the details before the query is stored and worked.</p>
            </div>
            <div class="step reveal">
                <h3>You get matched options</h3>
                <p>Vehicles that fit. From our listings and our dealer network. Plus financing or lease structures built around your situation.</p>
            </div>
            <div class="step reveal">
                <h3>We negotiate</h3>
                <p>Price, trade value, rate and fees handled on your behalf using dealer-side experience.</p>
            </div>
            <div class="step reveal">
                <h3>You take delivery</h3>
                <p>Paperwork completed, vehicle inspected, keys in hand.</p>
            </div>
        </div>

        <div class="query-card reveal" style="margin-top:44px">
            <h2 class="h-sm" style="margin-bottom:8px">On the dealer side</h2>
            <p class="muted" style="font-size:.95rem">Dealers list vehicles from their own dashboard. Those listings appear on the
                marketplace with no dealer branding. Buyers see the car, not the seller. When a buyer submits a query on a
                listing, it routes privately to that dealer, who then contacts the buyer to work the deal.</p>
            <a href="{{ route('login') }}" class="btn btn--sm magnetic" style="margin-top:14px">Dealer portal</a>
        </div>
    </div>
</section>
@endsection
