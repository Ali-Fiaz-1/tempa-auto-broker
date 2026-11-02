@extends('layouts.site')
@section('title', 'Inventory')
@section('meta_description', 'Browse the full platform inventory. Filter by make, model, year, body style and more. Start an inquiry on any vehicle.')

@section('content')
<section class="section" style="padding-top:clamp(140px,18vw,220px)">
    <div class="shell shell--wide">
        <p class="eyebrow reveal">The inventory</p>
        <h1 class="h1 reveal" data-split style="margin:14px 0 10px">Discover vehicles</h1>
        <p class="lede reveal">{{ $vehicles->total() }} vehicle{{ $vehicles->total() === 1 ? '' : 's' }} available across the platform. One catalogue, one point of contact.</p>

        <div class="inv" style="margin-top:clamp(40px,6vw,72px)">
            {{-- Filters --}}
            <form method="GET" data-filter-form class="inv-filters">
                <h2>Refine</h2>
                <div class="field">
                    <label for="f-q">Keyword</label>
                    <input id="f-q" type="text" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Model, trim…">
                </div>
                <div class="field">
                    <label for="f-make">Make</label>
                    <select id="f-make" name="make">
                        <option value="">Any</option>
                        @foreach($facets['makes'] as $m)
                            <option value="{{ $m }}" @selected(($filters['make'] ?? '') === $m)>{{ $m }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="field">
                    <label for="f-body">Body Style</label>
                    <select id="f-body" name="body_type">
                        <option value="">Any</option>
                        @foreach($facets['body_types'] as $b)
                            <option value="{{ $b }}" @selected(($filters['body_type'] ?? '') === $b)>{{ $b }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="field">
                    <label for="f-fuel">Fuel Type</label>
                    <select id="f-fuel" name="fuel_type">
                        <option value="">Any</option>
                        @foreach($facets['fuel_types'] as $f)
                            <option value="{{ $f }}" @selected(($filters['fuel_type'] ?? '') === $f)>{{ $f }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="field">
                    <label for="f-trans">Transmission</label>
                    <select id="f-trans" name="transmission">
                        <option value="">Any</option>
                        @foreach($facets['transmissions'] as $t)
                            <option value="{{ $t }}" @selected(($filters['transmission'] ?? '') === $t)>{{ $t }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="field">
                    <label for="f-drive">Drive Type</label>
                    <select id="f-drive" name="drivetrain">
                        <option value="">Any</option>
                        @foreach(config('broker.drivetrains') as $d)
                            <option value="{{ $d }}" @selected(($filters['drivetrain'] ?? '') === $d)>{{ $d }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="field">
                    <label for="f-cond">Condition</label>
                    <select id="f-cond" name="condition">
                        <option value="">Any</option>
                        @foreach(config('broker.conditions') as $k => $label)
                            <option value="{{ $k }}" @selected(($filters['condition'] ?? '') === $k)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="field-grid" style="gap:12px">
                    <div class="field"><label for="f-ymin">Year from</label><input id="f-ymin" type="number" name="year_min" value="{{ $filters['year_min'] ?? '' }}" placeholder="{{ $facets['year_min'] }}"></div>
                    <div class="field"><label for="f-ymax">Year to</label><input id="f-ymax" type="number" name="year_max" value="{{ $filters['year_max'] ?? '' }}" placeholder="{{ $facets['year_max'] }}"></div>
                </div>
                <div class="field"><label for="f-miles">Max mileage</label><input id="f-miles" type="number" name="mileage_max" step="1000" value="{{ $filters['mileage_max'] ?? '' }}" placeholder="Any"></div>
                <div class="field"><label for="f-loc">Location</label><input id="f-loc" type="text" name="location" value="{{ request('location') }}" placeholder="Florida"></div>
                <input type="hidden" name="sort" value="{{ $sort }}">
                <div style="display:flex;gap:10px;margin-top:8px">
                    <button type="submit" class="btn btn--sm btn--block">Apply</button>
                    <a href="{{ route('inventory.index') }}" class="btn btn--ghost btn--sm btn--block">Reset</a>
                </div>
            </form>

            {{-- Results --}}
            <div>
                <div class="inv-bar">
                    <span class="count">{{ $vehicles->total() }} result{{ $vehicles->total() === 1 ? '' : 's' }}</span>
                    <form method="GET" data-filter-form class="inv-sort">
                        @foreach($filters as $k => $v) @if($v !== null && $v !== '')<input type="hidden" name="{{ $k }}" value="{{ $v }}">@endif @endforeach
                        <label for="sort">Sort by</label>
                        <select id="sort" name="sort">
                            <option value="newest" @selected($sort === 'newest')>Newest</option>
                            <option value="featured" @selected($sort === 'featured')>Featured</option>
                            <option value="mileage" @selected($sort === 'mileage')>Mileage</option>
                            <option value="year" @selected($sort === 'year')>Year</option>
                        </select>
                    </form>
                </div>

                @if($vehicles->isEmpty())
                    <div class="alert">No vehicles match those filters yet. <a href="#inquiry" style="color:var(--accent-2)">Start an inquiry</a> and we'll source one.</div>
                @else
                    <div class="vgrid">
                        @foreach($vehicles as $vehicle)
                            <x-vehicle-card :vehicle="$vehicle" />
                        @endforeach
                    </div>
                    <div style="margin-top:48px">{{ $vehicles->links() }}</div>
                @endif
            </div>
        </div>
    </div>
</section>
@endsection
