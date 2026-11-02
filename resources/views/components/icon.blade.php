@props(['name' => 'car', 'size' => 22])
@php
    $paths = [
        'car' => '<path d="M5 11l1.5-4.5A2 2 0 0 1 8.4 5h7.2a2 2 0 0 1 1.9 1.5L19 11m-14 0h14m-14 0a2 2 0 0 0-2 2v3h2m14-5a2 2 0 0 1 2 2v3h-2m-12 0h10m-10 0v2m10-2v2M7 14h.01M17 14h.01"/>',
        'wallet' => '<path d="M3 8a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2m-16 0v9a2 2 0 0 0 2 2h13a1 1 0 0 0 1-1v-3m-16-8h16m1 3h-4a2 2 0 0 0 0 4h4a1 1 0 0 0 1-1v-2a1 1 0 0 0-1-1z"/>',
        'key' => '<circle cx="8" cy="15" r="4"/><path d="M10.8 12.2 20 3m-3 0 3 3m-5 2 2.5 2.5"/>',
        'chart' => '<path d="M4 19V5m0 14h16M8 15v-4m4 4V8m4 7v-6"/>',
        'handshake' => '<path d="m11 17 2 2a1 1 0 0 0 3-3m-3 3-3-3m-1-1-2-2a1 1 0 0 1 0-3l3-2 4 1 4-1 2 2M8 8 6 6"/>',
        'search' => '<circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/>',
        'shield' => '<path d="M12 3l7 3v5c0 5-3 8-7 10-4-2-7-5-7-10V6z"/><path d="m9 12 2 2 4-4"/>',
        'gauge' => '<path d="M12 14 16 9m6 3a10 10 0 1 0-20 0"/><circle cx="12" cy="12" r="1.5"/>',
        'fuel' => '<path d="M4 20V6a2 2 0 0 1 2-2h6a2 2 0 0 1 2 2v14m-10 0h10m-10 0H3m11 0h1m0-11 3 3v6a2 2 0 0 1-4 0V6m4 3h-1"/>',
        'road' => '<path d="M4 20 8 4m12 16L16 4m-4 2v2m0 4v2m0 4v2"/>',
        'phone' => '<path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L16 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2z"/>',
        'mail' => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>',
        'pin' => '<path d="M12 21s7-6.3 7-11a7 7 0 1 0-14 0c0 4.7 7 11 7 11z"/><circle cx="12" cy="10" r="2.5"/>',
        'clock' => '<circle cx="12" cy="12" r="8"/><path d="M12 8v4l3 2"/>',
        'check' => '<path d="m5 12 4 4L19 7"/>',
        'arrow' => '<path d="M5 12h14m-6-7 7 7-7 7"/>',
        'chat' => '<path d="M4 5h16a1 1 0 0 1 1 1v10a1 1 0 0 1-1 1H9l-4 4V6a1 1 0 0 1 1-1z"/>',
        'send' => '<path d="m4 12 16-7-7 16-2-6-7-3z"/>',
        'star' => '<path d="m12 4 2.4 5 5.6.8-4 4 1 5.6L12 16l-5 2.4 1-5.6-4-4 5.6-.8z"/>',
        'spark' => '<path d="M12 3v4m0 10v4M3 12h4m10 0h4M6 6l2.5 2.5M18 18l-2.5-2.5M6 18l2.5-2.5M18 6l-2.5 2.5"/>',
        'menu' => '<path d="M4 7h16M4 12h16M4 17h16"/>',
        'x' => '<path d="M6 6l12 12M18 6 6 18"/>',
    ];
@endphp
<svg {{ $attributes->merge(['class' => 'icon']) }} width="{{ $size }}" height="{{ $size }}"
     viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"
     stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
    {!! $paths[$name] ?? $paths['car'] !!}
</svg>
