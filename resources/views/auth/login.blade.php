@extends('layouts.auth')
@section('title', 'Sign in')

@section('content')
<span class="eyebrow">Portal login</span>
<h2 class="h-md" style="margin:10px 0 6px">Sign in</h2>
<p class="muted" style="font-size:.92rem;margin-bottom:22px">Dealer &amp; admin accounts.</p>

@if(session('status'))
    <div class="alert alert--ok" style="margin-bottom:16px">{{ session('status') }}</div>
@endif
@if($errors->any())
    <div class="alert" style="border-color:var(--bad);margin-bottom:16px">{{ $errors->first() }}</div>
@endif

<form method="POST" action="{{ route('login') }}" class="flow">
    @csrf
    <div class="field"><label for="email">Email</label><input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"></div>
    <div class="field"><label for="password">Password</label><input id="password" type="password" name="password" required autocomplete="current-password"></div>
    <label class="check-pill" style="align-self:flex-start"><input type="checkbox" name="remember"><span>Remember me</span></label>
    <button type="submit" class="btn btn--block">Sign in</button>
    <div style="display:flex;justify-content:space-between;font-size:.86rem">
        @if(Route::has('password.request'))
            <a href="{{ route('password.request') }}" style="color:var(--text-dim)">Forgot password?</a>
        @endif
        <a href="{{ route('register') }}" style="color:var(--rust-2)">Create a dealer account</a>
    </div>
</form>
@endsection
