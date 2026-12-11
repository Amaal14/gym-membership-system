@extends('layouts.app')

@section('title', __('Members'))

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h2 mb-0">{{ __('Members') }}</h1>
    @if (auth()->user()->role == 'admin')
        <a href="{{ route('members.create') }}" class="btn btn-primary"><i class="fas fa-plus me-1" aria-hidden="true"></i>{{ __('Add Member') }}</a>
    @endif
</div>

<div class="card mb-4">
    <div class="card-header"><i class="fas fa-users me-1" aria-hidden="true"></i>{{ __('All members') }} ({{ $members->count() }})</div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>#</th><th>{{ __('Name') }}</th><th>{{ __('Email') }}</th><th>{{ __('Phone') }}</th><th>{{ __('Membership') }}</th>
                        @if (auth()->user()->role == 'admin')<th><span class="visually-hidden">{{ __('Actions') }}</span></th>@endif
                    </tr>
                </thead>
                <tbody>
                    @foreach ($members as $member)
                        @php $last = $member->memberships->sortByDesc('end_date')->first(); @endphp
                        <tr>
                            <td>{{ $member->user_id }}</td>
                            <td>{{ $member->name }}</td>
                            <td dir="ltr">{{ $member->email }}</td>
                            <td dir="ltr">{{ $member->phone }}</td>
                            <td>
                                @if ($last)
                                    {{ __(ucfirst($last->type)) }} @include('partials.status', ['status' => $last->status])
                                @else
                                    -
                                @endif
                            </td>
                            @if (auth()->user()->role == 'admin')
                                <td>
                                    <div class="d-flex gap-1">
                                        <a href="{{ route('members.edit', $member->user_id) }}" class="btn btn-sm btn-outline-dark"><i class="fas fa-pen" aria-hidden="true"></i> {{ __('Edit') }}</a>
                                        @include('partials.delete', ['action' => route('members.destroy', $member->user_id), 'question' => __('Delete this member?'), 'name' => $member->name])
                                    </div>
                                </td>
                            @endif
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
