@props([
    'on' => null,
    'off' => null,
    'effect' => 'rotate', // rotate, flip
    'checked' => false,
    'class' => '',
])

<label {{ $attributes->merge(['class' => 'swap swap-' . $effect . ' ' . $class]) }}>
    <input type="checkbox" {{ $checked ? 'checked' : '' }}>
    @if($off)<div class="swap-off">{{ $off }}</div>@endif
    @if($on)<div class="swap-on">{{ $on }}</div>@endif
    @if(!$on && !$off){{ $slot }}@endif
</label>
