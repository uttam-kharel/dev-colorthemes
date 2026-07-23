@props([
    'items' => [],
    'multiple' => false,
    'bordered' => true,
    'class' => '',
])

@php
    $borderedClass = $bordered ? 'border border-base-200 rounded-box' : 'divide-y divide-base-200';
@endphp

<div x-data="{ expanded: {{ $multiple ? '[]' : 'null' }} }"
     {{ $attributes->merge(['class' => 'bg-base-100 ' . $borderedClass . ' ' . $class]) }}>
    @forelse($items as $index => $item)
        @php
            $itemTitle = $item['title'] ?? $item['label'] ?? 'Item ' . ($index + 1);
            $itemContent = $item['content'] ?? '';
            $itemOpen = $item['open'] ?? false;
            $itemId = $item['id'] ?? $index;
        @endphp
        <div x-data="{
            {{ $multiple ? 'isOpen: ' . ($itemOpen ? 'true' : 'false') . '' : '' }}
        }" class="accordion-item {{ !$bordered ? 'border-b border-base-200 last:border-b-0' : '' }}">
            <button @click="{{ $multiple
                ? 'isOpen = !isOpen'
                : 'expanded = expanded === ' . $itemId . ' ? null : ' . $itemId . ''
            }}"
                    class="flex w-full items-center justify-between px-5 py-4 text-left text-sm font-medium transition-colors hover:bg-base-200/50"
                    :aria-expanded="{{ $multiple ? 'isOpen' : 'expanded === ' . $itemId }}">
                <span>{{ $itemTitle }}</span>
                <span class="text-base-content/30 text-xs transition-transform duration-200"
                      x-bind:class="{ 'rotate-180': {{ $multiple ? 'isOpen' : 'expanded === ' . $itemId }} }">▼</span>
            </button>
            <div x-show="{{ $multiple ? 'isOpen' : 'expanded === ' . $itemId }}"
                 x-collapse
                 x-cloak>
                <div class="px-5 pb-4 text-xs text-base-content/70 leading-relaxed">
                    {!! $itemContent !!}
                </div>
            </div>
        </div>
    @empty
        {{ $slot }}
    @endforelse
</div>
