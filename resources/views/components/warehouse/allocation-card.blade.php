@props(['allocation'])

<div class="rounded-[24px] border border-slate-200 bg-white p-5 flex flex-col gap-4 shadow-sm">

    <div class="flex items-start justify-between gap-4">
        <div class="flex items-start gap-3">
            <span class="w-11 h-11 rounded-2xl bg-slate-100 flex items-center justify-center text-slate-500">
                <x-warehouse.icon name="inventory" class="w-5 h-5" />
            </span>
            <div>
                <p class="text-sm font-semibold text-slate-900 leading-tight">{{ $allocation['warehouse'] }}</p>
                <p class="text-xs uppercase tracking-[0.25em] text-slate-400">{{ $allocation['zone'] }}</p>
            </div>
        </div>
        <span class="rounded-full bg-emerald-50 px-3 py-1 text-[11px] font-semibold text-emerald-700">{{ $allocation['percent_filled'] }}% Filled</span>
    </div>

    <div>
        <div class="flex items-center justify-between text-[11px] text-slate-400 uppercase tracking-wide mb-1">
            <span>Occupancy Density</span>
            <span class="text-slate-500 font-medium normal-case">{{ $allocation['occupancy_used'] }} / {{ $allocation['occupancy_total'] }} items</span>
        </div>
        <div class="h-1.5 w-full rounded-full bg-slate-100 overflow-hidden">
            <div class="h-full rounded-full bg-leaf-500" style="width: {{ $allocation['percent_filled'] }}%"></div>
        </div>
    </div>

    <div>
        <p class="text-[11px] text-slate-400 uppercase tracking-[0.24em] mb-2">Allocated Assets</p>
        <div class="space-y-2">
            @foreach ($allocation['assets'] as $asset)
                <div class="flex items-center justify-between rounded-2xl bg-slate-50 px-3 py-2 text-xs">
                    <span class="font-semibold text-slate-700 truncate">
                        {{ $asset['sku'] }} <span class="font-normal text-slate-400">({{ $asset['label'] }})</span>
                    </span>
                    <span class="font-semibold text-slate-700">{{ $asset['qty'] }}</span>
                </div>
            @endforeach
        </div>
    </div>

    <button type="button"
            class="mt-2 inline-flex items-center justify-center gap-2 rounded-full border border-slate-200 bg-slate-50 px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-100 transition">
        <x-warehouse.icon name="transfer" class="w-4 h-4" />
        Transfer Stocks
    </button>
</div>
