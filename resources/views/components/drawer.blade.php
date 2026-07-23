@props([
    'side' => 'left', // left, right
    'id' => 'drawer-' . uniqid(),
    'class' => '',
])

@php $endClass = $side === 'right' ? 'drawer-end' : ''; @endphp

<div x-data="{ open: false }" {{ $attributes->merge(['class' => 'drawer ' . $endClass . ' ' . $class]) }}>
    <div class="drawer-content">
        {{ $slot }}
    </div>
    <div x-show="open" x-cloak
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         @click="open = false"
         class="drawer-overlay"></div>
    <div x-show="open" x-cloak
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="{{ $side === 'right' ? 'translate-x-full' : '-translate-x-full' }}"
         x-transition:enter-end="translate-x-0"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="translate-x-0"
         x-transition:leave-end="{{ $side === 'right' ? 'translate-x-full' : '-translate-x-full' }}"
         @keydown.escape.window="open = false"
         class="drawer-side">
        {{ $menu ?? '' }}
    </div>
</div>
