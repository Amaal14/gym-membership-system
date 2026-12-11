@extends('layouts.app')

@section('title', __('New Workout Plan'))

@section('content')
<h1 class="h2 mb-4">{{ __('New Workout Plan') }}</h1>

<div class="card col-lg-6">
    <form method="POST" action="{{ route('workout-plans.store') }}" class="card-body">
        @csrf
        @include('partials.plan-form', ['plan' => null])
        <button class="btn btn-primary">{{ __('Save') }}</button>
        <a href="{{ route('workout-plans.index') }}" class="btn btn-secondary">{{ __('Cancel') }}</a>
    </form>
</div>
@endsection
