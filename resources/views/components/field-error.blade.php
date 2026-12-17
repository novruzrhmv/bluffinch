@props(['for'])

@error($for)
    <p id="{{ $for }}-error" role="alert" class="mt-2 text-base font-bold">{{ $message }}</p>
@enderror
