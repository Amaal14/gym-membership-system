@extends('layouts.app')

@section('title', __('Edit Trainer'))

@section('content')
<h1 class="h2 mb-4">{{ __('Edit Trainer') }}</h1>

<div class="card col-lg-6">
    <form method="POST" action="{{ route('trainers.update', $trainer->user_id) }}" class="card-body">
        @csrf
        @method('PUT')
        @include('partials.user-form', ['person' => $trainer])
        <button class="btn btn-primary">{{ __('Save') }}</button>
        <a href="{{ route('trainers.index') }}" class="btn btn-secondary">{{ __('Cancel') }}</a>
    </form>
</div>
@endsection
