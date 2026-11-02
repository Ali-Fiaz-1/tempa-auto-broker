@extends('layouts.site')

@section('meta_description', 'A curated automotive platform. Discover premium vehicles and start an inquiry. One trusted inventory, sourced from a vetted network, across Florida.')

@section('content')
@php
    $biz = config('broker.business');
    $feat = $featured->take(8);
    $tiles = [
        ['SUV', 'cars/Porsche/Porsche Cayenne.jpg'],
        ['Sedan', 'cars/Mercedes/Mercedes-Benz S-Class.jpg'],
        ['Coupe', 'cars/BMW/BMW M4 Coupe.jpg'],
        ['Truck', 'cars/Ford/Ford F-150.jpg'],
        ['Luxury', 'cars/G-Wagon/2025 Mercedes G-Wagon.jpg'],
        ['Electric', 'cars/Porsche/Porsche Taycan.jpg'],
    ];
    $faqs = [
        ['Do you show vehicle prices online?', 'No. Every vehicle moves through an inquiry. Once you submit interest we confirm availability and walk you through pricing, financing and purchase options directly.'],
        ['Which dealer am I buying from?', 'The platform. Vehicles are sourced from a vetted network but presented as one unified inventory. Your inquiry routes privately to the team handling that vehicle.'],
        ['How does financing work?', 'We work with prime, near-prime and in-house lenders. Tell us your situation in the inquiry and we structure the numbers around a payment that fits.'],
        ['What areas do you serve?', 'The Tampa Bay area and the wider state of Florida. Delivery and paperwork are handled end to end.'],
        ['How fast will someone contact me?', 'A specialist follows up on every inquiry, usually the same day. Support is available '.$biz['hours'].'.'],
    ];
@endphp

{{-- HERO ────────────────────────────────────────────────────────── --}}
<section class="hero">
    <div class="hero__bg"><img src="{{ public_asset('images/hero-image.jpg') }}" alt="" data-parallax></div>
    <div class="shell hero__inner">
        <span class="hero__badge">
            <span class="dots"><span>+</span><span>+</span><span>+</span></span>
            {{ max($stats['vehicles'], 40) }}+ buyers trust the platform
        </span>
        <h1 class="h-hero" data-split>Find your next<br>vehicle today</h1>
        <p class="hero__sub">
            One curated inventory, sourced from a trusted network. Browse, shortlist,
            and start an inquiry. We handle sourcing, financing and the paperwork across {{ $biz['service_area'] }}.
        </p>
        <div class="hero__cta">
            <a href="{{ route('inventory.index') }}" class="btn btn--lg magnetic">Explore Vehicles</a>
            <a href="#inquiry" class="btn btn--ghost btn--lg magnetic">Start an Inquiry</a>
        </div>
        <div class="statbar">
            <div><b><span data-count="{{ max($stats['vehicles'], 40) }}">{{ max($stats['vehicles'], 40) }}</span>+</b><span>Vehicles listed</span></div>
            <div><b><span data-count="{{ max($stats['makes'], 15) }}">{{ max($stats['makes'], 15) }}</span>+</b><span>Marques sourced</span></div>
            <div><b><span data-count="{{ $biz['years'] }}">{{ $biz['years'] }}</span></b><span>Years in business</span></div>
            <div><b>{{ $biz['hours'] }}</b><span>Support</span></div>
        </div>
    </div>
</section>

{{-- TRUST STRIP ────────────────────────────────────────────────── --}}
<section class="section section--tight section--panel">
    <div class="shell trust">
        <div>
            <span class="eyebrow eyebrow--plain">Trusted network</span>
            <h2 class="h-1" data-split>More than {{ max($stats['vehicles'], 40) }} vehicles, one unified inventory</h2>
        </div>
        <div class="trust__rating">
            <span class="num">4.9</span>
            <div>
                <div class="stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
                <span class="mute-2" style="font-size:.82rem">Average buyer rating</span>
            </div>
        </div>
        <div class="trust__card">
            <p>"They found the exact spec I wanted and handled the financing. One point of contact the whole way."</p>
            <b>Rahul M.</b> <span class="mute-2" style="font-size:.82rem">, Tampa</span>
        </div>
    </div>
</section>

{{-- ABOUT STATEMENT ────────────────────────────────────────────── --}}
<section class="section section--deep">
    <div class="shell">
        <div class="split-head">
            <div>
                <span class="eyebrow eyebrow--plain">Who we are</span>
                <p class="about__statement" data-split>Delivering a better way to buy through curated inventory, flexible financing, and <span class="accent">a simple inquiry process.</span></p>
            </div>
            <a href="{{ route('about') }}" class="btn btn--ghost magnetic">About Us</a>
        </div>
        <div class="about__img reveal"><img src="{{ public_asset('cars/Maserati/Maserati GranTurismo.jpg') }}" alt=""></div>
        <div class="iconbox-row">
            <div class="iconbox reveal">
                <span class="iconbox__ic"><x-icon name="search" :size="22" /></span>
                <div><h3>Curated, not crowded</h3><p>Every vehicle is vetted before it reaches the platform. No filler listings.</p></div>
            </div>
            <div class="iconbox reveal">
                <span class="iconbox__ic"><x-icon name="shield" :size="22" /></span>
                <div><h3>One trusted inventory</h3><p>Sourced from a vetted network, presented as a single collection. You deal with us.</p></div>
            </div>
            <div class="iconbox reveal">
                <span class="iconbox__ic"><x-icon name="handshake" :size="22" /></span>
                <div><h3>Handled end to end</h3><p>Sourcing, financing, inspection and delivery, with one point of contact.</p></div>
            </div>
        </div>
    </div>
</section>

{{-- SERVICES GRID ──────────────────────────────────────────────── --}}
<section class="section section--panel-2">
    <div class="shell">
        <div class="sec-head">
            <span class="eyebrow">What we do</span>
            <h2 class="h-1" data-split>Services built around the buyer</h2>
        </div>
        <div class="cards">
            @foreach(config('broker.services') as $slug => $service)
                <a href="{{ route('services.show', $slug) }}" class="card reveal">
                    <span class="card__ic"><x-icon :name="$service['icon']" :size="24" /></span>
                    <h3>{{ $service['title'] }}</h3>
                    <p>{{ $service['blurb'] }}</p>
                    <span class="card__more">Learn more <x-icon name="arrow" :size="13" /></span>
                </a>
            @endforeach
        </div>
    </div>
</section>

{{-- SHOWCASE + LOGOS ───────────────────────────────────────────── --}}
<section class="section section--deep">
    <div class="shell">
        <div class="sec-head">
            <span class="eyebrow">The network</span>
            <h2 class="h-1" data-split>A trusted network behind one inventory</h2>
        </div>
        <div class="showcase">
            <div class="showcase__watermark" aria-hidden="true">Inventory</div>
            <div class="showcase__img reveal"><img src="{{ public_asset('cars/Land Rover/Range Rover Sport.jpg') }}" alt=""></div>
            <div class="logos">
                @foreach(['Mercedes-Benz', 'Porsche', 'BMW', 'Audi', 'Land Rover', 'Maserati', 'Lexus'] as $make)
                    <a href="{{ route('inventory.index', ['make' => $make]) }}">{{ $make }}</a>
                @endforeach
            </div>
        </div>
    </div>
</section>

{{-- FEATURED VEHICLES ─────────────────────────────────────────── --}}
@if($feat->isNotEmpty())
<section class="section">
    <div class="shell">
        <div class="split-head">
            <div>
                <span class="eyebrow eyebrow--plain">Selected inventory</span>
                <h2 class="h-1" data-split>Featured vehicles from the collection</h2>
            </div>
            <a href="{{ route('inventory.index') }}" class="btn btn--ghost magnetic">All inventory</a>
        </div>
        <div class="vgrid">
            @foreach($feat as $vehicle)
                <x-vehicle-card :vehicle="$vehicle" />
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- HOW IT WORKS ──────────────────────────────────────────────── --}}
<section class="section section--deep">
    <div class="shell">
        <div class="sec-head">
            <span class="eyebrow">The process</span>
            <h2 class="h-1" data-split>How the platform works</h2>
        </div>
        <div class="core">
            <div class="core__col">
                <div class="core-point reveal"><h3><span class="n">01</span> Explore Vehicles</h3><p>Move through one curated collection, every marque and body style.</p></div>
                <div class="core-point reveal"><h3><span class="n">02</span> Choose Your Vehicle</h3><p>Shortlist what fits. Compare specification, mileage and condition.</p></div>
            </div>
            <div class="core__img reveal"><img src="{{ public_asset('cars/BMW/BMW M4 Coupe.jpg') }}" alt=""></div>
            <div class="core__col core__col--r">
                <div class="core-point reveal"><h3><span class="n">03</span> Inquire About The Vehicle</h3><p>Submit an inquiry. It routes privately to our specialist team.</p></div>
                <div class="core-point reveal"><h3><span class="n">04</span> Discuss &amp; Drive Away</h3><p>We confirm availability, structure financing, and handle delivery.</p></div>
            </div>
        </div>
    </div>
</section>

{{-- BENEFITS ──────────────────────────────────────────────────── --}}
<section class="section">
    <div class="shell benefits">
        <div class="benefits__img reveal"><img src="{{ public_asset('cars/Porsche/Porsche 911.jpg') }}" alt=""></div>
        <div>
            <span class="eyebrow eyebrow--plain">Why the platform</span>
            <h2 class="h-1" data-split>Benefits built around the buyer</h2>
            <ul class="klist">
                <li class="reveal"><span class="ic"><x-icon name="check" :size="18" /></span><div><h4>No price games</h4><p>Every vehicle moves through an inquiry, so the conversation stays about what fits you.</p></div></li>
                <li class="reveal"><span class="ic"><x-icon name="check" :size="18" /></span><div><h4>Flexible financing</h4><p>Prime, near-prime and in-house options, structured around your situation.</p></div></li>
                <li class="reveal"><span class="ic"><x-icon name="check" :size="18" /></span><div><h4>One point of contact</h4><p>You deal with the platform, not five separate forecourts.</p></div></li>
            </ul>
        </div>
    </div>
</section>

{{-- BODY STYLE TILES ──────────────────────────────────────────── --}}
<section class="section section--panel-2">
    <div class="shell">
        <div class="sec-head">
            <span class="eyebrow">Browse</span>
            <h2 class="h-1" data-split>Explore by body style</h2>
        </div>
        <div class="tiles">
            @foreach($tiles as [$name, $img])
                <a href="{{ route('inventory.index', ['body_type' => $name]) }}" class="tile reveal">
                    <img src="{{ public_asset($img) }}" alt="{{ $name }}" loading="lazy">
                    <span class="tile__label"><b>{{ $name }}</b><span>Explore {{ $name }}</span></span>
                </a>
            @endforeach
        </div>
    </div>
</section>

{{-- INQUIRY FORM ──────────────────────────────────────────────── --}}
<section class="section section--panel" id="inquiry">
    <div class="shell">
        <div class="sec-head">
            <span class="eyebrow">Start your inquiry</span>
            <h2 class="h-1" data-split>Tell us the vehicle you want</h2>
        </div>
        @include('partials.query-form')
    </div>
</section>

{{-- FAQ ───────────────────────────────────────────────────────── --}}
<section class="section">
    <div class="shell faq">
        <div>
            <span class="eyebrow eyebrow--plain">FAQ</span>
            <h2 class="h-1" data-split>Answers to common questions</h2>
            <a href="{{ route('contact') }}" class="btn btn--ghost magnetic" style="margin-top:20px">Ask a question</a>
        </div>
        <div class="acc" data-acc>
            @foreach($faqs as $i => [$q, $a])
                <div class="acc__item {{ $i === 0 ? 'open' : '' }}">
                    <button type="button" class="acc__q">{{ $q }}</button>
                    <div class="acc__a"><p>{{ $a }}</p></div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- TESTIMONIALS ─────────────────────────────────────────────── --}}
@if($testimonials->isNotEmpty())
<section class="section section--deep" style="overflow:hidden">
    <div class="shell">
        <div class="sec-head">
            <span class="eyebrow">Customer experience</span>
            <h2 class="h-1" data-split>What our customers say</h2>
        </div>
    </div>
    <div class="tst-track" data-marquee data-marquee-speed="0.35">
        @foreach($testimonials as $t)
            <figure class="tst-card">
                <div class="stars">{{ str_repeat('★', $t->rating) }}</div>
                <blockquote>"{{ $t->quote }}"</blockquote>
                <figcaption class="who">
                    <span class="av">{{ initials($t->name) }}</span>
                    <span><b>{{ $t->name }}</b><span>{{ $t->role }}{{ $t->location ? ', '.$t->location : '' }}</span></span>
                </figcaption>
            </figure>
        @endforeach
    </div>
</section>
@endif

{{-- CTA BAND ─────────────────────────────────────────────────── --}}
<section class="section section--tight">
    <div class="shell">
        <div class="cta-band reveal">
            <h2 class="h-1">Ready to find your next vehicle?</h2>
            <div class="row">
                <a href="{{ route('inventory.index') }}" class="btn btn--light btn--lg magnetic">Explore Inventory</a>
                <a href="#inquiry" class="btn btn--ghost btn--lg magnetic">Inquire Now</a>
            </div>
        </div>
    </div>
</section>
@endsection
