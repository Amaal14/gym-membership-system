@extends('layouts.app')

@section('title', __('Workout Plans'))

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h2 mb-0">{{ __('Workout Plans') }}</h1>
    @if (in_array(auth()->user()->role, ['admin', 'trainer']))
        <a href="{{ route('workout-plans.create') }}" class="btn btn-primary"><i class="fas fa-plus me-1" aria-hidden="true"></i>{{ __('New Plan') }}</a>
    @endif
</div>

@if ($plans === null)
    <div class="alert alert-warning">{{ __('Training service is not available right now.') }}</div>
@else
    <div class="card mb-4">
        <div class="card-header"><i class="fas fa-dumbbell me-1" aria-hidden="true"></i>{{ __('Workout Plans') }} ({{ count($plans) }})</div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle mb-0">
                    <thead>
                        <tr><th>{{ __('Title') }}</th><th>{{ __('Member') }}</th><th>{{ __('Trainer') }}</th><th>{{ __('Start') }}</th><th><span class="visually-hidden">{{ __('Actions') }}</span></th></tr>
                    </thead>
                    <tbody>
                        @forelse ($plans as $plan)
                            <tr>
                                <td>{{ $plan['title'] }}</td>
                                <td>{{ $names[$plan['member_id']] ?? '-' }}</td>
                                <td>{{ $names[$plan['trainer_id']] ?? '-' }}</td>
                                <td>{{ $plan['start_date'] }}</td>
                                <td>
                                    <div class="d-flex gap-1">
                                        <a href="{{ route('workout-plans.show', $plan['plan_id']) }}" class="btn btn-sm btn-outline-primary"><i class="fas fa-eye" aria-hidden="true"></i> {{ __('View') }}</a>
                                        {{-- the admin can edit all plans, a trainer only her own plans --}}
                                        @if (auth()->user()->role == 'admin' || (auth()->user()->role == 'trainer' && $plan['trainer_id'] == auth()->id()))
                                            <a href="{{ route('workout-plans.edit', $plan['plan_id']) }}" class="btn btn-sm btn-outline-dark"><i class="fas fa-pen" aria-hidden="true"></i> {{ __('Edit') }}</a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-muted">{{ __('No plans') }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endif
@endsection
