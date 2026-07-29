@props([
    'steps' => [],
    'currentStep' => 1,
    'class' => '',
])
<div {{ $attributes->merge(['class' => $class]) }}
     x-data="{ currentStep: {{ $currentStep }}, steps: @json($steps) }">
    {{-- Progress Steps --}}
    <div class="flex items-center mb-6">
        <template x-for="(step, i) in steps" :key="i">
            <div class="flex items-center flex-1">
                <div class="flex items-center gap-2">
                    <div class="flex h-7 w-7 items-center justify-center rounded-full text-[11px] font-bold transition-colors"
                         :class="i + 1 <= currentStep ? 'bg-primary text-primary-content' : 'bg-base-300 text-base-content/40'">
                        <span x-text="i + 1"></span>
                    </div>
                    <span class="text-[11px] font-medium hidden sm:inline"
                          :class="i + 1 === currentStep ? 'text-base-content' : 'text-base-content/40'"
                          x-text="step.label"></span>
                </div>
                <div class="flex-1 h-px mx-3" :class="i + 1 < steps.length ? (i + 1 < currentStep ? 'bg-primary' : 'bg-base-200') : ''"></div>
            </div>
        </template>
    </div>
    {{-- Content --}}
    <div class="layout-wizard-content">
        {{ $slot }}
    </div>
    {{-- Navigation --}}
    <div class="layout-wizard-nav">
        <button @click="currentStep = Math.max(1, currentStep - 1)"
                x-show="currentStep > 1"
                class="rounded-field border border-base-300 px-4 py-2 text-xs font-medium text-base-content/70 hover:bg-base-200 transition-colors">
            ← Back
        </button>
        <button @click="currentStep = Math.min(steps.length, currentStep + 1)"
                x-show="currentStep < steps.length"
                class="rounded-field bg-primary px-4 py-2 text-xs font-medium text-primary-content hover:bg-primary/80 transition-colors">
            Next →
        </button>
        <button x-show="currentStep === steps.length"
                class="rounded-field bg-success px-4 py-2 text-xs font-medium text-success-content hover:bg-success/80 transition-colors">
            {{ $completeText ?? 'Complete ✓' }}
        </button>
    </div>
</div>
