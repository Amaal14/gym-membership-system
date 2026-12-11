@extends('layouts.app')

@section('title', __('Dashboard'))

@section('content')
@include('partials.chart-setup')

<h1 class="h2 mb-4">{{ __('Welcome, :name', ['name' => auth()->user()->name]) }}</h1>

@if ($plans === null)
    <div class="alert alert-warning">{{ __('Training service is not available right now.') }}</div>
@else
    <div class="row">
        @include('partials.stat', ['label' => __('My workout plans'), 'value' => count($plans), 'icon' => 'fa-dumbbell', 'color' => 'primary'])
        @include('partials.stat', ['label' => __('My members'), 'value' => collect($plans)->pluck('member_id')->unique()->count(), 'icon' => 'fa-users', 'color' => 'info'])
        @include('partials.stat', ['label' => __('New plans this month'), 'value' => end($plansPerMonth), 'icon' => 'fa-plus', 'color' => 'success'])
        @if ($attendance)
            @include('partials.stat', ['label' => __('Inside the gym now'), 'value' => $attendance['inside_now'], 'icon' => 'fa-person-running', 'color' => 'warning'])
        @endif
    </div>

    <div class="row">
        <div class="col-lg-6 mb-4">
            @include('partials.chart', [
                'id' => 'plansChart', 'title' => __('My plans per month'),
                'labels' => array_keys($plansPerMonth), 'values' => array_values($plansPerMonth),
            ])
        </div>
        <div class="col-lg-6 mb-4">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="fas fa-list me-1" aria-hidden="true"></i>{{ __('My latest plans') }}</span>
                    <a href="{{ route('workout-plans.create') }}" class="btn btn-sm btn-primary">{{ __('New Plan') }}</a>
                </div>
                <div class="card-body p-0">
                    <table class="table table-sm mb-0">
                        <thead><tr><th>{{ __('Title') }}</th><th>{{ __('Member') }}</th><th>{{ __('Start') }}</th></tr></thead>
                        <tbody>
                            @forelse (collect($plans)->take(6) as $plan)
                                <tr>
                                    <td><a href="{{ route('workout-plans.show', $plan['plan_id']) }}">{{ $plan['title'] }}</a></td>
                                    <td>{{ $names[$plan['member_id']] ?? '-' }}</td>
                                    <td>{{ $plan['start_date'] }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="text-muted">{{ __('No plans') }}</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endif
@endsection
