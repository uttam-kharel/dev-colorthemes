@props([
    'items' => [],
    'class' => '',
])

<div {{ $attributes->merge(['class' => 'timeline ' . $class]) }}>
    @forelse($items as $index => $item)
        <div class="timeline-item">
            <div class="timeline-marker">
                <div class="timeline-dot" style="background: {{ $item['color'] ?? 'var(--color-primary)' }}"></div>
                @if(!$loop->last)
                    <div class="timeline-line"></div>
                @endif
            </div>
            <div class="timeline-content">
                <div class="flex items-center gap-2">
                    <p class="text-sm font-medium">{{ $item['title'] ?? '' }}</p>
                    @if(isset($item['badge']))
                        <span class="badge badge-{{ $item['badgeColor'] ?? 'primary' }} badge-xs">{{ $item['badge'] }}</span>
                    @endif
                </div>
                @if(isset($item['time']))
                    <p class="text-xs text-base-content/50 mt-0.5">{{ $item['time'] }}</p>
                @endif
                @if(isset($item['description']))
                    <p class="text-xs text-base-content/60 mt-1">{{ $item['description'] }}</p>
                @endif
                @if(isset($item['content']))
                    <div class="mt-1 text-xs text-base-content/60">{{ $item['content'] }}</div>
                @endif
            </div>
        </div>
    @empty
        {{ $slot }}
    @endforelse
</div>
