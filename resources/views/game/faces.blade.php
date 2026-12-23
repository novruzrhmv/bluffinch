@if ($faces->isEmpty())
    <p class="mt-1.5 text-base">{{ __('Nobody') }}</p>
@else
    <ul class="mt-2 flex flex-wrap gap-x-2.5 gap-y-2">
        @foreach ($faces as $face)
            <li class="grid w-14 justify-items-center gap-0.5 text-center text-sm leading-tight font-extrabold"><x-face :bird="$face->bird" :$mood size="2.5rem" /><span class="max-w-full truncate">{{ $face->nickname }}</span></li>
        @endforeach
    </ul>
@endif
