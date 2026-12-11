@extends('layouts.app')

@section('title', __('Edit Workout Plan'))

@section('content')
<h1 class="h2 mb-4">{{ __('Edit Workout Plan') }}</h1>

<div class="card col-lg-6">
    <form method="POST" action="{{ route('workout-plans.update', $plan['plan_id']) }}" class="card-body">
        @csrf
        @method('PUT')
        @include('partials.plan-form')
        <button class="btn btn-primary">{{ __('Save') }}</button>
        <a href="{{ route('workout-plans.show', $plan['plan_id']) }}" class="btn btn-secondary">{{ __('Cancel') }}</a>
    </form>
</div>
@endsection
