@extends('layouts.app')

@section('title', 'Warehouse Location Tracking · Ambatugrow ERP')

@section('topbar')
    <header class="h-16 shrink-0 bg-white border-b border-slate-200 flex items-center justify-between px-6">
        <h1 class="text-lg font-bold text-leaf-600">Warehouse Location Tracking</h1>

        <div class="flex items-center gap-5">
            <div class="relative">
                <x-warehouse.icon name="search" class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2" />
                <input type="text" placeholder="Search inventory..."
                       class="w-56 rounded-lg border border-slate-200 bg-slate-50 pl-9 pr-3 py-2 text-sm placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-leaf-500/30">
            </div>

            <button type="button" class="text-slate-400 hover:text-slate-600 relative">
                <x-warehouse.icon name="bell" class="w-5 h-5" />
                <span class="absolute -top-1 -right-1 w-2 h-2 rounded-full bg-amber-400"></span>
            </button>

            <button type="button" class="text-slate-400 hover:text-slate-600">
                <x-warehouse.icon name="grid" class="w-5 h-5" />
            </button>

            <div class="flex items-center gap-2 pl-4 border-l border-slate-200">
                <div class="w-8 h-8 rounded-full bg-slate-200"></div>
                <span class="text-sm font-medium text-slate-700">Inventory Officer</span>
            </div>
        </div>
    </header>
@endsection

@section('content')
    <div class="max-w-[1600px] mx-auto grid grid-cols-1 xl:grid-cols-[1.9fr_1fr] gap-6">

        {{-- Left: Allocation hub --}}
        <section class="rounded-[28px] border border-slate-200 bg-white p-6 shadow-sm">
            <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between mb-6">
                <div>
                    <p class="text-xs uppercase tracking-[0.32em] text-slate-400 mb-1">Warehouse Dashboard</p>
                    <h2 class="text-xl font-semibold text-slate-900">Multi-Warehouse Allocation Hub</h2>
                </div>
                <a href="{{ route('warehouse-tracking.export') }}"
                   class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-slate-50 px-3.5 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-100 transition">
                    <x-warehouse.icon name="export" class="w-3.5 h-3.5" />
                    Export CSV
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-5">
                @foreach ($allocations as $allocation)
                    <x-warehouse.allocation-card :allocation="$allocation" />
                @endforeach
            </div>
        </section>

        {{-- Right: Alerts / density / logs --}}
        <aside class="space-y-5">

            {{-- Expiration warning --}}
            <div class="rounded-xl border border-amber-200 bg-amber-50 p-4">
                <div class="flex items-start gap-2.5">
                    <span class="text-amber-500 mt-0.5">
                        <x-warehouse.icon name="warning" class="w-4.5 h-4.5" />
                    </span>
                    <div>
                        <p class="text-sm font-semibold text-amber-800">{{ $expirationAlert['title'] }}</p>
                        <p class="text-xs text-amber-700/80 mt-1 leading-relaxed">{{ $expirationAlert['message'] }}</p>
                    </div>
                </div>
            </div>

            {{-- Zone density --}}
            <div class="rounded-xl border border-slate-200 bg-white p-4">
                <div class="flex items-center gap-2 mb-3">
                    <x-warehouse.icon name="zone" class="w-4 h-4 text-leaf-600" />
                    <h3 class="text-sm font-semibold text-slate-800">Zone Density</h3>
                </div>
                <div class="space-y-3">
                    @foreach ($zoneDensity as $zone)
                        <div>
                            <div class="flex items-center justify-between text-xs mb-1">
                                <span class="text-slate-600">{{ $zone['label'] }}</span>
                                <span class="font-medium text-slate-700">{{ $zone['items'] }} items</span>
                            </div>
                            <div class="h-1.5 w-full rounded-full bg-slate-100 overflow-hidden">
                                <div class="h-full rounded-full
                                    {{ $zone['color'] === 'emerald' ? 'bg-leaf-600' : ($zone['color'] === 'emerald-light' ? 'bg-leaf-400' : 'bg-amber-400') }}"
                                     style="width: {{ $zone['percent'] }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Recent logs --}}
            <div class="rounded-xl border border-slate-200 bg-white p-4">
                <div class="flex items-center justify-between mb-3">
                    <h3 class="text-sm font-semibold text-slate-800">Recent Logs</h3>
                    <a href="#" class="text-xs font-medium text-leaf-600 hover:underline">View All</a>
                </div>
                <div class="space-y-4">
                    @foreach ($recentLogs as $log)
                        @php
                            $styles = [
                                'in'   => ['bg' => 'bg-emerald-50', 'text' => 'text-emerald-600', 'icon' => 'in'],
                                'out'  => ['bg' => 'bg-amber-50',   'text' => 'text-amber-600',   'icon' => 'out'],
                                'edit' => ['bg' => 'bg-sky-50',     'text' => 'text-sky-600',      'icon' => 'edit'],
                            ][$log['type']];
                        @endphp
                        <div class="flex items-start gap-3">
                            <span class="w-7 h-7 rounded-full {{ $styles['bg'] }} {{ $styles['text'] }} flex items-center justify-center shrink-0">
                                <x-warehouse.icon :name="$styles['icon']" class="w-3.5 h-3.5" />
                            </span>
                            <div class="min-w-0">
                                <p class="text-sm font-medium {{ $styles['text'] }}">{{ $log['title'] }}</p>
                                <p class="text-xs text-slate-400">SKU: {{ $log['sku'] }}</p>
                                <p class="text-[11px] text-slate-300">{{ $log['meta'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

        </aside>
    </div>
@endsection
