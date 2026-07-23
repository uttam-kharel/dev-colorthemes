@props([
    'variant' => 'underline', // underline, pills, boxed, lifted
    'tabs' => [],
    'active' => null,
    'id' => 'tabs-' . uniqid(),
    'class' => '',
])

@php
    // Variant styling applied via .tab class on individual buttons (not wrapper)
    $tabVariantClass = match($variant) {
        'boxed' => 'tab-boxed',
        'lifted' => 'tab-lifted',
        'bordered' => '',
        default => '', // underline is default .tab behavior
    };
    $tabBorderedClass = $variant === 'bordered' || $variant === 'underline' ? 'tab-bordered' : '';
    $activeTab = $active ?? (isset($tabs[0]) ? $tabs[0]['id'] ?? 0 : 0);
@endphp

<div x-data="{ active: '{{ $activeTab }}' }" {{ $attributes->merge(['class' => $class]) }}>
    {{-- Tab headers --}}
    <div class="tabs {{ $tabBorderedClass }}" role="tablist">
        @foreach($tabs as $index => $tab)
            @php
                $tabId = $tab['id'] ?? $index;
                $tabLabel = $tab['label'] ?? $tab['title'] ?? 'Tab ' . ($index + 1);
                $tabDisabled = $tab['disabled'] ?? false;
                $tabIcon = $tab['icon'] ?? null;
            @endphp
            <button @click="active = '{{ $tabId }}'"
                    role="tab"
                    :aria-selected="active === '{{ $tabId }}'"
                    :class="active === '{{ $tabId }}' ? 'tab tab-active {{ $tabVariantClass }}' : 'tab {{ $tabVariantClass }}'"
                    {{ $tabDisabled ? 'disabled' : '' }}
                    class="tab {{ $tabVariantClass }}"
                    @if($tabDisabled) disabled @endif
            >
                @if($tabIcon)<span>{{ $tabIcon }}</span>@endif
                {{ $tabLabel }}
            </button>
        @endforeach
    </div>

    {{-- Tab panels --}}
    <div class="mt-4">
        @foreach($tabs as $index => $tab)
            @php
                $tabId = $tab['id'] ?? $index;
                $tabContent = $tab['content'] ?? $tab['slot'] ?? null;
            @endphp
            <div x-show="active === '{{ $tabId }}'"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 translate-y-1"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 role="tabpanel"
                 :aria-hidden="active !== '{{ $tabId }}'"
                 class="tab-content {{ $loop->first ? '' : '' }}">
                {!! $tabContent !!}
            </div>
        @endforeach
    </div>

    {{-- Fallback for named slots --}}
    @if(empty($tabs) && !$slot->isEmpty())
        {{ $slot }}
    @endif
</div>
