<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Account pending | {{ config('broker.business.short_name') }}</title>
    @vite(['resources/css/site.css'])
</head>
<body class="tab-dash">
<div style="min-height:100vh;display:grid;place-items:center;padding:24px">
    <div class="query-card" style="max-width:520px;text-align:center">
        <span class="brand__mark" style="width:56px;height:56px;border-radius:16px;margin:0 auto 16px"><x-icon name="clock" :size="26" /></span>
        <h1 class="h-md">Your dealer account is under review</h1>
        <p class="muted" style="margin:14px 0 20px">
            Thanks for registering, {{ auth()->user()->name }}. An administrator will approve
            <b>{{ auth()->user()->dealer->business_name }}</b> shortly. You'll be able to add vehicles as soon as it's active.
        </p>
        <div class="dash-actions" style="justify-content:center">
            <a href="{{ route('dealer.profile.edit') }}" class="btn btn--sm">Complete your profile</a>
            <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn btn--ghost btn--sm">Sign out</button></form>
        </div>
    </div>
</div>
</body>
</html>
