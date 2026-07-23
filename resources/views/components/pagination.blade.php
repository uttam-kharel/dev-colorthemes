@props([
    'current' => 1,
    'total' => 1,
    'perPage' => 10,
    'url' => '?page=',
    'showPages' => 5,
    'class' => '',
])

@php
    $half = floor(($showPages - 1) / 2);
    $start = max(1, $current - $half);
    $end = min($total, $start + $showPages - 1);
    if ($end - $start + 1 < $showPages) {
        $start = max(1, $end - $showPages + 1);
    }
@endphp

<nav {{ $attributes->merge(['class' => 'pagination ' . $class]) }} aria-label="Pagination">
    {{-- Previous --}}
    <a href="{{ $current > 1 ? $url . ($current - 1) : '#' }}"
       class="page-item {{ $current <= 1 ? 'page-item-disabled' : '' }}"
       aria-label="Previous">
        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
    </a>

    {{-- Pages --}}
    @if($start > 1)
        <a href="{{ $url . '1' }}" class="page-item">1</a>
        @if($start > 2)
            <span class="page-item-disabled page-item">…</span>
        @endif
    @endif

    @for($i = $start; $i <= $end; $i++)
        <a href="{{ $url . $i }}"
           class="page-item {{ $i === $current ? 'active' : '' }}"
           aria-current="{{ $i === $current ? 'page' : '' }}">{{ $i }}</a>
    @endfor

    @if($end < $total)
        @if($end < $total - 1)
            <span class="page-item-disabled page-item">…</span>
        @endif
        <a href="{{ $url . $total }}" class="page-item">{{ $total }}</a>
    @endif

    {{-- Next --}}
    <a href="{{ $current < $total ? $url . ($current + 1) : '#' }}"
       class="page-item {{ $current >= $total ? 'page-item-disabled' : '' }}"
       aria-label="Next">
        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
    </a>
</nav>
