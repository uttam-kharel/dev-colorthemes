@props([
    'class' => '',
    'placeholder' => 'Search...',
])
<div {{ $attributes->merge(['class' => $class]) }}
     x-data="{ query: '', showFilters: false }">
    <div class="flex gap-2 mb-4">
        <div class="relative flex-1">
            <svg class="absolute left-3 top-1/2 -translate-y-1/2 h-3.5 w-3.5 text-base-content/30" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            <input type="search" x-model="query" placeholder="{{ $placeholder }}" class="w-full rounded-field border border-base-300 bg-base-100 pl-9 pr-3 py-2 text-xs text-base-content placeholder-base-content/30 focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20 transition-all">
        </div>
        <button @click="showFilters = !showFilters" class="rounded-field border border-base-300 px-3 py-2 text-xs text-base-content/50 hover:bg-base-200 transition-colors">Filters</button>
    </div>
    <div x-show="showFilters" x-collapse.duration.200ms class="mb-4">
        {{ $filters ?? '' }}
    </div>
    <div class="space-y-2">
        {{ $slot }}
    </div>
    @if(isset($results))
        <div class="mt-2 text-[10px] text-base-content/30" x-text="'{{ $results }} results'"></div>
    @endif
</div>
