<fieldset>
    <legend class="font-extrabold">{{ __('Questions in') }}</legend>
    <div class="mt-1.5 grid grid-cols-2 gap-2">
        @foreach (config('app.locales') as $code => $name)
            <label wire:key="locale-{{ $code }}" class="option">
                <input type="radio" name="locale" value="{{ $code }}" wire:model="locale" class="sr-only">
                <span lang="{{ $code }}">{{ $name }}</span>
                <x-icon name="check" />
            </label>
        @endforeach
    </div>
</fieldset>
