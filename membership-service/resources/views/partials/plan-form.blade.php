{{-- fields for creating and editing a workout plan. $plan is null when creating --}}
<div class="mb-3">
    <label class="form-label" for="member_id">{{ __('Member') }}</label>
    <select name="member_id" id="member_id" class="form-select" required>
        @foreach ($members as $member)
            <option value="{{ $member->user_id }}" @selected(old('member_id', $plan['member_id'] ?? null) == $member->user_id)>{{ $member->name }}</option>
        @endforeach
    </select>
</div>

{{-- only the admin chooses the trainer, a trainer's plans are always her own --}}
@if (auth()->user()->role == 'admin')
    <div class="mb-3">
        <label class="form-label" for="trainer_id">{{ __('Trainer') }}</label>
        <select name="trainer_id" id="trainer_id" class="form-select" required>
            @foreach ($trainers as $trainer)
                <option value="{{ $trainer->user_id }}" @selected(old('trainer_id', $plan['trainer_id'] ?? null) == $trainer->user_id)>{{ $trainer->name }}</option>
            @endforeach
        </select>
    </div>
@endif

<div class="mb-3">
    <label class="form-label" for="title">{{ __('Title') }}</label>
    <input name="title" id="title" class="form-control" value="{{ old('title', $plan['title'] ?? '') }}" required>
</div>
<div class="mb-3">
    <label class="form-label" for="goal">{{ __('Goal') }}</label>
    <input name="goal" id="goal" class="form-control" value="{{ old('goal', $plan['goal'] ?? '') }}">
</div>
<div class="mb-3">
    <label class="form-label" for="exercises">{{ __('Exercises (one per line)') }}</label>
    <textarea name="exercises" id="exercises" rows="5" class="form-control" placeholder="Squats 3x12" required>{{ old('exercises', $plan['exercises'] ?? '') }}</textarea>
</div>
<div class="mb-3">
    <label class="form-label" for="start_date">{{ __('Start date') }}</label>
    <input type="date" name="start_date" id="start_date" class="form-control" required
           value="{{ old('start_date', isset($plan) ? substr($plan['start_date'], 0, 10) : date('Y-m-d')) }}">
</div>
