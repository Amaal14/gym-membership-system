{{-- delete button with a confirm message: $action (url), $question --}}
<form method="POST" action="{{ $action }}" onsubmit="return confirm(@js($question))">
    @csrf
    @method('DELETE')
    <button class="btn btn-sm btn-outline-danger" aria-label="{{ __('Delete') }}: {{ $name ?? '' }}"><i class="fas fa-trash" aria-hidden="true"></i> {{ __('Delete') }}</button>
</form>
