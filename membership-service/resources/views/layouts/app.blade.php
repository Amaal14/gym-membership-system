@php $rtl = app()->getLocale() == 'ar'; @endphp
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ $rtl ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', __('Gym System')) - {{ __('Gym System') }}</title>
    {{-- SB Admin template (Bootstrap 5). The rtl file is the same design from right to left --}}
    <link href="{{ asset($rtl ? 'vendor/sb-admin/styles.rtl.css' : 'vendor/sb-admin/styles.css') }}" rel="stylesheet">
    <link href="{{ asset('vendor/fontawesome/css/all.min.css') }}" rel="stylesheet">
</head>
<body class="sb-nav-fixed">
<a href="#main" class="visually-hidden-focusable btn btn-light position-absolute m-2" style="z-index: 2000">{{ __('Skip to main content') }}</a>

<nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
    <a class="navbar-brand ps-3" href="{{ route('home') }}"><i class="fas fa-dumbbell me-2" aria-hidden="true"></i>{{ __('Gym System') }}</a>
    <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0" id="sidebarToggle" aria-label="{{ __('Show or hide the menu') }}">
        <i class="fas fa-bars" aria-hidden="true"></i>
    </button>

    <ul class="navbar-nav ms-auto me-3 me-lg-4 align-items-center">
        <li class="nav-item">
            @include('partials.language')
        </li>
        <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" id="userMenu" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="fas fa-user fa-fw" aria-hidden="true"></i>
                {{ auth()->user()->name }}
                <span class="badge bg-secondary">{{ __(ucfirst(auth()->user()->role)) }}</span>
            </a>
            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userMenu">
                <li><a class="dropdown-item" href="{{ route('profile.edit') }}">{{ __('My Profile') }}</a></li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="dropdown-item">{{ __('Logout') }}</button>
                    </form>
                </li>
            </ul>
        </li>
    </ul>
</nav>

<div id="layoutSidenav">
    <div id="layoutSidenav_nav">
        @include('partials.sidebar')
    </div>

    <div id="layoutSidenav_content">
        <main id="main" class="container-fluid px-4 py-4">
            @if (session('success'))
                <div class="alert alert-success" role="status">{{ session('success') }}</div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger" role="alert">{{ session('error') }}</div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger" role="alert">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>

        <footer class="py-3 bg-light mt-auto">
            <div class="container-fluid px-4 small text-muted">
                {{ __('Gym Membership System') }} - CS383
            </div>
        </footer>
    </div>
</div>

<script src="{{ asset('vendor/bootstrap/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('vendor/sb-admin/scripts.js') }}"></script>
@stack('scripts')
</body>
</html>
