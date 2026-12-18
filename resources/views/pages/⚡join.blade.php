<?php

use Illuminate\Support\Str;
use Livewire\Component;

new class extends Component
{
    public string $code = '';

    public function find(): void
    {
        $this->code = Str::upper(Str::squish($this->code));

        $this->validate(['code' => 'required|alpha:ascii|size:4'], ['code' => __('A room code has four letters.')]);

        $this->redirectRoute('room', ['code' => $this->code]);
    }
};
?>

<div>
    <x-plates>
        <x-slot:top>
            <x-site-header />
            <x-plate-title shape="square">{{ __('Enter a code') }}</x-plate-title>
        </x-slot:top>

        <form wire:submit="find" class="grid gap-5">
            <div>
                <label for="code" class="text-base font-semibold">{{ __('Room code') }}</label>
                <input id="code" wire:model="code" maxlength="4" autocomplete="off" autocapitalize="characters" spellcheck="false" required class="field mt-1.5 min-h-20 text-center text-5xl font-semibold tracking-[0.3em] uppercase" aria-describedby="code-hint code-error">
                <p id="code-hint" class="mt-2 text-base">{{ __('Four letters, from whoever opened the room.') }}</p>
                <x-field-error for="code" />
                @if (session('missing-room') && $errors->isEmpty())
                    <p role="alert" class="alert mt-2">{{ __('No room has the code :code.', ['code' => session('missing-room')]) }}</p>
                @endif
            </div>

            <button class="btn btn-primary">{{ __('Find the room') }}</button>
        </form>
    </x-plates>
</div>
