@props([
    'class' => '',
    'variant' => 'card', // card, text, avatar, article, dashboard
    'count' => 1,
    'lines' => 3,
])
<div {{ $attributes->merge(['class' => 'space-y-4 animate-pulse ' . $class]) }}>
    @for($i = 0; $i < $count; $i++)
        @switch($variant)
            @case('avatar')
                <div class="flex gap-3 items-center">
                    <div class="w-10 h-10 rounded-full bg-base-300"></div>
                    <div class="flex-1 space-y-2">
                        <div class="h-3 bg-base-300 rounded w-1/3"></div>
                        <div class="h-2 bg-base-300 rounded w-1/2"></div>
                    </div>
                </div>
                @break
            @case('article')
                <div class="space-y-3 p-4 rounded-xl border border-base-200">
                    <div class="h-4 bg-base-300 rounded w-1/4"></div>
                    <div class="h-3 bg-base-300 rounded w-full"></div>
                    <div class="h-3 bg-base-300 rounded w-5/6"></div>
                    <div class="h-3 bg-base-300 rounded w-4/6"></div>
                    <div class="flex gap-2 mt-4">
                        <div class="h-6 bg-base-300 rounded w-16"></div>
                        <div class="h-6 bg-base-300 rounded w-16"></div>
                    </div>
                </div>
                @break
            @case('dashboard')
                <div class="space-y-4">
                    <div class="grid grid-cols-4 gap-3">
                        @for($j = 0; $j < 4; $j++)
                            <div class="h-20 rounded-lg bg-base-300"></div>
                        @endfor
                    </div>
                    <div class="h-40 rounded-lg bg-base-300"></div>
                    <div class="h-20 rounded-lg bg-base-300"></div>
                </div>
                @break
            @case('text')
            @default
                <div class="space-y-2">
                    @for($j = 0; $j < $lines; $j++)
                        <div class="h-3 bg-base-300 rounded" style="width: {{ rand(60, 100) }}%"></div>
                    @endfor
                </div>
        @endswitch
    @endfor
</div>
