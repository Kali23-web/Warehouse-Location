@php
    $nav = [
        ['label' => 'Inventory Tracking', 'route' => '#', 'icon' => 'inventory'],
        ['label' => 'Stock Transactions', 'route' => '#', 'icon' => 'transactions'],
        ['label' => 'Warehouse Location Tracking', 'route' => route('warehouse-tracking.index'), 'icon' => 'location', 'active' => request()->routeIs('warehouse-tracking.index')],
        ['label' => 'Inventory Reporting & Alerts', 'route' => '#', 'icon' => 'alerts'],
    ];
@endphp

<aside class="w-72 shrink-0 bg-forest-900 text-white flex flex-col">

    {{-- Brand --}}
    <div class="flex flex-col items-center gap-2 pt-8 pb-6 px-6 border-b border-white/10">
        <div class="w-16 h-16 rounded-full bg-white flex items-center justify-center shadow-sm overflow-hidden">
            <img src="{{ asset('images/ambatugrow-logo.svg') }}" alt="Ambatugrow logo" class="w-10 h-10" />
        </div>
        <div class="text-center">
            <p class="font-bold tracking-wide text-sm">AMBATUGROW</p>
            <p class="text-[10px] tracking-[0.2em] text-white/50">ERP SYSTEM</p>
        </div>
    </div>

    {{-- Nav --}}
    <nav class="flex-1 px-3 py-5 space-y-1">
        @foreach ($nav as $item)
            @php $active = $item['active'] ?? false; @endphp
            <a href="{{ $item['route'] }}"
               class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm transition
                      {{ $active ? 'bg-leaf-600/90 text-white font-medium shadow-sm' : 'text-white/70 hover:bg-white/5 hover:text-white' }}">
                <x-warehouse.icon :name="$item['icon']" class="w-4 h-4 shrink-0" />
                <span class="leading-tight">{{ $item['label'] }}</span>
            </a>
        @endforeach
    </nav>

    {{-- Footer links --}}
    <div class="px-3 py-5 border-t border-white/10 space-y-1">
        <a href="#" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm text-white/70 hover:bg-white/5 hover:text-white transition">
            <x-warehouse.icon name="settings" class="w-4 h-4 shrink-0" />
            Settings
        </a>
        <a href="#" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm text-white/70 hover:bg-white/5 hover:text-white transition">
            <x-warehouse.icon name="support" class="w-4 h-4 shrink-0" />
            Support
        </a>
    </div>
</aside>
