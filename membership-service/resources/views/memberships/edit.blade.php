@extends('layouts.app')

@section('title', __('Edit Membership'))

@section('content')
<h1 class="h2 mb-4">{{ __('Edit Membership') }}</h1>

<div class="card col-lg-6">
    <form method="POST" action="{{ route('memberships.update', $membership->membership_id) }}" class="card-body">
        @csrf
        @method('PUT')
        @include('partials.membership-form')
        <button class="btn btn-primary">{{ __('Save') }}</button>
        <a href="{{ route('memberships.index') }}" class="btn btn-secondary">{{ __('Cancel') }}</a>
    </form>
</div>
@endsection
