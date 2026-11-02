<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield("title", "Dashboard") | {{ config('broker.business.short_name') }}</title>
    @vite(['resources/css/site.css'])
    @stack('head')
</head>
<body class="tab-dash">
<div class="dash">
    @php $area = $area ?? (auth()->user()->isAdmin() ? 'admin' : 'dealer'); @endphp
    <aside class="dash-side">
        <a href="{{ route('home') }}" class="brand">
            <span class="brand__mark" style="width:32px;height:32px;border-radius:9px"><x-icon name="car" :size="16" /></span>
            <span>{{ $area === 'admin' ? 'Admin' : 'Dealer' }}</span>
        </a>

        @if($area === 'admin')
            <a href="{{ route('admin.dashboard') }}" @class(['is-active' => request()->routeIs('admin.dashboard')])><x-icon name="gauge" :size="17" /> Overview</a>
            <div class="dash-side__group">Inventory</div>
            <a href="{{ route('admin.vehicles.index') }}" @class(['is-active' => request()->routeIs('admin.vehicles.*')])><x-icon name="car" :size="17" /> Vehicles</a>
            <a href="{{ route('admin.categories.index') }}" @class(['is-active' => request()->routeIs('admin.categories.*')])><x-icon name="menu" :size="17" /> Categories</a>
            <a href="{{ route('admin.makes.index') }}" @class(['is-active' => request()->routeIs('admin.makes.*')])><x-icon name="spark" :size="17" /> Makes &amp; models</a>
            <div class="dash-side__group">People</div>
            <a href="{{ route('admin.dealers.index') }}" @class(['is-active' => request()->routeIs('admin.dealers.*')])><x-icon name="shield" :size="17" /> Dealers</a>
            <a href="{{ route('admin.inquiries.index') }}" @class(['is-active' => request()->routeIs('admin.inquiries.*')])><x-icon name="chat" :size="17" /> Queries</a>
            <a href="{{ route('admin.contact.index') }}" @class(['is-active' => request()->routeIs('admin.contact.*')])><x-icon name="mail" :size="17" /> Messages</a>
            <div class="dash-side__group">Site</div>
            <a href="{{ route('admin.testimonials.index') }}" @class(['is-active' => request()->routeIs('admin.testimonials.*')])><x-icon name="star" :size="17" /> Testimonials</a>
            <a href="{{ route('admin.settings.edit') }}" @class(['is-active' => request()->routeIs('admin.settings.*')])><x-icon name="spark" :size="17" /> Settings</a>
        @else
            <a href="{{ route('dealer.dashboard') }}" @class(['is-active' => request()->routeIs('dealer.dashboard')])><x-icon name="gauge" :size="17" /> Overview</a>
            <a href="{{ route('dealer.vehicles.index') }}" @class(['is-active' => request()->routeIs('dealer.vehicles.*')])><x-icon name="car" :size="17" /> My vehicles</a>
            <a href="{{ route('dealer.inquiries.index') }}" @class(['is-active' => request()->routeIs('dealer.inquiries.*')])><x-icon name="chat" :size="17" /> Queries</a>
            <a href="{{ route('dealer.profile.edit') }}" @class(['is-active' => request()->routeIs('dealer.profile.*')])><x-icon name="shield" :size="17" /> Business profile</a>
        @endif

        <div class="dash-side__foot">
            <a href="{{ route('home') }}"><x-icon name="arrow" :size="17" style="transform:rotate(180deg)" /> Back to site</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" style="all:unset;display:flex;align-items:center;gap:10px;padding:.65em .85em;border-radius:10px;color:var(--text-dim);font-size:.92rem;cursor:pointer;width:100%">
                    <x-icon name="x" :size="17" /> Sign out
                </button>
            </form>
        </div>
    </aside>

    <main class="dash-main">
        <div class="dash-topbar">
            <div style="display:flex;align-items:center;gap:12px">
                <button class="btn btn--ghost btn--sm dash-side__toggle" onclick="document.body.classList.toggle('dash-open')" aria-label="Menu"><x-icon name="menu" :size="16" /></button>
                <h1>@yield('title', 'Dashboard')</h1>
            </div>
            @hasSection('topbar_actions')
                <div class="dash-actions">@yield('topbar_actions')</div>
            @endif
        </div>

        @if(session('status'))
            <div class="dash-flash">{{ session('status') }}</div>
        @endif
        @if($errors->any())
            <div class="dash-flash" style="background:color-mix(in srgb, var(--bad) 12%, var(--ink-2));border-color:color-mix(in srgb, var(--bad) 45%, transparent)">
                {{ $errors->first() }}
            </div>
        @endif

        @yield('content')
    </main>
</div>
@stack('scripts')
</body>
</html>
