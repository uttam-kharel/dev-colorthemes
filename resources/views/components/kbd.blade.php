@props([
    'keys' => [],
    'class' => '',
])

<kbd {{ $attributes->merge(['class' => 'kbd ' . $class]) }}>
    @if(count($keys) > 0)
        @foreach($keys as $i => $key)
            <span>{{ $key }}</span>@if($i < count($keys) - 1)<span class="text-base-content/20 mx-0.5">+</span>@endif
        @endforeach
    @else
        {{ $slot }}
    @endif
</kbd>
