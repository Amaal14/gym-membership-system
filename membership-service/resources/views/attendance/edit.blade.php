@extends('layouts.app')

@section('title', __('Edit Visit'))

@section('content')
<h1 class="h2 mb-2">{{ __('Edit Visit') }}</h1>
<p class="mb-4">{{ __('Member') }}: <strong>{{ $member->name ?? '-' }}</strong></p>

<div class="card col-lg-6">
    <form method="POST" action="{{ route('attendance.update', $record['attendance_id']) }}" class="card-body">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label class="form-label" for="check_in">{{ __('Check in') }}</label>
            <input type="datetime-local" name="check_in" id="check_in" class="form-control" required
                   value="{{ old('check_in', str_replace(' ', 'T', substr($record['check_in'], 0, 16))) }}">
        </div>
        <div class="mb-3">
            <label class="form-label" for="check_out">{{ __('Check out') }}</label>
            <input type="datetime-local" name="check_out" id="check_out" class="form-control" aria-describedby="outHelp"
                   value="{{ old('check_out', $record['check_out'] ? str_replace(' ', 'T', substr($record['check_out'], 0, 16)) : '') }}">
            <div id="outHelp" class="form-text">{{ __('Leave it empty if the member is still inside.') }}</div>
        </div>
        <button class="btn btn-primary">{{ __('Save') }}</button>
        <a href="{{ route('attendance.index') }}" class="btn btn-secondary">{{ __('Cancel') }}</a>
    </form>
</div>
@endsection
