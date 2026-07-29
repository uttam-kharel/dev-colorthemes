@props([
    'columns' => 'auto',
    'minWidth' => '16rem',
    'gap' => '1.5rem',
    'class' => '',
])
<div {{ $attributes->merge(['class' => 'layout-card-grid ' . $class]) }}
     style="--min-width: {{ $minWidth }}; --gap: {{ $gap }}; grid-template-columns: repeat(auto-fill, minmax(var(--min-width), 1fr)); gap: var(--gap);"
     x-data="{ showMore: false }">
    {{ $slot }}
    @if(isset($more))
        <template x-if="showMore">
            {{ $more }}
        </template>
        @if(isset($toggle))
            <div class="col-span-full text-center mt-4">
                <button @click="showMore = !showMore"
                        class="text-xs text-primary/60 hover:text-primary transition-colors"
                        x-text="showMore ? 'Show Less ↑' : 'Show More ↓'">
                </button>
            </div>
        @endif
    @endif
</div>
