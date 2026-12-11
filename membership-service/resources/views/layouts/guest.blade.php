@php $rtl = app()->getLocale() == 'ar'; @endphp
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ $rtl ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') - {{ __('Gym System') }}</title>
    <link href="{{ asset($rtl ? 'vendor/sb-admin/styles.rtl.css' : 'vendor/sb-admin/styles.css') }}" rel="stylesheet">
    <link href="{{ asset('vendor/fontawesome/css/all.min.css') }}" rel="stylesheet">
</head>
<body class="bg-dark">
<div id="layoutAuthentication">
    <div id="layoutAuthentication_content">
        <main id="main">
            <div class="container">
                <div class="d-flex justify-content-end pt-3">
                    <div class="navbar-dark">@include('partials.language')</div>
                </div>
                @yield('content')
            </div>
        </main>
    </div>
    <div id="layoutAuthentication_footer">
        <footer class="py-3 bg-light mt-auto">
            <div class="container-fluid px-4 small text-muted">{{ __('Gym Membership System') }} - CS383</div>
        </footer>
    </div>
</div>
</body>
</html>
