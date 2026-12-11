{{-- one number card: $label, $value, $icon, $color (primary, success, warning, danger, info) --}}
<div class="col-xl-3 col-md-6">
    <div class="card bg-{{ $color }} {{ $color == 'warning' ? 'text-dark' : 'text-white' }} mb-4">
        <div class="card-body d-flex justify-content-between align-items-center">
            <div>
                <div class="small">{{ $label }}</div>
                <div class="fs-3 fw-bold">{{ $value }}</div>
            </div>
            <i class="fas {{ $icon }} fa-2x opacity-50" aria-hidden="true"></i>
        </div>
    </div>
</div>
