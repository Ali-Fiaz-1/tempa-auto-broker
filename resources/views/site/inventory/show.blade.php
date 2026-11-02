@extends('layouts.site')
@section('title', $vehicle->title())

@section('content')
@php
    $biz = config('broker.business');
    $imgs = $vehicle->images->count() ? $vehicle->images : collect();
    $specs = array_filter([
        'Year' => $vehicle->year, 'Make' => $vehicle->make, 'Model' => $vehicle->model, 'Trim' => $vehicle->trim,
        'Body Style' => $vehicle->body_type, 'Mileage' => $vehicle->mileage ? number_format($vehicle->mileage).' mi' : null,
        'Transmission' => $vehicle->transmission, 'Drive Type' => $vehicle->drivetrain, 'Fuel Type' => $vehicle->fuel_type,
        'Engine' => $vehicle->engine, 'Exterior' => $vehicle->exterior_color, 'Interior' => $vehicle->interior_color,
        'Doors' => $vehicle->doors, 'Seats' => $vehicle->seats, 'Condition' => ucfirst($vehicle->condition),
        'Location' => $biz['service_area'],
    ]);
@endphp

<section class="section" style="padding-top:clamp(130px,16vw,180px)">
    <div class="shell">
        <p class="breadcrumb"><a href="{{ route('inventory.index') }}">Inventory</a> / {{ $vehicle->make }} / <span class="muted">{{ $vehicle->model }}</span></p>

        <div class="grid" style="grid-template-columns:1.25fr .9fr;gap:clamp(28px,4vw,56px);margin-top:24px;align-items:start">
            {{-- Gallery + specs --}}
            <div class="flow">
                <div style="border-radius:var(--r-lg);overflow:hidden">
                    <img src="{{ $vehicle->primaryImageUrl() }}" alt="{{ $vehicle->title() }}" id="vd-shot" style="width:100%;aspect-ratio:16/10;object-fit:cover">
                </div>
                @if($imgs->count() > 1)
                    <div class="grid" style="grid-template-columns:repeat(auto-fill,minmax(90px,1fr));gap:10px">
                        @foreach($imgs as $img)
                            <button type="button" onclick="document.getElementById('vd-shot').src='{{ $img->url() }}'"
                                    style="border:1px solid var(--line);border-radius:var(--r-sm);overflow:hidden;padding:0;background:none;cursor:pointer;aspect-ratio:1">
                                <img src="{{ $img->url() }}" alt="" loading="lazy" style="width:100%;height:100%;object-fit:cover">
                            </button>
                        @endforeach
                    </div>
                @endif

                <div style="margin-top:16px">
                    <span class="vcard__k">{{ $vehicle->year }} &middot; {{ $vehicle->make }}</span>
                    <h1 class="h-1" data-split style="margin-top:6px">{{ $vehicle->model }} {{ $vehicle->trim }}</h1>
                </div>

                @if($vehicle->description)
                    <div class="flow" style="margin-top:14px">
                        <h2 class="h-3">Overview</h2>
                        <p class="muted">{{ $vehicle->description }}</p>
                    </div>
                @endif

                <div style="margin-top:18px">
                    <h2 class="h-3" style="margin-bottom:12px">Vehicle Details</h2>
                    <table style="width:100%;border-collapse:collapse;font-size:.94rem">
                        @foreach($specs as $label => $value)
                            <tr style="border-bottom:1px solid var(--line-soft)">
                                <td style="padding:12px 0;color:var(--text-mute);font-size:.78rem;letter-spacing:.04em;text-transform:uppercase">{{ $label }}</td>
                                <td style="padding:12px 0;text-align:right">{{ $value }}</td>
                            </tr>
                        @endforeach
                    </table>
                </div>

                @if(!empty($vehicle->features))
                    <div style="margin-top:18px">
                        <h2 class="h-3" style="margin-bottom:12px">Features</h2>
                        <div class="check-row">
                            @foreach($vehicle->features as $feature)
                                <span class="pill"><x-icon name="check" :size="12" /> {{ $feature }}</span>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            {{-- Inquiry aside --}}
            <aside style="position:sticky;top:100px" class="flow" id="inquire">
                <div class="inqbox">
                    <h2 class="h-2" style="text-transform:uppercase">Inquire About This Vehicle</h2>
                    <p class="muted" style="font-size:.92rem;margin:12px 0 20px">
                        Tell us a little about what you're looking for and our team will help you with the next steps.
                        Availability and options are confirmed directly by the platform.
                    </p>

                    @if($errors->any())
                        <div class="alert" style="border-color:var(--bad);margin-bottom:16px">Please check the highlighted fields and try again.</div>
                    @endif

                    <form method="POST" action="{{ route('query.store') }}" class="dash-form" style="gap:16px">
                        @csrf
                        <input type="hidden" name="vehicle_id" value="{{ $vehicle->id }}">
                        <input type="hidden" name="make" value="{{ $vehicle->make }}">
                        <input type="hidden" name="model" value="{{ $vehicle->model }}">
                        <input type="hidden" name="body_type" value="{{ $vehicle->body_type }}">
                        <input type="hidden" name="service_type" value="vehicle_purchase">
                        <div class="hp" aria-hidden="true"><label>Company website<input type="text" name="company_website" tabindex="-1" autocomplete="off"></label></div>

                        <div class="field"><label>Full Name</label><input type="text" name="full_name" value="{{ old('full_name') }}" required></div>
                        <div class="field"><label>Email</label><input type="email" name="email" value="{{ old('email') }}" required></div>
                        <div class="field"><label>Phone</label><input type="tel" name="phone" value="{{ old('phone') }}" required></div>
                        <div class="field"><label>Preferred Contact Method</label>
                            <select name="preferred_contact">
                                <option value="phone">Phone call</option>
                                <option value="text">Text message</option>
                                <option value="email">Email</option>
                            </select>
                        </div>
                        <div class="field"><label>Vehicle</label><input type="text" value="{{ $vehicle->title() }}" readonly></div>
                        <div class="field"><label>Message</label><textarea name="message" rows="4" placeholder="Anything specific you'd like to know?">{{ old('message') }}</textarea></div>

                        <label class="check-pill" style="align-self:flex-start">
                            <input type="checkbox" name="financing" value="1" @checked(old('financing'))>
                            <span>I'm interested in financing</span>
                        </label>

                        <button type="submit" class="btn btn--block magnetic">Submit Inquiry</button>
                        <a href="{{ $biz['phone_href'] }}" class="btn btn--ghost btn--block btn--sm">Request More Information</a>
                    </form>
                </div>
            </aside>
        </div>

        @if($similar->isNotEmpty())
            <div style="margin-top:clamp(60px,8vw,100px)">
                <div class="split-head">
                    <div><span class="eyebrow eyebrow--plain">You may also like</span><h2 class="h-2">Similar vehicles</h2></div>
                    <a href="{{ route('inventory.index') }}" class="arrow-link">All inventory <x-icon name="arrow" :size="14" /></a>
                </div>
                <div class="vgrid">
                    @foreach($similar as $v)
                        <x-vehicle-card :vehicle="$v" />
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</section>

@push('head')
<style>@media(max-width:900px){.section .grid[style*="1.25fr"]{grid-template-columns:1fr !important}aside[style*="sticky"]{position:static !important}}</style>
@endpush
@endsection
