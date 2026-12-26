@if ($faces->isEmpty())
    <p class="mt-1 font-extrabold">{{ __('Nobody') }}</p>
@else
    <ul @class(['mt-1 flex flex-wrap gap-y-1', $faces->count() > 4 ? 'gap-x-1' : 'gap-x-1.5'])>
        @foreach ($faces as $face)
            <li @class(['grid justify-items-center gap-0.5 text-center text-sm leading-tight font-extrabold', $faces->count() > 4 ? 'w-11 text-xs' : 'max-w-20 min-w-12'])>
                <x-face :bird="$face->bird" :$mood :size="$faces->count() > 4 ? '2.25rem' : '3rem'" />
                <span @class(['max-w-full truncate', 'rounded-md bg-berry px-1.5 text-white' => $face->is($player)])>{{ $face->is($player) ? __('You') : $face->nickname }}</span>
            </li>
        @endforeach
    </ul>
@endif
