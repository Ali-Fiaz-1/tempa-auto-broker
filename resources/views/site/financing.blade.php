@extends('layouts.site')
@section('title', 'Financing & vehicle query')

@section('content')
<section class="section" style="padding-top:clamp(120px,16vw,180px)">
    <div class="shell">
        <div class="grid grid--2" style="gap:44px;align-items:start">
            <div class="flow">
                <span class="eyebrow">Financing, Buy Here Pay Here</span>
                <h1 class="h-lg" data-split>Every credit situation has a path</h1>
                <p class="lede">Fill in the query and a broker structures real options around your budget, your
                    trade, and your credit. No credit check runs from this form.</p>
                <ul style="list-style:none;padding:0;display:grid;gap:12px;margin:6px 0 0">
                    <li style="display:flex;gap:10px"><x-icon name="check" :size="18" /> Prime, subprime &amp; Buy Here Pay Here lenders</li>
                    <li style="display:flex;gap:10px"><x-icon name="check" :size="18" /> Trade-in valued into the deal</li>
                    <li style="display:flex;gap:10px"><x-icon name="check" :size="18" /> Credit-restoration plan if approval needs work</li>
                    <li style="display:flex;gap:10px"><x-icon name="check" :size="18" /> {{ config('broker.business.hours') }} across {{ config('broker.business.service_area') }}</li>
                </ul>
            </div>
            <div>
                @include('partials.query-form')
            </div>
        </div>
    </div>
</section>
@endsection
