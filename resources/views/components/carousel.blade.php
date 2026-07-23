@props([
    'items' => [],
    'width' => '80%',
    'class' => '',
])

<div {{ $attributes->merge(['class' => 'carousel ' . $class]) }}>
    @forelse($items as $item)
        <div class="carousel-item" style="width: {{ $width }}">
            <div class="rounded-box border border-base-200 bg-base-100 p-6 w-full shadow-sm">
                @if(isset($item['image']))
                    <img src="{{ $item['image'] }}" alt="{{ $item['title'] ?? '' }}" class="w-full h-40 object-cover rounded-field mb-3">
                @endif
                @if(isset($item['title']))<h3 class="font-semibold text-sm">{{ $item['title'] }}</h3>@endif
                @if(isset($item['content']))<p class="text-xs text-base-content/60 mt-1">{{ $item['content'] }}</p>@endif
            </div>
        </div>
    @empty
        {{ $slot }}
    @endforelse
</div>
