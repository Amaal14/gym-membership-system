{{-- language switcher: shows the other language --}}
@if (app()->getLocale() == 'ar')
    <a class="nav-link" href="{{ route('language', 'en') }}" lang="en"><i class="fas fa-globe me-1" aria-hidden="true"></i>English</a>
@else
    <a class="nav-link" href="{{ route('language', 'ar') }}" lang="ar"><i class="fas fa-globe me-1" aria-hidden="true"></i>العربية</a>
@endif
