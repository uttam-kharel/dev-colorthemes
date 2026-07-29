@props([
    'ratio' => '1fr 1fr',
    'leftClass' => '',
    'rightClass' => '',
    'class' => '',
    'reverse' => false,
])
<div {{ $attributes->merge(['class' => 'layout-split ' . ($reverse ? 'sm:flex-row-reverse ' : '') . $class]) }}
     style="grid-template-columns: {{ $ratio }};">
    <div class="{{ $leftClass ?: 'flex items-center justify-center p-6 sm:p-12 bg-gradient-to-br from-primary/[0.05] to-transparent' }}">
        {{ $left ?? $slot }}
    </div>
    <div class="{{ $rightClass ?: 'flex items-center justify-center p-6 sm:p-12 bg-gradient-to-bl from-secondary/[0.05] to-transparent' }}">
        {{ $right ?? '' }}
    </div>
</div>
