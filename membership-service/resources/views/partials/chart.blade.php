{{-- a bar chart card: $id, $title, $labels, $values, $horizontal (optional) --}}
<div class="card mb-4 h-100">
    <div class="card-header"><i class="fas fa-chart-bar me-1" aria-hidden="true"></i>{{ $title }}</div>
    <div class="card-body">
        <div style="height: 220px">
            <canvas id="{{ $id }}" role="img"
                    aria-label="{{ $title }}: {{ collect($labels)->zip($values)->map(fn ($p) => $p[0].' '.$p[1])->implode(', ') }}"></canvas>
        </div>
    </div>
</div>
@push('scripts')
<script>
    barChart(@json($id), @json(array_values((array) $labels)), @json(array_values((array) $values)), @json($horizontal ?? false));
</script>
@endpush
