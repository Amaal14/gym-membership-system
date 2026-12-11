@extends('layouts.app')

@section('title', __('Dashboard'))

@section('content')
@include('partials.chart-setup')

<h1 class="h2 mb-4">{{ __('Dashboard') }}</h1>

{{-- Membership Service (our own database) --}}
<h2 class="h5 text-muted">{{ __('Memberships') }}</h2>
<div class="row">
    @include('partials.stat', ['label' => __('Members'), 'value' => $membership['members'], 'icon' => 'fa-users', 'color' => 'primary'])
    @include('partials.stat', ['label' => __('Trainers'), 'value' => $membership['trainers'], 'icon' => 'fa-user-tie', 'color' => 'info'])
    @include('partials.stat', ['label' => __('Active memberships'), 'value' => $membership['active'], 'icon' => 'fa-id-card', 'color' => 'success'])
    @include('partials.stat', ['label' => __('Expired memberships'), 'value' => $membership['expired'], 'icon' => 'fa-hourglass-end', 'color' => 'danger'])
</div>
<div class="row mb-2">
    <div class="col-lg-6 mb-4">
        @include('partials.chart', [
            'id' => 'typeChart', 'title' => __('Memberships by type'), 'horizontal' => true,
            'labels' => $membership['by_type']->keys()->map(fn ($t) => __(ucfirst($t)))->all(),
            'values' => $membership['by_type']->values()->all(),
        ])
    </div>
    <div class="col-lg-6 mb-4">
        <div class="card h-100">
            <div class="card-header"><i class="fas fa-hourglass-half me-1" aria-hidden="true"></i>{{ __('Memberships ending in the next 14 days') }}</div>
            <div class="card-body p-0">
                <table class="table table-sm mb-0">
                    <thead><tr><th>{{ __('Member') }}</th><th>{{ __('Type') }}</th><th>{{ __('End') }}</th></tr></thead>
                    <tbody>
                        @forelse ($endingSoon as $m)
                            <tr><td>{{ $m->user->name }}</td><td>{{ __(ucfirst($m->type)) }}</td><td>{{ $m->end_date->format('Y-m-d') }}</td></tr>
                        @empty
                            <tr><td colspan="3" class="text-muted">{{ __('No memberships') }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- Payments & Reports Service --}}
<h2 class="h5 text-muted">{{ __('Payments') }}</h2>
@if ($payments)
    <div class="row">
        @include('partials.stat', ['label' => __('Total paid'), 'value' => number_format($payments['total_paid']).' '.__('SAR'), 'icon' => 'fa-coins', 'color' => 'success'])
        @include('partials.stat', ['label' => __('Paid this month'), 'value' => number_format($payments['paid_this_month']).' '.__('SAR'), 'icon' => 'fa-calendar', 'color' => 'primary'])
        @include('partials.stat', ['label' => __('Pending'), 'value' => number_format($payments['total_pending']).' '.__('SAR'), 'icon' => 'fa-clock', 'color' => 'warning'])
        @include('partials.stat', ['label' => __('Number of payments'), 'value' => $payments['payments_count'], 'icon' => 'fa-receipt', 'color' => 'info'])
    </div>
    <div class="row mb-2">
        <div class="col-lg-6 mb-4">
            @include('partials.chart', [
                'id' => 'paymentsChart', 'title' => __('Paid amount per month (SAR)'),
                'labels' => array_keys($payments['paid_by_month']), 'values' => array_values($payments['paid_by_month']),
            ])
        </div>
        <div class="col-lg-6 mb-4">
            <div class="card h-100">
                <div class="card-header"><i class="fas fa-receipt me-1" aria-hidden="true"></i>{{ __('Latest payments') }}</div>
                <div class="card-body p-0">
                    <table class="table table-sm mb-0">
                        <thead><tr><th>{{ __('Member') }}</th><th>{{ __('Amount') }}</th><th>{{ __('Date') }}</th><th>{{ __('Status') }}</th></tr></thead>
                        <tbody>
                            @foreach ($latestPayments as $payment)
                                <tr>
                                    <td>{{ $names[$payment['member_id']] ?? '-' }}</td>
                                    <td>{{ number_format($payment['amount']) }} {{ __('SAR') }}</td>
                                    <td>{{ $payment['payment_date'] }}</td>
                                    <td>@include('partials.status', ['status' => $payment['status']])</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@else
    <div class="alert alert-warning">{{ __('Payments service is not available right now.') }}</div>
@endif

{{-- Attendance Service --}}
<h2 class="h5 text-muted">{{ __('Attendance') }}</h2>
@if ($attendance)
    <div class="row">
        @include('partials.stat', ['label' => __('Visits today'), 'value' => $attendance['visits_today'], 'icon' => 'fa-door-open', 'color' => 'primary'])
        @include('partials.stat', ['label' => __('Inside the gym now'), 'value' => $attendance['inside_now'], 'icon' => 'fa-person-running', 'color' => 'success'])
        @include('partials.stat', ['label' => __('Visits in the last 7 days'), 'value' => $attendance['visits_this_week'], 'icon' => 'fa-calendar-week', 'color' => 'info'])
    </div>
    <div class="row mb-2">
        <div class="col-lg-6 mb-4">
            @include('partials.chart', [
                'id' => 'attendanceChart', 'title' => __('Visits per day'),
                'labels' => array_map(fn ($d) => substr($d, 5), array_keys($attendance['visits_last_7_days'])),
                'values' => array_values($attendance['visits_last_7_days']),
            ])
        </div>
    </div>
@else
    <div class="alert alert-warning">{{ __('Attendance service is not available right now.') }}</div>
@endif

{{-- Training Service --}}
<h2 class="h5 text-muted">{{ __('Training') }}</h2>
@if ($training)
    <div class="row">
        @include('partials.stat', ['label' => __('Workout plans'), 'value' => $training['total_plans'], 'icon' => 'fa-dumbbell', 'color' => 'primary'])
        @include('partials.stat', ['label' => __('New plans this month'), 'value' => $training['plans_this_month'], 'icon' => 'fa-plus', 'color' => 'success'])
    </div>
    <div class="row mb-2">
        <div class="col-lg-6 mb-4">
            @include('partials.chart', [
                'id' => 'trainingChart', 'title' => __('Plans per trainer'), 'horizontal' => true,
                'labels' => collect($training['plans_per_trainer'])->keys()->map(fn ($id) => $names[$id] ?? '-')->all(),
                'values' => array_values($training['plans_per_trainer']),
            ])
        </div>
    </div>
@else
    <div class="alert alert-warning">{{ __('Training service is not available right now.') }}</div>
@endif
@endsection
