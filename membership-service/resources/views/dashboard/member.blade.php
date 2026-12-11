@extends('layouts.app')

@section('title', __('Dashboard'))

@section('content')
@include('partials.chart-setup')

<h1 class="h2 mb-4">{{ __('Welcome, :name', ['name' => auth()->user()->name]) }}</h1>

<div class="row">
    @include('partials.stat', [
        'label' => __('My membership'),
        'value' => $membership ? __(ucfirst($membership->type)) : '-',
        'icon' => 'fa-id-card', 'color' => $membership && $membership->status == 'active' ? 'success' : 'danger',
    ])
    @include('partials.stat', ['label' => __('Days left'), 'value' => $daysLeft, 'icon' => 'fa-hourglass-half', 'color' => 'primary'])
    @include('partials.stat', [
        'label' => __('Visits this month'),
        'value' => $visits === null ? '-' : collect($visits)->filter(fn ($v) => str_starts_with($v['check_in'], now()->format('Y-m')))->count(),
        'icon' => 'fa-door-open', 'color' => 'info',
    ])
    @include('partials.stat', [
        'label' => __('I still have to pay'),
        'value' => $balance === null ? '-' : number_format($balance['totalPending']).' '.__('SAR'),
        'icon' => 'fa-clock', 'color' => 'warning',
    ])
</div>

@if ($membership)
    <p class="text-muted">
        {{ __('Membership') }}: {{ __(ucfirst($membership->type)) }},
        {{ $membership->start_date->format('Y-m-d') }} - {{ $membership->end_date->format('Y-m-d') }}
        @include('partials.status', ['status' => $membership->status])
    </p>
@endif

<div class="row">
    <div class="col-lg-6 mb-4">
        @if ($visits !== null)
            @include('partials.chart', [
                'id' => 'visitsChart', 'title' => __('My visits per week'),
                'labels' => array_keys($visitsPerWeek), 'values' => array_values($visitsPerWeek),
            ])
        @else
            <div class="alert alert-warning">{{ __('Attendance service is not available right now.') }}</div>
        @endif
    </div>
    <div class="col-lg-6 mb-4">
        <div class="card h-100">
            <div class="card-header"><i class="fas fa-dumbbell me-1" aria-hidden="true"></i>{{ __('My workout plan') }}</div>
            <div class="card-body">
                @if ($plan)
                    <h3 class="h5">{{ $plan['title'] }}</h3>
                    <p class="text-muted mb-2">{{ __('Trainer') }}: {{ $trainer->name ?? '-' }} | {{ __('Goal') }}: {{ $plan['goal'] }}</p>
                    <ul class="mb-0">
                        @foreach (explode("\n", $plan['exercises']) as $line)
                            <li>{{ $line }}</li>
                        @endforeach
                    </ul>
                @else
                    <p class="text-muted mb-0">{{ __('You don\'t have a workout plan yet.') }}</p>
                @endif
            </div>
        </div>
    </div>
</div>

@if ($balance)
    <div class="card mb-4">
        <div class="card-header"><i class="fas fa-wallet me-1" aria-hidden="true"></i>{{ __('My payments (from the Payments service through SOAP)') }}</div>
        <div class="card-body">
            {{ __('Total paid') }}: <strong>{{ number_format($balance['totalPaid']) }} {{ __('SAR') }}</strong> |
            {{ __('Pending') }}: <strong>{{ number_format($balance['totalPending']) }} {{ __('SAR') }}</strong> |
            {{ __('Number of payments') }}: <strong>{{ $balance['paymentsCount'] }}</strong>
            <a href="{{ route('payments.index') }}" class="ms-2">{{ __('View all') }}</a>
        </div>
    </div>
@endif
@endsection
