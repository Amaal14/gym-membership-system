@extends('layouts.app')

@section('title', __('Trainers'))

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h2 mb-0">{{ __('Trainers') }}</h1>
    <a href="{{ route('trainers.create') }}" class="btn btn-primary"><i class="fas fa-plus me-1" aria-hidden="true"></i>{{ __('Add Trainer') }}</a>
</div>

<div class="card mb-4">
    <div class="card-header"><i class="fas fa-user-tie me-1" aria-hidden="true"></i>{{ __('All trainers') }} ({{ $trainers->count() }})</div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle mb-0">
                <thead>
                    <tr><th>#</th><th>{{ __('Name') }}</th><th>{{ __('Email') }}</th><th>{{ __('Phone') }}</th><th><span class="visually-hidden">{{ __('Actions') }}</span></th></tr>
                </thead>
                <tbody>
                    @forelse ($trainers as $trainer)
                        <tr>
                            <td>{{ $trainer->user_id }}</td>
                            <td>{{ $trainer->name }}</td>
                            <td dir="ltr">{{ $trainer->email }}</td>
                            <td dir="ltr">{{ $trainer->phone }}</td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="{{ route('trainers.edit', $trainer->user_id) }}" class="btn btn-sm btn-outline-dark"><i class="fas fa-pen" aria-hidden="true"></i> {{ __('Edit') }}</a>
                                    @include('partials.delete', ['action' => route('trainers.destroy', $trainer->user_id), 'question' => __('Delete this trainer?'), 'name' => $trainer->name])
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-muted">{{ __('No trainers') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
