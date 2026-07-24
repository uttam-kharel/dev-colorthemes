@props([
    'id' => 'chart-' . uniqid(),
    'labels' => '[]',
    'datasets' => '[]',
    'height' => '300px',
    'horizontal' => false,
    'stacked' => false,
    'showLegend' => false,
    'showGrid' => true,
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
            const colors = ['#6366f1', '#22c55e', '#f59e0b', '#ef4444', '#8b5cf6', '#06b6d4', '#ec4899', '#14b8a6'];
            const processed = datasets.map((ds, i) => ({
                label: ds.label || 'Dataset ' + (i + 1),
                data: ds.data || [],
                backgroundColor: ds.color || colors[i % colors.length],
                borderColor: (ds.color || colors[i % colors.length]) + 'cc',
                borderWidth: 1,
                borderRadius: ds.borderRadius || 4,
                borderSkipped: false,
            }));
            new Chart(ctx, {
                type: '{{ $horizontal ? "bar" : "bar" }}',
                data: { labels: {{ Js::from($parsedLabels) }}, datasets: processed },
                options: {
                    responsive: true, maintainAspectRatio: false,
                    indexAxis: '{{ $horizontal ? "y" : "x" }}',
                    plugins: {
                        legend: { display: {{ $showLegend ? 'true' : 'false' }}, labels: { color: '#888', font: { size: 11 } } },
                        tooltip: { backgroundColor: 'rgba(0,0,0,0.8)', padding: 10, cornerRadius: 6 }
                    },
                    scales: {
                        x: { stacked: {{ $stacked ? 'true' : 'false' }}, grid: { color: 'rgba(128,128,128,0.1)', display: {{ $showGrid ? 'true' : 'false' }} }, ticks: { color: '#888', font: { size: 10 } } },
                        y: { stacked: {{ $stacked ? 'true' : 'false' }}, grid: { color: 'rgba(128,128,128,0.1)', display: {{ $showGrid ? 'true' : 'false' }} }, ticks: { color: '#888', font: { size: 10 } }, beginAtZero: true }
                    },
                    animation: { duration: 800, easing: 'easeOutQuart' }
                }
            });
        }, 50);
    });
</script>