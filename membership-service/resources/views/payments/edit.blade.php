@extends('layouts.app')

@section('title', __('Edit Payment'))

@section('content')
<h1 class="h2 mb-4">{{ __('Edit Payment') }}</h1>

<div class="card col-lg-6">
    <form method="POST" action="{{ route('payments.update', $payment['payment_id']) }}" class="card-body">
        @csrf
        @method('PUT')
        @include('partials.payment-form')
        <button class="btn btn-primary">{{ __('Save') }}</button>
        <a href="{{ route('payments.index') }}" class="btn btn-secondary">{{ __('Cancel') }}</a>
    </form>
</div>
@endsection
