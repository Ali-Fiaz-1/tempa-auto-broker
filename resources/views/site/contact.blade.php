@extends('layouts.site')
@section('title', 'Contact')

@section('content')
@php $biz = config('broker.business'); @endphp
<section class="section" style="padding-top:clamp(120px,16vw,190px)">
    <div class="shell">
        <div class="grid grid--2" style="gap:44px;align-items:start">
            <div class="flow">
                <span class="eyebrow">Contact</span>
                <h1 class="h-lg" data-split>Talk to a broker</h1>
                <p class="lede">For a specific vehicle, the <a href="{{ route('home') }}#query" style="color:var(--rust-2)">query form</a> is fastest. For anything else, reach us here, {{ $biz['hours'] }}.</p>

                <div class="grid grid--2" style="gap:14px;margin-top:8px">
                    <div class="step"><h3><x-icon name="phone" :size="18" /> Phone</h3><p><a href="{{ $biz['phone_href'] }}">{{ $biz['phone'] }}</a></p></div>
                    <div class="step"><h3><x-icon name="mail" :size="18" /> Email</h3><p><a href="mailto:{{ $biz['email'] }}">{{ $biz['email'] }}</a><br><a href="mailto:{{ $biz['email_alt'] }}">{{ $biz['email_alt'] }}</a></p></div>
                    <div class="step"><h3><x-icon name="pin" :size="18" /> Service area</h3><p>{{ $biz['address'] }}<br>Covering {{ $biz['service_area'] }}</p></div>
                    <div class="step"><h3><x-icon name="clock" :size="18" /> Hours</h3><p>{{ $biz['hours'] }}</p></div>
                </div>
            </div>

            <form method="POST" action="{{ route('contact.store') }}" class="query-card flow">
                @csrf
                @if(session('status'))
                    <div class="alert alert--ok">{{ session('status') }}</div>
                @endif
                @if($errors->any())
                    <div class="alert" style="border-color:var(--bad)">Please check the form and try again.</div>
                @endif
                <div class="hp" aria-hidden="true"><label>Company website<input type="text" name="company_website" tabindex="-1"></label></div>
                <div class="field"><label for="c-name">Name *</label><input id="c-name" type="text" name="name" required value="{{ old('name') }}"></div>
                <div class="field-grid">
                    <div class="field"><label for="c-email">Email *</label><input id="c-email" type="email" name="email" required value="{{ old('email') }}"></div>
                    <div class="field"><label for="c-phone">Phone</label><input id="c-phone" type="tel" name="phone" value="{{ old('phone') }}"></div>
                </div>
                <div class="field"><label for="c-subject">Subject</label><input id="c-subject" type="text" name="subject" value="{{ old('subject') }}"></div>
                <div class="field"><label for="c-msg">Message *</label><textarea id="c-msg" name="message" required>{{ old('message') }}</textarea></div>
                <button type="submit" class="btn btn--block magnetic">Send message</button>
            </form>
        </div>
    </div>
</section>
@endsection
