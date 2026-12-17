@props(['text'])

@php([$before, $after] = explode('____', $text))

<p {{ $attributes->class('max-w-[26ch] text-3xl leading-tight font-bold text-balance short:text-2xl lg:text-5xl') }}>{{ $before }}<span class="inline-block w-[3.5ch] border-b-4 border-sun"><span class="sr-only" lang="{{ app()->getLocale() }}">{{ __('blank') }}</span></span>{{ $after }}</p>
