@extends(auth()->check() ? 'layouts.app' : 'layouts.guest')

@section('title', '404')

@section('content')
<div class="text-center my-5">
    <h1 class="display-1 fw-bold">404</h1>
    <p class="lead">{{ __('Sorry, this page was not found.') }}</p>
    <a href="{{ route('home') }}" class="btn btn-primary">{{ __('Back to the dashboard') }}</a>
</div>
@endsection
