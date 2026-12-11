@extends('layouts.app')

@section('title', __('Add Payment'))

@section('content')
<h1 class="h2 mb-4">{{ __('Add Payment') }}</h1>

<div class="card col-lg-6">
    <form method="POST" action="{{ route('payments.store') }}" class="card-body">
        @csrf
        @include('partials.payment-form', ['payment' => null])
        <button class="btn btn-primary">{{ __('Save') }}</button>
        <a href="{{ route('payments.index') }}" class="btn btn-secondary">{{ __('Cancel') }}</a>
    </form>
</div>
@endsection
