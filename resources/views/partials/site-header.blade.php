@php $biz = config('broker.business'); @endphp
<header class="site-header">
    <div class="shell site-header__inner">
        <a href="{{ route('home') }}" class="brand" aria-label="{{ $biz['name'] }} home">
            <span class="brand__mark" aria-hidden="true"><x-icon name="car" :size="22" /></span>
            <span class="brand__name">Tempa <b>Autos</b></span>
        </a>

        <nav class="main-nav" id="primary-nav" aria-label="Primary">
            <a href="{{ route('home') }}" @if(request()->routeIs('home')) aria-current="page" @endif>Home</a>
            <a href="{{ route('inventory.index') }}" @if(request()->routeIs('inventory.*')) aria-current="page" @endif>Inventory</a>
            <a href="{{ route('financing') }}" @if(request()->routeIs('financing')) aria-current="page" @endif>Financing</a>
            <a href="{{ route('how-it-works') }}" @if(request()->routeIs('how-it-works')) aria-current="page" @endif>How It Works</a>
            <a href="{{ route('about') }}" @if(request()->routeIs('about')) aria-current="page" @endif>About Us</a>
            <a href="{{ route('contact') }}" @if(request()->routeIs('contact')) aria-current="page" @endif>Contact</a>
            <a href="{{ route('login') }}">Dealer Login</a>
        </nav>

        <div class="header-cta">
            <a href="{{ request()->routeIs('home') ? '#inquiry' : route('home').'#inquiry' }}" class="btn">Start an Inquiry</a>
            <a href="{{ route('inventory.index') }}" class="hdr-square" aria-label="Browse inventory"><x-icon name="arrow" :size="18" style="transform:rotate(-45deg)" /></a>
            <button class="nav-toggle" type="button" aria-label="Menu" aria-expanded="false" aria-controls="primary-nav"><span></span></button>
        </div>
    </div>
</header>
