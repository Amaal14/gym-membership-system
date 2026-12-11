@extends('layouts.app')

@section('title', __('Add Trainer'))

@section('content')
<h1 class="h2 mb-4">{{ __('Add Trainer') }}</h1>

<div class="card col-lg-6">
    <form method="POST" action="{{ route('trainers.store') }}" class="card-body">
        @csrf
        @include('partials.user-form', ['person' => null])
        <button class="btn btn-primary">{{ __('Save') }}</button>
        <a href="{{ route('trainers.index') }}" class="btn btn-secondary">{{ __('Cancel') }}</a>
    </form>
</div>
@endsection
