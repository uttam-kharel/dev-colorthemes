@props([
    'id' => 'chart-' . uniqid(),
    'labels' => '[]',
    'datasets' => '[]',
    'height' => '300px',
    'showLegend' => false,
    'class' => '',
])

@php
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
            const colors = ['#6366f1', '#22c55e', '#f59e0b', '#ef4444', '#8b5cf6', '#06b6d4', '#ec4899'];
            const processed = datasets.map((ds, i) => ({
                label: ds.label || 'Dataset ' + (i + 1),
                data: ds.data || [],
                borderColor: ds.color || colors[i % colors.length],
                backgroundColor: (ds.color || colors[i % colors.length]) + '20',
                borderWidth: 2,
                pointRadius: 3,
                pointBackgroundColor: ds.color || colors[i % colors.length],
            }));
            new Chart(ctx, {
                type: 'radar',
                data: { labels: {{ Js::from($parsedLabels) }}, datasets: processed },
                options: {
                    responsive: true, maintainAspectRatio: false,
                    plugins: {
                        legend: { display: {{ $showLegend ? 'true' : 'false' }}, labels: { color: '#888', font: { size: 11 } } },
                        tooltip: { backgroundColor: 'rgba(0,0,0,0.8)', padding: 10, cornerRadius: 6 }
                    },
                    scales: {
                        r: {
                            angleLines: { color: 'rgba(128,128,128,0.15)' },
                            grid: { color: 'rgba(128,128,128,0.15)' },
                            pointLabels: { color: '#888', font: { size: 10 } },
                            ticks: { color: '#888', backdropColor: 'transparent', font: { size: 9 } },
                            beginAtZero: true,
                        }
                    },
                    animation: { duration: 800, easing: 'easeOutQuart' }
                }
            });
        }, 50);
    });
</script>