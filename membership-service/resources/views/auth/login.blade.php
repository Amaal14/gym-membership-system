@extends('layouts.guest')

@section('title', __('Login'))

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-5">
        <div class="card shadow-lg border-0 rounded-lg mt-4">
            <div class="card-header text-center">
                <h1 class="h3 font-weight-light my-4"><i class="fas fa-dumbbell me-2" aria-hidden="true"></i>{{ __('Gym System') }}</h1>
            </div>
            <div class="card-body">
                @if ($errors->any())
                    <div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    <div class="form-floating mb-3">
                        <input class="form-control" id="email" name="email" type="email" placeholder="name@example.com" value="{{ old('email') }}" required autofocus>
                        <label for="email">{{ __('Email') }}</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input class="form-control" id="password" name="password" type="password" placeholder="{{ __('Password') }}" required>
                        <label for="password">{{ __('Password') }}</label>
                    </div>
                    <div class="d-grid mt-4">
                        <button class="btn btn-primary">{{ __('Login') }}</button>
                    </div>
                </form>
            </div>
            <div class="card-footer text-center py-3 small text-muted">
                {{ __('Accounts are created by the admin.') }}
            </div>
        </div>
    </div>
</div>
@endsection
