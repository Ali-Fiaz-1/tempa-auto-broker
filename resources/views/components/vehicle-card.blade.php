@props(['vehicle'])
@php $v = $vehicle; @endphp
<article class="vcard reveal">
    <a href="{{ route('inventory.show', $v->slug) }}" class="vcard__media" aria-label="{{ $v->title() }}">
        <img src="{{ $v->primaryImageUrl() }}" alt="{{ $v->title() }}" loading="lazy">
        @if($v->is_featured)
            <span class="vcard__tag vcard__tag--f">Featured</span>
        @elseif($v->condition === 'certified')
            <span class="vcard__tag">Certified</span>
        @elseif($v->condition === 'new')
            <span class="vcard__tag">New</span>
        @endif
    </a>
    <div class="vcard__body">
        <span class="vcard__k">{{ $v->year }} &middot; {{ $v->make }}</span>
        <h3 class="vcard__title"><a href="{{ route('inventory.show', $v->slug) }}">{{ $v->model }} {{ $v->trim }}</a></h3>
        <div class="vcard__spec">
            @if($v->mileage)<span><x-icon name="gauge" :size="13" /> {{ number_format($v->mileage) }} mi</span>@endif
            @if($v->transmission)<span><x-icon name="road" :size="13" /> {{ $v->transmission }}</span>@endif
            @if($v->fuel_type)<span><x-icon name="fuel" :size="13" /> {{ $v->fuel_type }}</span>@endif
        </div>
        <div class="vcard__foot">
            <span class="mute-2" style="font-size:.8rem"><x-icon name="pin" :size="12" /> {{ config('broker.business.service_area') }}</span>
            <a href="{{ route('inventory.show', $v->slug) }}" class="vcard__cta">View Details <x-icon name="arrow" :size="13" /></a>
        </div>
    </div>
</article>
