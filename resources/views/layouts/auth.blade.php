<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield("title", "Dealer portal") | {{ config('broker.business.short_name') }}</title>
    @vite(['resources/css/site.css'])
</head>
<body class="tab-site">
<div style="min-height:100vh;display:grid;grid-template-columns:1fr 1fr">
    <div style="background:var(--ink-2);border-right:1px solid var(--line);padding:clamp(28px,5vw,64px);display:flex;flex-direction:column;justify-content:space-between">
        <a href="{{ route('home') }}" class="brand">
            <span class="brand__mark" aria-hidden="true"><x-icon name="car" :size="20" /></span>
            <span>Tampa Auto Broker<small>Dealer portal</small></span>
        </a>
        <div class="flow">
            <span class="eyebrow">Dealers</span>
            <h1 class="h-md">List vehicles. Get matched buyers. Keep your identity private.</h1>
            <p class="muted">Your listings show on the marketplace with no dealer branding. When a buyer submits a query
                on one of your vehicles, it comes straight to you. And only you.</p>
            <ul style="list-style:none;padding:0;display:grid;gap:10px;margin:0">
                <li style="display:flex;gap:10px"><x-icon name="check" :size="18" /> Add unlimited vehicles &amp; photos</li>
                <li style="display:flex;gap:10px"><x-icon name="check" :size="18" /> Private query inbox per listing</li>
                <li style="display:flex;gap:10px"><x-icon name="check" :size="18" /> Auto-completed buyer requirements</li>
            </ul>
        </div>
        <p class="muted mono" style="font-size:.78rem">© {{ date('Y') }} {{ config('broker.business.name') }}</p>
    </div>

    <div style="padding:clamp(28px,5vw,64px);display:flex;align-items:center;justify-content:center">
        <div style="width:100%;max-width:440px">
            @yield('content')
        </div>
    </div>
</div>
@push('head') @endpush
</body>
</html>
