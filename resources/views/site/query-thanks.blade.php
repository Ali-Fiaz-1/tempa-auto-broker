@extends('layouts.site')
@section('title', 'Query received, '.$inquiry->reference)

@section('content')
<section class="section" style="padding-top:clamp(120px,16vw,180px)">
    <div class="shell" style="max-width:820px">
        <span class="eyebrow">Query received</span>
        <h1 class="h-lg" data-split style="margin:12px 0 8px">Thanks, {{ \Illuminate\Support\Str::of($inquiry->full_name)->explode(' ')->first() }}</h1>
        <p class="lede">Your reference is <b class="mono" style="color:var(--rust-2)">{{ $inquiry->reference }}</b>. Here's what happens next. And what our assistant already found.</p>

        {{-- Bot response --}}
        <div class="query-card flow" style="margin-top:28px">
            <div style="display:flex;align-items:center;gap:10px">
                <span class="brand__mark" style="width:34px;height:34px;border-radius:9px"><x-icon name="spark" :size="16" /></span>
                <b style="font-family:var(--font-display)">Broker Assistant</b>
            </div>
            @foreach($inquiry->messages->where('sender', 'bot') as $msg)
                <p style="white-space:pre-wrap;margin:0">{{ $msg->body }}</p>
            @endforeach
        </div>

        {{-- Matches --}}
        @if($matches->isNotEmpty())
            <h2 class="h-md" style="margin:44px 0 20px">Possible matches in stock</h2>
            <div class="grid grid--3">
                @foreach($matches as $vehicle)
                    <x-vehicle-card :vehicle="$vehicle" />
                @endforeach
            </div>
        @endif

        {{-- Recap --}}
        <div class="query-card" style="margin-top:36px">
            <h2 class="h-sm" style="margin-bottom:12px">Your request</h2>
            <div class="vehicle-card__spec" style="font-size:.85rem;gap:8px 16px">
                @if($inquiry->make)<span class="pill">{{ $inquiry->make }} {{ $inquiry->model }}</span>@endif
                @if($inquiry->body_type)<span class="pill">{{ $inquiry->body_type }}</span>@endif
                @if($inquiry->year_min || $inquiry->year_max)<span class="pill">{{ $inquiry->year_min }}-{{ $inquiry->year_max }}</span>@endif
                @if($inquiry->budget_max)<span class="pill">Up to ${{ number_format($inquiry->budget_max) }}</span>@endif
                @if($inquiry->financing)<span class="pill">Financing</span>@endif
                @if($inquiry->buy_here_pay_here)<span class="pill">BHPH</span>@endif
                @if($inquiry->lease)<span class="pill">Lease</span>@endif
                @if($inquiry->credit_restoration)<span class="pill">Credit restoration</span>@endif
                @if($inquiry->trade_in)<span class="pill">Trade-in</span>@endif
            </div>
        </div>

        <div style="display:flex;gap:12px;flex-wrap:wrap;margin-top:32px">
            <a href="{{ route('inventory.index') }}" class="btn magnetic">Browse inventory</a>
            <a href="{{ route('home') }}" class="btn btn--ghost magnetic">Back to home</a>
        </div>
    </div>
</section>
@endsection
