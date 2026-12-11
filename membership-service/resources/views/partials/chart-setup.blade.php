{{-- Chart.js and one function for all the bar charts (one series, one color, tooltip on hover) --}}
@push('scripts')
<script src="{{ asset('vendor/chartjs/chart.umd.min.js') }}"></script>
<script>
    function barChart(id, labels, values, horizontal) {
        new Chart(document.getElementById(id), {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{ data: values, backgroundColor: '#257de0', borderRadius: 4, maxBarThickness: 32 }]
            },
            options: {
                indexAxis: horizontal ? 'y' : 'x',
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    x: { grid: { display: horizontal }, ticks: { precision: 0 }, beginAtZero: true, reverse: document.dir === 'rtl' },
                    y: { grid: { display: !horizontal }, ticks: { precision: 0 }, beginAtZero: true, position: document.dir === 'rtl' ? 'right' : 'left' }
                }
            }
        });
    }
</script>
@endpush
