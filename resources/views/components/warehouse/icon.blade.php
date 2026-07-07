@props(['name'])

@php
    $icons = [
        'inventory'    => 'M4 6h16v3H4V6Zm0 5h16v7H4v-7Z',
        'transactions' => 'M7 7h11l-3-3m3 3-3 3M17 17H6l3 3m-3-3 3-3',
        'location'     => 'M12 21s7-6.5 7-11.5A7 7 0 0 0 5 9.5C5 14.5 12 21 12 21Zm0-9a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5Z',
        'alerts'       => 'M12 3 2 20h20L12 3Zm0 6v5m0 3h.01',
        'settings'     => 'M12 15a3 3 0 1 0 0-6 3 3 0 0 0 0 6Zm8-3a8 8 0 0 1-.15 1.5l2 1.6-2 3.4-2.3-1a8 8 0 0 1-2.6 1.5l-.4 2.5H9.45l-.4-2.5a8 8 0 0 1-2.6-1.5l-2.3 1-2-3.4 2-1.6A8 8 0 0 1 4 12a8 8 0 0 1 .15-1.5l-2-1.6 2-3.4 2.3 1a8 8 0 0 1 2.6-1.5l.4-2.5h5.1l.4 2.5a8 8 0 0 1 2.6 1.5l2.3-1 2 3.4-2 1.6c.1.5.15 1 .15 1.5Z',
        'support'      => 'M12 18.5a6.5 6.5 0 1 0 0-13 6.5 6.5 0 0 0 0 13ZM12 22v-1M12 3V2M22 12h-1M3 12H2m2.5-6 .7.7M18.8 18.8l.7.7M18.8 5.2l.7-.7M4.5 18l.7-.7',
        'search'       => 'M11 19a8 8 0 1 0 0-16 8 8 0 0 0 0 16Zm10 2-4.35-4.35',
        'bell'         => 'M6 8a6 6 0 1 1 12 0c0 5 2 6 2 6H4s2-1 2-6Zm4 9a2 2 0 0 0 4 0',
        'grid'         => 'M4 4h6v6H4V4Zm10 0h6v6h-6V4ZM4 14h6v6H4v-6Zm10 0h6v6h-6v-6Z',
        'transfer'     => 'M7 7h11l-3-3m3 3-3 3M17 17H6l3 3m-3-3 3-3',
        'export'       => 'M12 3v12m0 0 4-4m-4 4-4-4M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-2',
        'warning'      => 'M12 3 2 20h20L12 3Zm0 6v5m0 3h.01',
        'zone'         => 'M12 21s7-6.5 7-11.5A7 7 0 0 0 5 9.5C5 14.5 12 21 12 21Zm0-9a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5Z',
        'in'           => 'M12 5v14m0 0-5-5m5 5 5-5',
        'out'          => 'M12 19V5m0 0-5 5m5-5 5 5',
        'edit'         => 'M4 20h4L18.5 9.5a2.1 2.1 0 0 0-3-3L4.5 17v3Z',
    ];
@endphp

<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
     stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" {{ $attributes }}>
    <path d="{{ $icons[$name] ?? '' }}" />
</svg>
