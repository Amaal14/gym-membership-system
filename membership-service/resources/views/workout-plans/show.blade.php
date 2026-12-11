@extends('layouts.app')

@section('title', $plan['title'])

@section('content')
<h1 class="h2 mb-3">{{ $plan['title'] }}</h1>

<div class="card col-lg-8 mb-4">
    <div class="card-body">
        <dl class="row mb-0">
            <dt class="col-sm-3">{{ __('Member') }}</dt><dd class="col-sm-9">{{ $member->name ?? '-' }}</dd>
            <dt class="col-sm-3">{{ __('Trainer') }}</dt><dd class="col-sm-9">{{ $trainer->name ?? '-' }}</dd>
            <dt class="col-sm-3">{{ __('Start date') }}</dt><dd class="col-sm-9">{{ $plan['start_date'] }}</dd>
            <dt class="col-sm-3">{{ __('Goal') }}</dt><dd class="col-sm-9">{{ $plan['goal'] ?: '-' }}</dd>
        </dl>
    </div>
</div>

<div class="card col-lg-8 mb-4">
    <div class="card-header"><i class="fas fa-list me-1" aria-hidden="true"></i>{{ __('Exercises') }}</div>
    <div class="card-body">
        <ul class="mb-0">
            @foreach (explode("\n", $plan['exercises']) as $line)
                <li>{{ $line }}</li>
            @endforeach
        </ul>
    </div>
</div>

<div class="d-flex gap-2">
    <a href="{{ route('workout-plans.index') }}" class="btn btn-secondary">{{ __('Back') }}</a>

    @if (in_array(auth()->user()->role, ['admin', 'trainer']))
        <a href="{{ route('workout-plans.edit', $plan['plan_id']) }}" class="btn btn-primary"><i class="fas fa-pen me-1" aria-hidden="true"></i>{{ __('Edit') }}</a>
        <form method="POST" action="{{ route('workout-plans.destroy', $plan['plan_id']) }}" onsubmit="return confirm(@js(__('Delete this plan?')))">
            @csrf
            @method('DELETE')
            <button class="btn btn-danger"><i class="fas fa-trash me-1" aria-hidden="true"></i>{{ __('Delete') }}</button>
        </form>
    @endif
</div>
@endsection
