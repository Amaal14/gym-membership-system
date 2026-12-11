{{-- fields for adding and editing a membership. $membership is null when adding --}}
<div class="mb-3">
    <label class="form-label" for="user_id">{{ __('Member') }}</label>
    <select name="user_id" id="user_id" class="form-select" required>
        @foreach ($members as $member)
            <option value="{{ $member->user_id }}" @selected(old('user_id', $membership->user_id ?? null) == $member->user_id)>{{ $member->name }}</option>
        @endforeach
    </select>
</div>
<div class="mb-3">
    <label class="form-label" for="type">{{ __('Type') }}</label>
    <select name="type" id="type" class="form-select">
        @foreach (['monthly' => __('Monthly'), 'quarterly' => __('Quarterly (3 months)'), 'yearly' => __('Yearly')] as $value => $label)
            <option value="{{ $value }}" @selected(old('type', $membership->type ?? null) == $value)>{{ $label }}</option>
        @endforeach
    </select>
</div>
<div class="mb-3">
    <label class="form-label" for="start_date">{{ __('Start date') }}</label>
    <input type="date" name="start_date" id="start_date" class="form-control" required aria-describedby="startHelp"
           value="{{ old('start_date', $membership ? $membership->start_date->format('Y-m-d') : date('Y-m-d')) }}">
    <div id="startHelp" class="form-text">{{ __('The end date is calculated from the type and the start date.') }}</div>
</div>
@if ($membership)
    <div class="mb-3">
        <label class="form-label" for="status">{{ __('Status') }}</label>
        <select name="status" id="status" class="form-select">
            @foreach (['active', 'expired', 'cancelled'] as $status)
                <option value="{{ $status }}" @selected(old('status', $membership->status) == $status)>{{ __(ucfirst($status)) }}</option>
            @endforeach
        </select>
    </div>
@endif
