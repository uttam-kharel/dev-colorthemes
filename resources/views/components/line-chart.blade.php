@props([
    'id' => 'chart-' . uniqid(),
    'labels' => '[]',
    'datasets' => '[]',
    'height' => '300px',
    'smooth' => true,
    'fill' => false,
    'showLegend' => false,
    'showGrid' => true,
    'class' => '',
])

@php
    // Parse JSON strings to arrays
    $parsedLabels = is_string($labels) ? json_decode($labels, true) : $labels;
    $parsedDatasets = is_string($datasets) ? json_decode($datasets, true) : $datasets;
@endphp

<div {{ $attributes->merge(['class' => 'relative ' . $class]) }} style="height: {{ $height }}">
    <canvas id="{{ $id }}"></canvas>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        setTimeout(function() {
            const ctx = document.getElementById('{{ $id }}');
            if (!ctx) return;

            const datasets = {{ Js::from($parsedDatasets) }};
            const colors = ['#6366f1', '#22c55e', '#f59e0b', '#ef4444', '#8b5cf6', '#06b6d4', '#ec4899', '#14b8a6'];

            const processed = datasets.map((ds, i) => ({
                label: ds.label || 'Dataset ' + (i + 1),
                data: ds.data || [],
                borderColor: ds.color || colors[i % colors.length],
                backgroundColor: ds.fill ? (ds.color || colors[i % colors.length]) + '20' : 'transparent',
                borderWidth: ds.borderWidth || 2,
                pointRadius: ds.pointRadius || 3,
                pointHoverRadius: ds.pointHoverRadius || 5,
                tension: {{ $smooth ? '0.3' : '0' }},
                fill: {{ $fill ? 'true' : 'false' }},
                borderDash: ds.dashed ? [5, 5] : [],
            }));

            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: {{ Js::from($parsedLabels) }},
                    datasets: processed,
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: {{ $showLegend ? 'true' : 'false' }},
                            labels: { color: getComputedStyle(ctx).getPropertyValue('--color-base-content').trim() || '#666', font: { size: 11 } }
                        },
                        tooltip: {
                            backgroundColor: 'rgba(0,0,0,0.8)',
                            titleFont: { size: 12 },
                            bodyFont: { size: 11 },
                            padding: 10,
                            cornerRadius: 6,
                        }
                    },
                    scales: {
                        x: {
                            display: {{ $showGrid ? 'true' : 'false' }},
                            grid: { color: 'rgba(128,128,128,0.1)', display: {{ $showGrid ? 'true' : 'false' }} },
                            ticks: { color: 'rgba(128,128,128,0.5)', font: { size: 10 } }
                        },
                        y: {
                            display: {{ $showGrid ? 'true' : 'false' }},
                            grid: { color: 'rgba(128,128,128,0.1)', display: {{ $showGrid ? 'true' : 'false' }} },
                            ticks: { color: 'rgba(128,128,128,0.5)', font: { size: 10 }, callback: function(v) { return v; } },
                            beginAtZero: true,
                        }
                    },
                    interaction: {
                        intersect: false,
                        mode: 'index',
                    },
                    animation: {
                        duration: 1000,
                        easing: 'easeOutQuart',
                    }
                }
            });
        }, 50);
    });
</script>