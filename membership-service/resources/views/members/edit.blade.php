@extends('layouts.app')

@section('title', __('Edit Member'))

@section('content')
<h1 class="h2 mb-4">{{ __('Edit Member') }}</h1>

<div class="card col-lg-6">
    <form method="POST" action="{{ route('members.update', $member->user_id) }}" class="card-body">
        @csrf
        @method('PUT')
        @include('partials.user-form', ['person' => $member])
        <button class="btn btn-primary">{{ __('Save') }}</button>
        <a href="{{ route('members.index') }}" class="btn btn-secondary">{{ __('Cancel') }}</a>
    </form>
</div>
@endsection
