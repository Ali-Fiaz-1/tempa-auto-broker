@extends('layouts.dashboard')
@section('title', 'Query '.$inquiry->reference)

@section('content')
<div class="grid" style="grid-template-columns:1.3fr .9fr;gap:22px;align-items:start">
    <div>
        <div class="dash-panel">
            <h2>Routing &amp; status</h2>
            <form method="POST" action="{{ route('admin.inquiries.update', $inquiry) }}" class="dash-form">
                @csrf @method('PATCH')
                <div class="field-grid">
                    <div class="field"><label>Assign to dealer</label>
                        <select name="dealer_id">
                            <option value="">Unassigned</option>
                            @foreach($dealers as $d)<option value="{{ $d->id }}" @selected($inquiry->dealer_id === $d->id)>{{ $d->business_name }}</option>@endforeach
                        </select>
                    </div>
                    <div class="field"><label>Status</label>
                        <select name="status">
                            @foreach(config('broker.inquiry_statuses') as $s)<option value="{{ $s }}" @selected($inquiry->status === $s)>{{ ucfirst(str_replace('_',' ',$s)) }}</option>@endforeach
                        </select>
                    </div>
                </div>
                <div class="field"><label>Admin notes</label><textarea name="review_notes" rows="3">{{ $inquiry->review_notes }}</textarea></div>
                <button class="btn btn--sm">Update</button>
            </form>
        </div>

        <div class="dash-panel">
            <h2>Auto-fill</h2>
            @if($inquiry->auto_filled)
                <ul style="margin:0;padding-left:18px;font-size:.88rem">
                    @foreach($inquiry->auto_filled as $note)<li>{{ $note }}</li>@endforeach
                </ul>
            @else
                <p class="muted">Nothing was auto-filled.</p>
            @endif
            @if($inquiry->needs_review)<p class="muted mono" style="font-size:.8rem;margin-top:10px">Flagged: {{ implode(', ', $inquiry->needs_review) }}</p>@endif
            @if($inquiry->reviewer)<p class="muted mono" style="font-size:.78rem;margin-top:8px">Finalised by {{ $inquiry->reviewer->name }} {{ $inquiry->finalized_at?->diffForHumans() }}</p>@endif
        </div>

        <div class="dash-panel">
            <h2>Conversation</h2>
            <div class="flow" style="margin-bottom:16px">
                @foreach($inquiry->messages as $msg)
                    <div class="alert" style="background:var(--ink-2)">
                        <b class="mono" style="font-size:.7rem;letter-spacing:.1em;text-transform:uppercase;color:var(--rust-2)">{{ ucfirst($msg->sender) }}{{ $msg->author ? ', '.$msg->author->name : '' }}</b>
                        <span class="muted mono" style="font-size:.7rem;float:right">{{ $msg->created_at->diffForHumans() }}</span>
                        <p style="margin:8px 0 0;white-space:pre-wrap;font-size:.9rem">{{ $msg->body }}</p>
                    </div>
                @endforeach
            </div>
            <form method="POST" action="{{ route('admin.inquiries.reply', $inquiry) }}" class="dash-form">
                @csrf
                <div class="field"><label>Internal note</label><textarea name="body" rows="3" required></textarea></div>
                <button class="btn btn--sm">Post note</button>
            </form>
        </div>
    </div>

    <div>
        <div class="dash-panel">
            <h2>Buyer</h2>
            <p style="margin:0"><b>{{ $inquiry->full_name }}</b></p>
            <p class="muted mono" style="font-size:.84rem;margin:6px 0 0">{{ $inquiry->phone }}<br>{{ $inquiry->email }}<br>{{ $inquiry->zip }}</p>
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
                @foreach(['Target' => trim($inquiry->make.' '.$inquiry->model), 'Body' => $inquiry->body_type,
                          'Years' => $inquiry->year_min.'-'.$inquiry->year_max, 'Budget' => $inquiry->budget_max ? '$'.number_format($inquiry->budget_max) : null,
                          'Down payment' => $inquiry->down_payment ? '$'.number_format($inquiry->down_payment) : null,
                          'Credit' => $inquiry->credit_band, 'Timeframe' => $inquiry->timeframe] as $k => $v)
                    @if($v && $v !== '-')<tr><td class="muted mono" style="font-size:.76rem">{{ $k }}</td><td style="text-align:right">{{ $v }}</td></tr>@endif
                @endforeach
            </table>
            @if($inquiry->message)<p class="muted" style="font-size:.88rem;margin-top:12px">“{{ $inquiry->message }}”</p>@endif
        </div>
        @if($inquiry->vehicle)
            <div class="dash-panel">
                <h2>Listing</h2>
                <a href="{{ route('admin.vehicles.edit', $inquiry->vehicle) }}" class="vehicle-card">
                    <span class="vehicle-card__media"><img src="{{ $inquiry->vehicle->primaryImageUrl() }}" alt=""></span>
                    <span class="vehicle-card__body"><b class="vehicle-card__title">{{ $inquiry->vehicle->title() }}</b></span>
                </a>
            </div>
        @endif
    </div>
</div>
@push('head')<style>@media(max-width:900px){.dash-main .grid[style*="1.3fr"]{grid-template-columns:1fr !important}}</style>@endpush
@endsection
