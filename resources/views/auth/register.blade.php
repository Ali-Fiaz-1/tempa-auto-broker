@extends('layouts.auth')
@section('title', 'Create a dealer account')

@section('content')
<span class="eyebrow">Dealer sign up</span>
<h2 class="h-md" style="margin:10px 0 6px">Create your dealer account</h2>
<p class="muted" style="font-size:.92rem;margin-bottom:22px">Accounts are reviewed before listings go live. It's quick.</p>

@if($errors->any())
    <div class="alert" style="border-color:var(--bad);margin-bottom:16px">{{ $errors->first() }}</div>
@endif

<form method="POST" action="{{ route('register') }}" class="flow">
    @csrf
    <div class="field-grid">
        <div class="field"><label for="name">Your name *</label><input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus></div>
        <div class="field"><label for="phone">Phone *</label><input id="phone" type="tel" name="phone" value="{{ old('phone') }}" required></div>
        <div class="field col-span-2"><label for="business_name">Business name *</label><input id="business_name" type="text" name="business_name" value="{{ old('business_name') }}" required></div>
        <div class="field"><label for="city">City</label><input id="city" type="text" name="city" value="{{ old('city') }}"></div>
        <div class="field"><label for="license_no">Dealer licence #</label><input id="license_no" type="text" name="license_no" value="{{ old('license_no') }}"></div>
        <div class="field col-span-2"><label for="email">Email *</label><input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username"></div>
        <div class="field"><label for="password">Password *</label><input id="password" type="password" name="password" required autocomplete="new-password"></div>
        <div class="field"><label for="password_confirmation">Confirm *</label><input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"></div>
    </div>
    <button type="submit" class="btn btn--block">Create account</button>
    <p class="muted" style="font-size:.88rem;text-align:center">Already registered? <a href="{{ route('login') }}" style="color:var(--rust-2)">Sign in</a></p>
</form>
@endsection
