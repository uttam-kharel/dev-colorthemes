@props([
    'columns' => 3,
    'featuredIndex' => 1,
    'class' => '',
    'billing' => 'monthly',
])
<div {{ $attributes->merge(['class' => 'layout-pricing-grid ' . $class]) }}
     x-data="{ billing: '{{ $billing }}' }"
     style="grid-template-columns: repeat({{ $columns }}, 1fr);">
    {{ $slot }}
    @if(isset($toggle))
        <div class="col-span-full flex justify-center gap-3 items-center mb-6">
            <span class="text-xs font-medium" :class="billing === 'monthly' ? 'text-base-content' : 'text-base-content/40'">Monthly</span>
            <button @click="billing = billing === 'monthly' ? 'yearly' : 'monthly'"
                    class="relative h-6 w-11 rounded-full transition-colors"
                    :class="billing === 'yearly' ? 'bg-primary' : 'bg-base-300'">
                <span class="absolute left-0.5 top-0.5 h-5 w-5 rounded-full bg-white shadow-sm transition-transform"
                      :class="billing === 'yearly' ? 'translate-x-5' : ''"></span>
            </button>
            <span class="text-xs font-medium" :class="billing === 'yearly' ? 'text-base-content' : 'text-base-content/40'">Yearly <span class="text-success">-20%</span></span>
        </div>
    @endif
</div>
