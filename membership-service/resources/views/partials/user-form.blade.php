{{-- the same fields for adding and editing a member or a trainer. $person is null when adding --}}
<div class="mb-3">
    <label class="form-label" for="name">{{ __('Name') }}</label>
    <input name="name" id="name" class="form-control" value="{{ old('name', $person->name ?? '') }}" required>
</div>
<div class="mb-3">
    <label class="form-label" for="email">{{ __('Email') }}</label>
    <input type="email" name="email" id="email" class="form-control" value="{{ old('email', $person->email ?? '') }}" required dir="ltr">
</div>
<div class="mb-3">
    <label class="form-label" for="phone">{{ __('Phone') }}</label>
    <input name="phone" id="phone" class="form-control" value="{{ old('phone', $person->phone ?? '') }}" dir="ltr">
</div>
<div class="mb-3">
    <label class="form-label" for="password">{{ $person ? __('New password') : __('Password') }}</label>
    <input type="password" name="password" id="password" class="form-control" @if (! $person) required @endif aria-describedby="passwordHelp">
    <div id="passwordHelp" class="form-text">
        {{ $person ? __('Leave it empty to keep the old password.') : __('At least 8 characters.') }}
    </div>
</div>
