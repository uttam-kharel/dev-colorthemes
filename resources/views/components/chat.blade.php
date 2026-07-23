@props([
    'position' => 'start', // start, end
    'avatar' => null,
    'name' => null,
    'time' => null,
    'message' => null,
    'footer' => null,
    'class' => '',
])

<div {{ $attributes->merge(['class' => 'chat chat-' . $position . ' ' . $class]) }}>
    @if($avatar || $name)
        <div class="chat-header flex items-center gap-2">
            @if($avatar)<span class="flex h-6 w-6 items-center justify-center rounded-full bg-primary/10 text-[8px] font-bold text-primary">{{ $avatar }}</span>@endif
            @if($name)<span>{{ $name }}</span>@endif
            @if($time)<span class="text-base-content/30">{{ $time }}</span>@endif
        </div>
    @endif
    <div class="chat-bubble">{{ $message ?? $slot }}</div>
    @if($footer !== null || $time)
        <div class="chat-footer">{{ $footer ?? '' }}</div>
    @endif
</div>
