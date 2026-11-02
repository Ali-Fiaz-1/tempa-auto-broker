@php
    /** @var \App\Models\Vehicle $vehicle */
    $val = fn ($k, $d = null) => old($k, data_get($vehicle, $k, $d));
    $isAdmin = ($area ?? '') === 'admin';
@endphp

<div class="dash-panel">
    <h2>Identity</h2>
    <div class="field-grid dash-form">
        <div class="field"><label>Make *</label><input type="text" name="make" required value="{{ $val('make') }}" list="make-list"></div>
        <div class="field"><label>Model *</label><input type="text" name="model" required value="{{ $val('model') }}"></div>
        <div class="field"><label>Trim</label><input type="text" name="trim" value="{{ $val('trim') }}"></div>
        <div class="field"><label>Year *</label>
            <select name="year" required>
                @foreach($options['years'] as $y)<option value="{{ $y }}" @selected((int) $val('year') === $y)>{{ $y }}</option>@endforeach
            </select>
        </div>
        <div class="field"><label>Body type</label>
            <select name="body_type"><option value=""> </option>
                @foreach($options['body_types'] as $b)<option value="{{ $b }}" @selected($val('body_type') === $b)>{{ $b }}</option>@endforeach
            </select>
        </div>
        <div class="field"><label>Condition *</label>
            <select name="condition" required>
                @foreach($options['conditions'] as $k => $label)<option value="{{ $k }}" @selected($val('condition') === $k)>{{ $label }}</option>@endforeach
            </select>
        </div>
    </div>
</div>

<div class="dash-panel">
    <h2>Specification</h2>
    <div class="field-grid dash-form">
        <div class="field"><label>Mileage</label><input type="number" name="mileage" value="{{ $val('mileage') }}" min="0"></div>
        <div class="field"><label>Transmission</label>
            <select name="transmission"><option value=""> </option>
                @foreach($options['transmissions'] as $t)<option value="{{ $t }}" @selected($val('transmission') === $t)>{{ $t }}</option>@endforeach
            </select>
        </div>
        <div class="field"><label>Fuel</label>
            <select name="fuel_type"><option value=""> </option>
                @foreach($options['fuel_types'] as $f)<option value="{{ $f }}" @selected($val('fuel_type') === $f)>{{ $f }}</option>@endforeach
            </select>
        </div>
        <div class="field"><label>Drivetrain</label>
            <select name="drivetrain"><option value=""> </option>
                @foreach($options['drivetrains'] as $d)<option value="{{ $d }}" @selected($val('drivetrain') === $d)>{{ $d }}</option>@endforeach
            </select>
        </div>
        <div class="field"><label>Engine</label><input type="text" name="engine" value="{{ $val('engine') }}"></div>
        <div class="field"><label>Exterior colour</label><input type="text" name="exterior_color" value="{{ $val('exterior_color') }}"></div>
        <div class="field"><label>Interior colour</label><input type="text" name="interior_color" value="{{ $val('interior_color') }}"></div>
        <div class="field"><label>Doors</label><input type="number" name="doors" value="{{ $val('doors') }}" min="2" max="6"></div>
        <div class="field"><label>Seats</label><input type="number" name="seats" value="{{ $val('seats') }}" min="1" max="15"></div>
        <div class="field"><label>VIN</label><input type="text" name="vin" value="{{ $val('vin') }}"></div>
        <div class="field"><label>Stock number</label><input type="text" name="stock_number" value="{{ $val('stock_number') }}"></div>
    </div>
</div>

<div class="dash-panel">
    <h2>Listing</h2>
    <div class="field-grid dash-form">
        <div class="field"><label>Internal price ($), never shown publicly</label><input type="number" name="price" value="{{ $val('price') }}" min="0" step="100"></div>
        <div class="field"><label>Status</label>
            <select name="status">
                @foreach($options['statuses'] as $s)<option value="{{ $s }}" @selected($val('status', 'draft') === $s)>{{ ucfirst($s) }}</option>@endforeach
            </select>
        </div>
        @if($isAdmin)
        <div class="field"><label>Owner (dealer)</label>
            <select name="dealer_id">
                <option value="">Platform listing (admin)</option>
                @foreach($dealers as $d)<option value="{{ $d->id }}" @selected((int) $val('dealer_id') === $d->id)>{{ $d->business_name }}</option>@endforeach
            </select>
        </div>
        @endif
    </div>
    <div class="check-row" style="margin-top:14px">
        <label class="check-pill"><input type="checkbox" name="is_featured" value="1" @checked($val('is_featured'))><span>Feature on home page</span></label>
    </div>
    <div class="field" style="margin-top:14px"><label>Categories</label>
        <div class="check-row">
            @php $selCats = old('categories', $vehicle->categories?->pluck('id')->all() ?? []); @endphp
            @foreach($categories as $c)
                <label class="check-pill"><input type="checkbox" name="categories[]" value="{{ $c->id }}" @checked(in_array($c->id, $selCats))><span>{{ $c->name }}</span></label>
            @endforeach
        </div>
    </div>
</div>

<div class="dash-panel">
    <h2>Description &amp; features</h2>
    <div class="dash-form">
        <div class="field"><label>Description</label><textarea name="description" rows="5">{{ $val('description') }}</textarea></div>
        <div class="field"><label>Features (one per line or comma-separated)</label>
            <textarea name="features_text" rows="4" placeholder="Backup camera&#10;Heated seats&#10;Apple CarPlay">{{ old('features_text', \App\Support\VehicleForm::featuresText($vehicle)) }}</textarea>
        </div>
    </div>
</div>

<div class="dash-panel">
    <h2>Photos</h2>
    @if($vehicle->exists && $vehicle->images->isNotEmpty())
        <div class="grid grid--4" style="margin-bottom:16px">
            @foreach($vehicle->images as $img)
                <div class="vehicle-card" style="padding:8px">
                    <img src="{{ $img->url() }}" alt="" style="aspect-ratio:16/11;object-fit:cover;border-radius:8px">
                    <div class="dash-actions" style="margin-top:8px;font-size:.78rem">
                        @unless($img->is_primary)
                            <form method="POST" action="{{ route($area.'.images.primary', $img) }}">@csrf @method('PATCH')<button class="vehicle-card__link" style="background:none;border:none">Make primary</button></form>
                        @else
                            <span class="badge badge--published">Primary</span>
                        @endunless
                        <form method="POST" action="{{ route($area.'.images.destroy', $img) }}" onsubmit="return confirm('Delete photo?')">@csrf @method('DELETE')<button class="vehicle-card__link" style="background:none;border:none;color:var(--bad)">Delete</button></form>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
    <div class="field"><label>Upload photos (JPG/PNG/WebP, up to 15)</label><input type="file" name="images[]" accept="image/*" multiple></div>
    @unless($vehicle->exists)<p class="muted" style="font-size:.85rem;margin-top:8px">Save the vehicle first, then you can manage individual photos.</p>@endunless
</div>

<datalist id="make-list">
    @foreach(\App\Models\CarMake::orderBy('name')->pluck('name') as $m)<option value="{{ $m }}">@endforeach
</datalist>
