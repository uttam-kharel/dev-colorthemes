@props([
    'class' => '',
    'period' => 'Last 30 days',
])
<div {{ $attributes->merge(['class' => $class]) }}
     x-data="{ selectedPeriod: '{{ $period }}' }">
    <div class="flex items-center justify-between mb-4">
        <h3 class="text-sm font-semibold">{{ $title ?? 'Analytics Overview' }}</h3>
        <select x-model="selectedPeriod" class="rounded-field border border-base-300 bg-base-100 px-2 py-1 text-[10px] text-base-content/50">
            <option>Last 7 days</option>
            <option>Last 30 days</option>
            <option>Last quarter</option>
            <option>Last year</option>
        </select>
    </div>
    @if(isset($kpis))
        <div class="layout-kpi-grid mb-4">
            {{ $kpis }}
        </div>
    @endif
    @if(isset($chart))
        <div class="mb-4">
            {{ $chart }}
        </div>
    @endif
    {{ $slot }}
</div>
