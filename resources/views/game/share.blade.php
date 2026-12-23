<button type="button" x-show="'share' in navigator || 'clipboard' in navigator" class="btn btn-alt" x-on:click="share('{{ $link }}')">
    <x-icon name="share-network" />
    <span x-show="! copied">{{ $label }}</span>
    <span x-show="copied" x-cloak>{{ __('Link copied') }}</span>
</button>
