@extends('layouts.app')

@section('title', __('My Profile'))

@section('content')
<h1 class="h2 mb-4">{{ __('My Profile') }}</h1>

<div class="card col-lg-6">
    <form method="POST" action="{{ route('profile.update') }}" class="card-body">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label class="form-label" for="name">{{ __('Name') }}</label>
            <input name="name" id="name" class="form-control" value="{{ old('name', $user->name) }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label" for="email">{{ __('Email') }}</label>
            <input id="email" class="form-control" value="{{ $user->email }}" disabled dir="ltr" aria-describedby="emailHelp">
            <div id="emailHelp" class="form-text">{{ __('Only the admin can change the email.') }}</div>
        </div>
        <div class="mb-3">
            <label class="form-label" for="phone">{{ __('Phone') }}</label>
            <input name="phone" id="phone" class="form-control" value="{{ old('phone', $user->phone) }}" dir="ltr">
        </div>
        <div class="mb-3">
            <label class="form-label" for="password">{{ __('New password') }}</label>
            <input type="password" name="password" id="password" class="form-control">
        </div>
        <div class="mb-3">
            <label class="form-label" for="password_confirmation">{{ __('Confirm new password') }}</label>
            <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" aria-describedby="passHelp">
            <div id="passHelp" class="form-text">{{ __('Leave the password empty to keep the old one.') }}</div>
        </div>
        <button class="btn btn-primary">{{ __('Save') }}</button>
    </form>
</div>
@endsection
