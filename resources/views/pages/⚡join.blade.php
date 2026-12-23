<?php

use App\Enums\Bird;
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
    <x-screen>
        <form wire:submit="find" class="flex flex-1 flex-col lg:mx-auto lg:w-full lg:max-w-md lg:justify-center lg:flex-none lg:pt-10">
            <x-page-title :bird="Bird::Flamingo">{{ __('Enter a code') }}</x-page-title>

            <div class="pb-4">
                <label for="code" class="font-extrabold">{{ __('Room code') }}</label>
                <input id="code" wire:model="code" maxlength="4" autocomplete="off" autocapitalize="characters" spellcheck="false" required class="field mt-1.5 min-h-24 pr-0 pl-[0.3em] text-center font-display text-5xl font-normal tracking-[0.3em] uppercase" aria-describedby="code-hint code-error">
                <p id="code-hint" class="mt-1.5 text-base">{{ __('Four letters, from whoever opened the room.') }}</p>
                <x-field-error for="code" />
                @if (session('missing-room') && $errors->isEmpty())
                    <p role="alert" class="alert mt-2">{{ __('No room has the code :code.', ['code' => session('missing-room')]) }}</p>
                @endif
            </div>

            <div class="action-bar">
                <button class="btn btn-primary">{{ __('Find the room') }}</button>
            </div>
        </form>
    </x-screen>
</div>
