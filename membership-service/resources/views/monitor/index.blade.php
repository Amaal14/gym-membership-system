@extends('layouts.app')

@section('title', __('API Monitor'))

@section('content')
<h1 class="h2 mb-4">{{ __('API Monitor') }}</h1>

<div class="row">
    @foreach ($services as $name => $service)
        <div class="col-md-4 mb-4">
            <div class="card h-100 border-{{ $service['health'] ? 'success' : 'danger' }}">
                <div class="card-body">
                    <h2 class="h5">{{ __(ucfirst($name).' Service') }}</h2>
                    <div class="small text-muted mb-2"><code>{{ $service['url'] }}</code></div>
                    @if ($service['health'])
                        <span class="badge bg-success"><i class="fas fa-check me-1" aria-hidden="true"></i>{{ __('Online') }}</span>
                    @else
                        <span class="badge bg-danger"><i class="fas fa-times me-1" aria-hidden="true"></i>{{ __('Offline') }}</span>
                    @endif
                </div>
            </div>
        </div>
    @endforeach
</div>

<div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="fas fa-exchange-alt me-1" aria-hidden="true"></i>{{ __('Requests sent from the Membership service') }}</span>
        <a href="{{ route('monitor') }}" class="btn btn-sm btn-outline-secondary">{{ __('Refresh') }}</a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-sm align-middle mb-0">
                <thead>
                    <tr><th>{{ __('Time') }}</th><th>{{ __('Method') }}</th><th>{{ __('URL') }}</th><th>{{ __('Status') }}</th><th>{{ __('Time (ms)') }}</th><th>{{ __('Data') }}</th></tr>
                </thead>
                <tbody>
                    @forelse ($logs as $log)
                        <tr>
                            <td class="text-nowrap">{{ $log->created_at->format('H:i:s') }}</td>
                            <td><span class="badge {{ $log->method == 'SOAP' ? 'bg-info text-dark' : 'bg-dark' }}">{{ $log->method }}</span></td>
                            <td class="small" dir="ltr"><code>{{ $log->url }}</code></td>
                            <td><span class="badge {{ $log->status >= 200 && $log->status < 400 ? 'bg-success' : 'bg-danger' }}">{{ $log->status ?: __('No answer') }}</span></td>
                            <td>{{ $log->duration_ms }}</td>
                            <td>
                                <details>
                                    <summary>{{ $log->method == 'SOAP' ? 'XML' : 'JSON' }}</summary>
                                    @if ($log->request_body)
                                        <div class="small fw-bold mt-2">{{ __('Sent') }}</div>
                                        <pre class="small bg-light p-2 mb-1" dir="ltr" style="max-width: 520px; white-space: pre-wrap">{{ $log->request_body }}</pre>
                                    @endif
                                    <div class="small fw-bold">{{ __('Answer') }}</div>
                                    <pre class="small bg-light p-2 mb-0" dir="ltr" style="max-width: 520px; max-height: 240px; white-space: pre-wrap">{{ $log->response_body }}</pre>
                                </details>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-muted">{{ __('No requests yet') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
