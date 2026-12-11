@php
    $role = auth()->user()->role;

    // [route name, text, icon, roles that can see it]
    $links = [
        ['home', 'Dashboard', 'fa-tachometer-alt', ['admin', 'trainer', 'member']],
        ['members.index', 'Members', 'fa-users', ['admin', 'trainer']],
        ['trainers.index', 'Trainers', 'fa-user-tie', ['admin']],
        ['memberships.index', 'Memberships', 'fa-id-card', ['admin', 'member']],
        ['workout-plans.index', 'Workout Plans', 'fa-dumbbell', ['admin', 'trainer', 'member']],
        ['attendance.index', 'Attendance', 'fa-calendar-check', ['admin', 'trainer', 'member']],
        ['payments.index', 'Payments', 'fa-money-bill-wave', ['admin', 'member']],
        ['monitor', 'API Monitor', 'fa-network-wired', ['admin']],
    ];
@endphp

<nav class="sb-sidenav accordion sb-sidenav-dark" aria-label="{{ __('Main menu') }}">
    <div class="sb-sidenav-menu">
        <div class="nav">
            <div class="sb-sidenav-menu-heading">{{ __('Menu') }}</div>
            @foreach ($links as [$name, $text, $icon, $roles])
                @if (in_array($role, $roles))
                    @php $active = request()->routeIs(str_replace('.index', '', $name).'*'); @endphp
                    <a class="nav-link {{ $active ? 'active' : '' }}" href="{{ route($name) }}" @if ($active) aria-current="page" @endif>
                        <div class="sb-nav-link-icon"><i class="fas {{ $icon }}" aria-hidden="true"></i></div>
                        {{ __($text) }}
                    </a>
                @endif
            @endforeach
        </div>
    </div>
    <div class="sb-sidenav-footer">
        <div class="small">{{ __('Logged in as') }}:</div>
        {{ __(ucfirst($role)) }}
    </div>
</nav>
