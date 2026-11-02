@php
    /** @var \App\Models\Vehicle|null $vehicle */
    $vehicle = $vehicle ?? null;
    $makes = \App\Models\CarMake::orderBy('name')->pluck('name')->all();
    $cfg = config('broker');
    $old = fn ($k, $d = null) => old($k, $d);
@endphp

<form method="POST" action="{{ route('query.store') }}" class="query-card" data-query-form id="query">
    @csrf
    @if($vehicle)
        <input type="hidden" name="vehicle_id" value="{{ $vehicle->id }}">
    @endif

    <div class="query-card__head">
        <div>
            <span class="eyebrow">Custom vehicle query</span>
            <h2 class="h-md" style="margin-top:10px">
                @if($vehicle) Ask about the {{ $vehicle->title() }} @else Tell us the car you want @endif
            </h2>
        </div>
        <div class="query-steps" role="tablist" aria-label="Query steps">
            <button type="button" role="tab" data-step="1" aria-selected="true">Vehicle</button>
            <button type="button" role="tab" data-step="2" aria-selected="false">Financing</button>
            <button type="button" role="tab" data-step="3" aria-selected="false">Your details</button>
        </div>
    </div>

    @if($errors->any())
        <div class="alert" style="border-color:var(--bad);margin-bottom:18px">
            Please check the highlighted fields and try again.
        </div>
    @endif

    {{-- input honeypot --}}
    <div class="hp" aria-hidden="true">
        <label>Company website<input type="text" name="company_website" tabindex="-1" autocomplete="off"></label>
    </div>

    {{-- STEP 1 --------------------------------------------------------- --}}
    <div data-step-panel="1" class="flow">
        <div class="field-grid">
            <div class="field">
                <label for="q-make">Make</label>
                <select id="q-make" name="make">
                    <option value="">Any make</option>
                    @foreach($makes as $m)
                        <option value="{{ $m }}" @selected($old('make', $vehicle?->make) === $m)>{{ $m }}</option>
                    @endforeach
                </select>
            </div>
            <div class="field">
                <label for="q-model">Model</label>
                <select id="q-model" name="model" data-model-select data-selected="{{ $old('model', $vehicle?->model) }}">
                    <option value="">Any model</option>
                </select>
            </div>
            <div class="field">
                <label for="q-body">Body type</label>
                <select id="q-body" name="body_type">
                    <option value="">Any</option>
                    @foreach($cfg['body_types'] as $bt)
                        <option value="{{ $bt }}" @selected($old('body_type', $vehicle?->body_type) === $bt)>{{ $bt }}</option>
                    @endforeach
                </select>
            </div>
            <div class="field">
                <label for="q-fuel">Fuel</label>
                <select id="q-fuel" name="fuel_type">
                    <option value="">Any</option>
                    @foreach($cfg['fuel_types'] as $f)
                        <option value="{{ $f }}" @selected($old('fuel_type') === $f)>{{ $f }}</option>
                    @endforeach
                </select>
            </div>
            <div class="field">
                <label for="q-ymin">Year from</label>
                <input id="q-ymin" type="number" name="year_min" min="1980" max="2030" value="{{ $old('year_min') }}" placeholder="2018">
            </div>
            <div class="field">
                <label for="q-ymax">Year to</label>
                <input id="q-ymax" type="number" name="year_max" min="1980" max="2030" value="{{ $old('year_max') }}" placeholder="{{ date('Y') }}">
            </div>
            <div class="field">
                <label for="q-bmin">Budget from ($)</label>
                <input id="q-bmin" type="number" name="budget_min" min="0" step="500" value="{{ $old('budget_min') }}" placeholder="10,000">
            </div>
            <div class="field">
                <label for="q-bmax">Budget to ($)</label>
                <input id="q-bmax" type="number" name="budget_max" min="0" step="500" value="{{ $old('budget_max') }}" placeholder="25,000">
            </div>
            <div class="field">
                <label for="q-miles">Max mileage</label>
                <input id="q-miles" type="number" name="mileage_max" min="0" step="1000" value="{{ $old('mileage_max') }}" placeholder="80,000">
            </div>
            <div class="field">
                <label for="q-trans">Transmission</label>
                <select id="q-trans" name="transmission">
                    <option value="">Any</option>
                    @foreach($cfg['transmissions'] as $t)
                        <option value="{{ $t }}" @selected($old('transmission') === $t)>{{ $t }}</option>
                    @endforeach
                </select>
            </div>
            <div class="field col-span-2">
                <label for="q-color">Preferred color (optional)</label>
                <input id="q-color" type="text" name="color" value="{{ $old('color') }}" placeholder="Black, white, silver…">
            </div>
        </div>
        <div style="display:flex;justify-content:flex-end;margin-top:6px">
            <button type="button" class="btn btn--sm" data-step-next="2">Next: financing <x-icon name="arrow" :size="16" /></button>
        </div>
    </div>

    {{-- STEP 2 --------------------------------------------------------- --}}
    <div data-step-panel="2" class="flow" hidden>
        <div class="field">
            <label>What do you need? (select all that apply)</label>
            <div class="check-row">
                <label class="check-pill"><input type="checkbox" name="financing" value="1" @checked($old('financing'))><span><x-icon name="wallet" :size="15" /> Financing</span></label>
                <label class="check-pill"><input type="checkbox" name="buy_here_pay_here" value="1" @checked($old('buy_here_pay_here'))><span>Buy Here Pay Here</span></label>
                <label class="check-pill"><input type="checkbox" name="lease" value="1" @checked($old('lease'))><span><x-icon name="key" :size="15" /> Leasing</span></label>
                <label class="check-pill"><input type="checkbox" name="credit_restoration" value="1" @checked($old('credit_restoration'))><span><x-icon name="chart" :size="15" /> Credit restoration</span></label>
                <label class="check-pill"><input type="checkbox" name="trade_in" value="1" @checked($old('trade_in'))><span>I have a trade-in</span></label>
            </div>
        </div>

        <div class="field-grid">
            <div class="field col-span-2">
                <label for="q-trade">Trade-in details (optional)</label>
                <input id="q-trade" type="text" name="trade_in_details" value="{{ $old('trade_in_details') }}" placeholder="2016 Honda Accord, ~95k miles, runs great">
            </div>
            <div class="field">
                <label for="q-emp">Employment</label>
                <select id="q-emp" name="employment_status">
                    <option value="">Prefer not to say</option>
                    @foreach($cfg['employment_statuses'] as $k => $label)
                        <option value="{{ $k }}" @selected($old('employment_status') === $k)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="field">
                <label for="q-income">Monthly income ($)</label>
                <input id="q-income" type="number" name="monthly_income" min="0" step="100" value="{{ $old('monthly_income') }}" placeholder="3,500">
            </div>
            <div class="field">
                <label for="q-credit">Credit situation</label>
                <select id="q-credit" name="credit_band">
                    <option value="">Not sure</option>
                    @foreach($cfg['credit_bands'] as $k => $label)
                        <option value="{{ $k }}" @selected($old('credit_band') === $k)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="field">
                <label for="q-down">Down payment available ($)</label>
                <input id="q-down" type="number" name="down_payment" min="0" step="100" value="{{ $old('down_payment') }}" placeholder="2,000">
            </div>
            <div class="field col-span-2">
                <label for="q-time">Timeframe</label>
                <select id="q-time" name="timeframe">
                    <option value="">Flexible</option>
                    @foreach($cfg['timeframes'] as $k => $label)
                        <option value="{{ $k }}" @selected($old('timeframe') === $k)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <p class="form-note">
            <x-icon name="shield" :size="16" />
            Nothing here runs a credit check. It only helps the broker prepare the right options before they call you.
        </p>

        <div style="display:flex;justify-content:space-between;margin-top:6px">
            <button type="button" class="btn btn--ghost btn--sm" data-step-prev="1">Back</button>
            <button type="button" class="btn btn--sm" data-step-next="3">Next: your details <x-icon name="arrow" :size="16" /></button>
        </div>
    </div>

    {{-- STEP 3 --------------------------------------------------------- --}}
    <div data-step-panel="3" class="flow" hidden>
        <div class="field-grid">
            <div class="field">
                <label for="q-name">Full name *</label>
                <input id="q-name" type="text" name="full_name" required value="{{ $old('full_name') }}">
            </div>
            <div class="field">
                <label for="q-phone">Phone *</label>
                <input id="q-phone" type="tel" name="phone" required value="{{ $old('phone') }}" placeholder="(813) 000-0000">
            </div>
            <div class="field">
                <label for="q-email">Email *</label>
                <input id="q-email" type="email" name="email" required value="{{ $old('email') }}">
            </div>
            <div class="field">
                <label for="q-zip">ZIP</label>
                <input id="q-zip" type="text" name="zip" value="{{ $old('zip') }}" placeholder="33602">
            </div>
            <div class="field">
                <label for="q-pref">Best way to reach you</label>
                <select id="q-pref" name="preferred_contact">
                    <option value="phone" @selected($old('preferred_contact') === 'phone')>Phone call</option>
                    <option value="text" @selected($old('preferred_contact') === 'text')>Text message</option>
                    <option value="email" @selected($old('preferred_contact') === 'email')>Email</option>
                </select>
            </div>
            <div class="field">
                <label for="q-when">Best time</label>
                <input id="q-when" type="text" name="contact_time" value="{{ $old('contact_time') }}" placeholder="Weekday evenings">
            </div>
            <div class="field col-span-2">
                <label for="q-msg">Anything else?</label>
                <textarea id="q-msg" name="message" placeholder="Tell us more about what you're after…">{{ $old('message') }}</textarea>
            </div>
        </div>

        <div style="display:flex;justify-content:space-between;align-items:center;margin-top:10px;gap:14px;flex-wrap:wrap">
            <button type="button" class="btn btn--ghost btn--sm" data-step-prev="2">Back</button>
            <button type="submit" class="btn btn--lg magnetic">Submit my query</button>
        </div>
        <p class="form-note"><x-icon name="clock" :size="16" /> A broker follows up personally, {{ config('broker.business.hours') }}. It's free to ask.</p>
    </div>
</form>
