@extends('layouts.app')

@php $title = auth()->user()->role == 'member' ? __('My Payments') : __('Payments'); @endphp
@section('title', $title)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h2 mb-0">{{ $title }}</h1>
    @if (auth()->user()->role == 'admin')
        <a href="{{ route('payments.create') }}" class="btn btn-primary"><i class="fas fa-plus me-1" aria-hidden="true"></i>{{ __('Add Payment') }}</a>
    @endif
</div>

@if ($report)
    <div class="row">
        @include('partials.stat', ['label' => __('Total paid'), 'value' => number_format($report['total_paid']).' '.__('SAR'), 'icon' => 'fa-coins', 'color' => 'success'])
        @include('partials.stat', ['label' => __('Paid this month'), 'value' => number_format($report['paid_this_month']).' '.__('SAR'), 'icon' => 'fa-calendar', 'color' => 'primary'])
        @include('partials.stat', ['label' => __('Pending'), 'value' => number_format($report['total_pending']).' '.__('SAR'), 'icon' => 'fa-clock', 'color' => 'warning'])
        @include('partials.stat', ['label' => __('Number of payments'), 'value' => $report['payments_count'], 'icon' => 'fa-receipt', 'color' => 'info'])
    </div>
@endif

@if ($payments === null)
    <div class="alert alert-warning">{{ __('Payments service is not available right now.') }}</div>
@else
    <div class="card mb-4">
        <div class="card-header"><i class="fas fa-money-bill-wave me-1" aria-hidden="true"></i>{{ $title }} ({{ count($payments) }})</div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>{{ __('Member') }}</th><th>{{ __('Amount') }}</th><th>{{ __('Date') }}</th><th>{{ __('Method') }}</th><th>{{ __('Status') }}</th>
                            @if (auth()->user()->role == 'admin')<th><span class="visually-hidden">{{ __('Actions') }}</span></th>@endif
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($payments as $payment)
                            <tr>
                                <td>{{ $names[$payment['member_id']] ?? '-' }}</td>
                                <td>{{ number_format($payment['amount']) }} {{ __('SAR') }}</td>
                                <td>{{ $payment['payment_date'] }}</td>
                                <td>{{ __(ucfirst($payment['method'])) }}</td>
                                <td>@include('partials.status', ['status' => $payment['status']])</td>
                                @if (auth()->user()->role == 'admin')
                                    <td>
                                        <div class="d-flex gap-1">
                                            <a href="{{ route('payments.edit', $payment['payment_id']) }}" class="btn btn-sm btn-outline-dark"><i class="fas fa-pen" aria-hidden="true"></i> {{ __('Edit') }}</a>
                                            @include('partials.delete', ['action' => route('payments.destroy', $payment['payment_id']), 'question' => __('Delete this payment?')])
                                        </div>
                                    </td>
                                @endif
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-muted">{{ __('No payments') }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endif
@endsection
