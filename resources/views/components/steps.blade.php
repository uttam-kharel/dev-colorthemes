@props([
    'steps' => [],
    'current' => 1,
    'vertical' => false,
    'class' => '',
])

<div {{ $attributes->merge(['class' => 'steps ' . ($vertical ? 'steps-vertical flex-col' : '') . ' ' . $class]) }}>
    @forelse($steps as $index => $step)
        @php
            $stepNum = $index + 1;
            $isComplete = $stepNum < $current;
            $isCurrent = $stepNum === $current;
            $isUpcoming = $stepNum > $current;

            $stepClasses = 'step';
            if ($isComplete) $stepClasses .= ' step-success';
            if ($isCurrent) $stepClasses .= ' step-primary step-active';
        @endphp
        <div class="{{ $stepClasses }}" data-step="{{ $stepNum }}">
            <div class="step-label text-xs mt-2 {{ $isUpcoming ? 'text-base-content/40' : ($isCurrent ? 'text-primary font-medium' : 'text-base-content/70') }}">
                {{ $step['label'] ?? 'Step ' . $stepNum }}
            </div>
            @if(isset($step['description']))
                <div class="text-[10px] text-base-content/40">{{ $step['description'] }}</div>
            @endif
        </div>
    @empty
        {{ $slot }}
    @endforelse
</div>
