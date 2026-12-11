@extends(auth()->check() ? 'layouts.app' : 'layouts.guest')

@section('title', '403')

@section('content')
<div class="text-center my-5">
    <h1 class="display-1 fw-bold">403</h1>
    <p class="lead">{{ __('Sorry, your role is not allowed to open this page.') }}</p>
    <a href="{{ route('home') }}" class="btn btn-primary">{{ __('Back to the dashboard') }}</a>
</div>
@endsection
