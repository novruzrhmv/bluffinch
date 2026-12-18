@props(['for'])

@error($for)
    <p id="{{ $for }}-error" role="alert" class="alert mt-2">{{ $message }}</p>
@enderror
