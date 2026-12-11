{{-- fields for adding and editing a payment. $payment is null when adding. No card details are asked --}}
<div class="mb-3">
    <label class="form-label" for="member_id">{{ __('Member') }}</label>
    <select name="member_id" id="member_id" class="form-select" required>
        @foreach ($members as $member)
            <option value="{{ $member->user_id }}" @selected(old('member_id', $payment['member_id'] ?? null) == $member->user_id)>{{ $member->name }}</option>
        @endforeach
    </select>
</div>
<div class="mb-3">
    <label class="form-label" for="amount">{{ __('Amount (SAR)') }}</label>
    <input type="number" name="amount" id="amount" class="form-control" min="1" value="{{ old('amount', isset($payment) ? (int) $payment['amount'] : '') }}" required>
</div>
<div class="mb-3">
    <label class="form-label" for="payment_date">{{ __('Date') }}</label>
    <input type="date" name="payment_date" id="payment_date" class="form-control" required
           value="{{ old('payment_date', isset($payment) ? substr($payment['payment_date'], 0, 10) : date('Y-m-d')) }}">
</div>
<div class="mb-3">
    <label class="form-label" for="method">{{ __('Method') }}</label>
    <select name="method" id="method" class="form-select" aria-describedby="methodHelp">
        @foreach (['cash', 'card', 'transfer'] as $method)
            <option value="{{ $method }}" @selected(old('method', $payment['method'] ?? null) == $method)>{{ __(ucfirst($method)) }}</option>
        @endforeach
    </select>
    <div id="methodHelp" class="form-text">{{ __('Card details are not saved in the system, only the payment method.') }}</div>
</div>
<div class="mb-3">
    <label class="form-label" for="status">{{ __('Status') }}</label>
    <select name="status" id="status" class="form-select">
        @foreach (['paid', 'pending'] as $status)
            <option value="{{ $status }}" @selected(old('status', $payment['status'] ?? null) == $status)>{{ __(ucfirst($status)) }}</option>
        @endforeach
    </select>
</div>
