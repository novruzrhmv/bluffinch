@use('App\Services\Game')

<div>
    <label for="nickname" class="text-base font-semibold">{{ __('Your nickname') }}</label>
    <input id="nickname" wire:model="nickname" maxlength="{{ Game::MAX_NICKNAME_LENGTH }}" autocomplete="nickname" required class="field mt-1.5" @error('nickname') aria-invalid="true" aria-describedby="nickname-error" @enderror>
    <x-field-error for="nickname" />
</div>
