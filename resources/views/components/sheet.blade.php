@props(['id', 'title'])

{{-- Opened by any button with data-opens="{id}", closed by data-closes, Escape or a tap beside it (see app.js). --}}
<dialog id="{{ $id }}" wire:ignore.self aria-labelledby="{{ $id }}-title" {{ $attributes->class('sheet') }}>
    <div class="grid gap-2.5 px-5 pt-6 pb-[max(1.75rem,env(safe-area-inset-bottom))]">
        <div class="flex items-start justify-between gap-4">
            <h2 id="{{ $id }}-title" class="pt-2 text-3xl title">{{ $title }}</h2>
            <button type="button" data-closes class="btn btn-alt btn-icon" aria-label="{{ __('Close') }}"><x-icon name="x" /></button>
        </div>
        {{ $slot }}
    </div>
</dialog>
