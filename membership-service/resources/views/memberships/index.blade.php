@extends('layouts.app')

@php $title = auth()->user()->role == 'member' ? __('My Memberships') : __('Memberships'); @endphp
@section('title', $title)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h2 mb-0">{{ $title }}</h1>
    @if (auth()->user()->role == 'admin')
        <a href="{{ route('memberships.create') }}" class="btn btn-primary"><i class="fas fa-plus me-1" aria-hidden="true"></i>{{ __('Add Membership') }}</a>
    @endif
</div>

<div class="card mb-4">
    <div class="card-header"><i class="fas fa-id-card me-1" aria-hidden="true"></i>{{ $title }} ({{ $memberships->count() }})</div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>{{ __('Member') }}</th><th>{{ __('Type') }}</th><th>{{ __('Start') }}</th><th>{{ __('End') }}</th><th>{{ __('Status') }}</th>
                        @if (auth()->user()->role == 'admin')<th><span class="visually-hidden">{{ __('Actions') }}</span></th>@endif
                    </tr>
                </thead>
                <tbody>
                    @forelse ($memberships as $m)
                        <tr>
                            <td>{{ $m->user->name }}</td>
                            <td>{{ __(ucfirst($m->type)) }}</td>
                            <td>{{ $m->start_date->format('Y-m-d') }}</td>
                            <td>{{ $m->end_date->format('Y-m-d') }}</td>
                            <td>@include('partials.status', ['status' => $m->status])</td>
                            @if (auth()->user()->role == 'admin')
                                <td>
                                    <div class="d-flex gap-1">
                                        <a href="{{ route('memberships.edit', $m->membership_id) }}" class="btn btn-sm btn-outline-dark"><i class="fas fa-pen" aria-hidden="true"></i> {{ __('Edit') }}</a>
                                        @include('partials.delete', ['action' => route('memberships.destroy', $m->membership_id), 'question' => __('Delete this membership?'), 'name' => $m->user->name])
                                    </div>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-muted">{{ __('No memberships') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
