@extends('layouts.dashboard')
@section('title', 'Query '.$inquiry->reference)

@section('content')
<div class="grid" style="grid-template-columns:1.3fr .9fr;gap:22px;align-items:start">
    <div>
        {{-- Auto-fill review / finalise --}}
        <div class="dash-panel">
            <h2>Review &amp; finalise</h2>
            <p class="muted" style="font-size:.88rem;margin-bottom:14px">
                The system auto-completed this query. Correct anything, then finalise to lock it in for follow-up.
            </p>

            @if($inquiry->auto_filled)
                <div class="alert" style="margin-bottom:16px">
                    <b class="mono" style="font-size:.72rem;letter-spacing:.1em;text-transform:uppercase;color:var(--rust-2)">Auto-filled</b>
                    <ul style="margin:8px 0 0;padding-left:18px;font-size:.86rem">
                        @foreach($inquiry->auto_filled as $key => $note)
                            <li>{{ $note }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            @if($inquiry->needs_review)
                <div class="alert" style="border-color:color-mix(in srgb,var(--warn) 45%,transparent);margin-bottom:16px">
                    <b class="mono" style="font-size:.72rem;letter-spacing:.1em;text-transform:uppercase;color:var(--warn)">Still needs a look</b>
                    <p style="margin:6px 0 0;font-size:.86rem">{{ implode(', ', $inquiry->needs_review) }}</p>
                </div>
            @endif

            <form method="POST" action="{{ route('dealer.inquiries.finalize', $inquiry) }}" class="dash-form">
                @csrf
                <div class="field-grid">
                    <div class="field"><label>Make</label><input type="text" name="make" value="{{ old('make', $inquiry->make) }}"></div>
                    <div class="field"><label>Model</label><input type="text" name="model" value="{{ old('model', $inquiry->model) }}"></div>
                    <div class="field"><label>Body type</label><input type="text" name="body_type" value="{{ old('body_type', $inquiry->body_type) }}"></div>
                    <div class="field"><label>Year from</label><input type="number" name="year_min" value="{{ old('year_min', $inquiry->year_min) }}"></div>
                    <div class="field"><label>Year to</label><input type="number" name="year_max" value="{{ old('year_max', $inquiry->year_max) }}"></div>
                    <div class="field"><label>Service type</label><input type="text" name="service_type" value="{{ old('service_type', $inquiry->service_type) }}"></div>
                    <div class="field"><label>Budget from</label><input type="number" name="budget_min" value="{{ old('budget_min', $inquiry->budget_min) }}"></div>
                    <div class="field"><label>Budget to</label><input type="number" name="budget_max" value="{{ old('budget_max', $inquiry->budget_max) }}"></div>
                    <div class="field"><label>Down payment</label><input type="number" name="down_payment" value="{{ old('down_payment', $inquiry->down_payment) }}"></div>
                    <div class="field"><label>Credit band</label><input type="text" name="credit_band" value="{{ old('credit_band', $inquiry->credit_band) }}"></div>
                </div>
                <div class="field"><label>Internal notes</label><textarea name="review_notes" rows="3">{{ old('review_notes', $inquiry->review_notes) }}</textarea></div>
                <div class="dash-actions">
                    <button class="btn">Finalise query</button>
                    <span class="badge badge--{{ $inquiry->status }}">{{ $inquiry->statusLabel() }}</span>
                </div>
            </form>
        </div>

        {{-- Conversation thread --}}
        <div class="dash-panel">
            <h2>Conversation</h2>
            <div class="flow" style="margin-bottom:16px">
                @foreach($inquiry->messages as $msg)
                    <div class="alert" style="background:var(--ink-2)">
                        <b class="mono" style="font-size:.7rem;letter-spacing:.1em;text-transform:uppercase;color:var(--rust-2)">
                            {{ ucfirst($msg->sender) }}{{ $msg->author ? ', '.$msg->author->name : '' }}
                        </b>
                        <span class="muted mono" style="font-size:.7rem;float:right">{{ $msg->created_at->diffForHumans() }}</span>
                        <p style="margin:8px 0 0;white-space:pre-wrap;font-size:.9rem">{{ $msg->body }}</p>
                    </div>
                @endforeach
            </div>
            <form method="POST" action="{{ route('dealer.inquiries.reply', $inquiry) }}" class="dash-form">
                @csrf
                <div class="field"><label>Add a reply / note</label><textarea name="body" rows="3" required></textarea></div>
                <button class="btn btn--sm">Post reply</button>
            </form>
        </div>
    </div>

    {{-- Sidebar: buyer + status --}}
    <div>
        <div class="dash-panel">
            <h2>Buyer</h2>
            <p style="margin:0"><b>{{ $inquiry->full_name }}</b></p>
            <p class="muted mono" style="font-size:.84rem;margin:6px 0 0">
                {{ $inquiry->phone }}<br>
                {{ $inquiry->email }}<br>
                @if($inquiry->zip)ZIP {{ $inquiry->zip }}<br>@endif
                Prefers: {{ $inquiry->preferred_contact }}{{ $inquiry->contact_time ? ', '.$inquiry->contact_time : '' }}
            </p>
        </div>

        <div class="dash-panel">
            <h2>Requirement</h2>
            <div class="check-row">
                @if($inquiry->financing)<span class="pill">Financing</span>@endif
                @if($inquiry->buy_here_pay_here)<span class="pill">BHPH</span>@endif
                @if($inquiry->lease)<span class="pill">Lease</span>@endif
                @if($inquiry->credit_restoration)<span class="pill">Credit restoration</span>@endif
                @if($inquiry->trade_in)<span class="pill">Trade-in</span>@endif
            </div>
            <table class="dash-table" style="margin-top:12px">
                @foreach(['Mileage max' => $inquiry->mileage_max ? number_format($inquiry->mileage_max) : null,
                          'Transmission' => $inquiry->transmission, 'Fuel' => $inquiry->fuel_type, 'Colour' => $inquiry->color,
                          'Employment' => $inquiry->employment_status, 'Monthly income' => $inquiry->monthly_income ? '$'.number_format($inquiry->monthly_income) : null,
                          'Timeframe' => $inquiry->timeframe, 'Trade details' => $inquiry->trade_in_details] as $k => $v)
                    @if($v)<tr><td class="muted mono" style="font-size:.76rem">{{ $k }}</td><td style="text-align:right">{{ $v }}</td></tr>@endif
                @endforeach
            </table>
            @if($inquiry->message)<p class="muted" style="font-size:.88rem;margin-top:12px">“{{ $inquiry->message }}”</p>@endif
        </div>

        <div class="dash-panel">
            <h2>Status</h2>
            <form method="POST" action="{{ route('dealer.inquiries.update', $inquiry) }}" class="dash-form">
                @csrf @method('PATCH')
                <div class="field"><label>Set status</label>
                    <select name="status">
                        @foreach(config('broker.inquiry_statuses') as $s)
                            <option value="{{ $s }}" @selected($inquiry->status === $s)>{{ ucfirst(str_replace('_',' ',$s)) }}</option>
                        @endforeach
                    </select>
                </div>
                <button class="btn btn--sm">Update</button>
            </form>
        </div>

        @if($inquiry->vehicle)
            <div class="dash-panel">
                <h2>Listing</h2>
                <a href="{{ route('inventory.show', $inquiry->vehicle->slug) }}" target="_blank" class="vehicle-card">
                    <span class="vehicle-card__media"><img src="{{ $inquiry->vehicle->primaryImageUrl() }}" alt=""></span>
                    <span class="vehicle-card__body"><b class="vehicle-card__title">{{ $inquiry->vehicle->title() }}</b></span>
                </a>
            </div>
        @endif
    </div>
</div>

@push('head')<style>@media(max-width:900px){.dash-main .grid[style*="1.3fr"]{grid-template-columns:1fr !important}}</style>@endpush
@endsection
