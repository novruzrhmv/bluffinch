@props(['text'])

@php([$before, $after] = explode('____', $text))

<p {{ $attributes->class('max-w-[24ch] text-3xl leading-[1.1] font-medium text-balance short:text-2xl lg:text-5xl') }}>{{ $before }}<span class="inline-block w-[3.5ch] border-b-[0.14em] border-red"><span class="sr-only" lang="{{ app()->getLocale() }}">{{ __('blank') }}</span></span>{{ $after }}</p>
