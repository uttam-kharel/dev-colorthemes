@props([
    'id' => 'chart-' . uniqid(),
    'labels' => '[]',
    'data' => '[]',
    'colors' => '[]',
    'height' => '300px',
    'doughnut' => false,
    'showLegend' => true,
    'cutout' => '50%',
    'class' => '',
])

@php
    $parsedLabels = is_string($labels) ? json_decode($labels, true) : $labels;
    $parsedData = is_string($data) ? json_decode($data, true) : $data;
    $parsedColors = is_string($colors) ? json_decode($colors, true) : $colors;
    $defaultColors = ['#6366f1', '#22c55e', '#f59e0b', '#ef4444', '#8b5cf6', '#06b6d4', '#ec4899', '#14b8a6', '#f97316', '#84cc16'];
    $chartColors = count($parsedColors) > 0 ? $parsedColors : $defaultColors;
@endphp

<div {{ $attributes->merge(['class' => 'relative ' . $class]) }} style="height: {{ $height }}">
    <canvas id="{{ $id }}"></canvas>
</div>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        setTimeout(function() {
            const ctx = document.getElementById('{{ $id }}');
            if (!ctx) return;
            new Chart(ctx, {
                type: '{{ $doughnut ? "doughnut" : "pie" }}',
                data: {
                    labels: {{ Js::from($parsedLabels) }},
                    datasets: [{
                        data: {{ Js::from($parsedData) }},
                        backgroundColor: {{ Js::from($chartColors) }},
                        borderColor: 'rgba(255,255,255,0.3)',
                        borderWidth: 2,
                        hoverOffset: 8,
                    }]
                },
                options: {
                    responsive: true, maintainAspectRatio: false,
                    cutout: '{{ $doughnut ? $cutout : "0%" }}',
                    plugins: {
                        legend: {
                            display: {{ $showLegend ? 'true' : 'false' }},
                            position: 'bottom',
                            labels: { color: '#888', font: { size: 11 }, padding: 12, usePointStyle: true, pointStyle: 'circle' }
                        },
                        tooltip: {
                            backgroundColor: 'rgba(0,0,0,0.8)',
                            padding: 10,
                            cornerRadius: 6,
                            callbacks: {
                                label: function(ctx) {
                                    const total = ctx.dataset.data.reduce((a, b) => a + b, 0);
                                    const pct = ((ctx.parsed / total) * 100).toFixed(1);
                                    return ctx.label + ': ' + ctx.parsed + ' (' + pct + '%)';
                                }
                            }
                        }
                    },
                    animation: {
                        animateRotate: {{ $doughnut ? 'true' : 'true' }},
                        duration: 1000,
                        easing: 'easeOutQuart'
                    }
                }
            });
        }, 50);
    });
</script>