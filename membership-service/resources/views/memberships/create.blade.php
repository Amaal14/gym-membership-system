@extends('layouts.app')

@section('title', __('Add Membership'))

@section('content')
<h1 class="h2 mb-4">{{ __('Add Membership') }}</h1>

<div class="card col-lg-6">
    <form method="POST" action="{{ route('memberships.store') }}" class="card-body">
        @csrf
        @include('partials.membership-form', ['membership' => null])
        <button class="btn btn-primary">{{ __('Save') }}</button>
        <a href="{{ route('memberships.index') }}" class="btn btn-secondary">{{ __('Cancel') }}</a>
    </form>
</div>
@endsection
