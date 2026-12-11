@extends('layouts.app')

@php $title = auth()->user()->role == 'member' ? __('My Visits') : __('Attendance'); @endphp
@section('title', $title)

@section('content')
<h1 class="h2 mb-4">{{ $title }}</h1>

@if (auth()->user()->role == 'admin')
    <div class="card mb-4">
        <div class="card-body">
            <form method="POST" action="{{ route('attendance.store') }}" class="row g-2 align-items-end">
                @csrf
                <div class="col-md-5">
                    <label class="form-label" for="member_id">{{ __('Member') }}</label>
                    <select name="member_id" id="member_id" class="form-select">
                        @foreach ($members as $member)
                            <option value="{{ $member->user_id }}">{{ $member->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-auto">
                    <button class="btn btn-primary"><i class="fas fa-door-open me-1" aria-hidden="true"></i>{{ __('Check In') }}</button>
                </div>
            </form>
        </div>
    </div>
@endif

@if ($records === null)
    <div class="alert alert-warning">{{ __('Attendance service is not available right now.') }}</div>
@else
    <div class="card mb-4">
        <div class="card-header"><i class="fas fa-calendar-check me-1" aria-hidden="true"></i>{{ __('Visits') }} ({{ count($records) }})</div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>{{ __('Member') }}</th><th>{{ __('Check in') }}</th><th>{{ __('Check out') }}</th>
                            @if (auth()->user()->role == 'admin')<th><span class="visually-hidden">{{ __('Actions') }}</span></th>@endif
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($records as $record)
                            <tr>
                                <td>{{ $names[$record['member_id']] ?? '-' }}</td>
                                <td>{{ $record['check_in'] }}</td>
                                <td>
                                    @if ($record['check_out'])
                                        {{ $record['check_out'] }}
                                    @else
                                        <span class="badge bg-success">{{ __('Still inside') }}</span>
                                    @endif
                                </td>
                                @if (auth()->user()->role == 'admin')
                                    <td>
                                        <div class="d-flex gap-1">
                                            @if (! $record['check_out'])
                                                <form method="POST" action="{{ route('attendance.checkout', $record['attendance_id']) }}">
                                                    @csrf
                                                    @method('PUT')
                                                    <button class="btn btn-sm btn-outline-primary"><i class="fas fa-door-closed" aria-hidden="true"></i> {{ __('Check Out') }}</button>
                                                </form>
                                            @endif
                                            <a href="{{ route('attendance.edit', $record['attendance_id']) }}" class="btn btn-sm btn-outline-dark"><i class="fas fa-pen" aria-hidden="true"></i> {{ __('Edit') }}</a>
                                            @include('partials.delete', ['action' => route('attendance.destroy', $record['attendance_id']), 'question' => __('Delete this visit?')])
                                        </div>
                                    </td>
                                @endif
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-muted">{{ __('No records') }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endif
@endsection
