{{-- a colored badge with the word (the word is shown, so the color is not the only sign) --}}
@php
    $colors = ['active' => 'bg-success', 'paid' => 'bg-success', 'pending' => 'bg-warning text-dark',
               'expired' => 'bg-secondary', 'cancelled' => 'bg-danger'];
@endphp
<span class="badge {{ $colors[$status] ?? 'bg-secondary' }}">{{ __(ucfirst($status)) }}</span>
