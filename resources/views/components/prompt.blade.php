@props(['text', 'fill' => null, 'live' => null])

@php([$before, $after] = explode('____', $text))

{{-- The blank shows $fill, or follows the Alpine expression in $live as the player types or picks. --}}
<p {{ $attributes->class('prompt') }}>{{ $before }}<mark>@if ($fill !== null){{ $fill }}@else<span @if ($live) x-show="! ({{ $live }})" @endif><span class="blank">&nbsp;</span><span class="sr-only" lang="{{ app()->getLocale() }}">{{ __('blank') }}</span></span><span @if ($live) x-text="{{ $live }}" @endif></span>@endif</mark>{{ $after }}</p>
