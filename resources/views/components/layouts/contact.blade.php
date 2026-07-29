@props([
    'class' => '',
    'infoClass' => '',
])
<div {{ $attributes->merge(['class' => 'layout-contact rounded-xl border border-base-200 bg-base-100 shadow-sm ' . $class]) }}
     x-data="{ submitted: false }">
    <div class="p-5 sm:p-6 space-y-4 border-r border-base-200">
        <h3 class="text-sm font-semibold">{{ $formTitle ?? 'Send us a message' }}</h3>
        {{ $form ?? $slot }}
    </div>
    <div class="p-5 sm:p-6 space-y-4 bg-base-200/30 {{ $infoClass }}">
        <h3 class="text-sm font-semibold">{{ $infoTitle ?? 'Contact Info' }}</h3>
        {{ $info ?? '' }}
    </div>
</div>
