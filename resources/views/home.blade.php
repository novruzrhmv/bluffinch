@use('App\Enums\Bird')

<x-layouts::app>
    <x-screen :back="false">
        <div class="flex flex-1 flex-col lg:grid lg:grid-cols-[5fr_6fr] lg:grid-rows-[1fr_auto_auto_1fr] lg:gap-x-12">
            <div class="text-center lg:row-start-2 lg:text-left">
                <h1><x-art name="word" alt="{{ config('app.name') }}" fetchpriority="high" class="-mx-2 -mb-3 aspect-[840/280] w-[calc(100%+1rem)] max-w-none short:-my-4 short:mx-auto short:w-4/5 lg:-ml-6 lg:w-[34rem]" /></h1>
                <p class="mx-auto mt-2 max-w-[30ch] leading-snug text-balance lg:mx-0 lg:text-xl">{{ __('One strange fact. One truth. A flock of convincing fakes.') }}</p>
            </div>

            <x-stage class="min-h-56 lg:col-start-2 lg:row-span-4 lg:row-start-1 lg:mx-0">
                <span class="bottom-[calc(var(--u)*-8)] left-[4%] h-[calc(var(--u)*64)] w-[92%] rounded-full bg-radial-[closest-side] from-[rgb(150_70_0/0.45)] to-transparent"></span>
                <x-nest data-egg :bird="Bird::Peacock" mood="happy" shell="egg2" lid="loose" class="hero-egg is-side left-[calc(var(--u)*16)] mb-[calc(var(--u)*36)] [--egg:calc(var(--u)*150)]" />
                <x-nest data-egg :bird="Bird::Toucan" mood="happy" shell="egg3" lid="loose" class="hero-egg is-side left-[calc(var(--u)*224)] mb-[calc(var(--u)*42)] [--egg:calc(var(--u)*150)] [--wait:1.3s]" />
                <x-nest data-egg :bird="Bird::Hoopoe" mood="sly" lid="loose" class="hero-egg is-open left-[calc(var(--u)*61)] [--egg:calc(var(--u)*268)]" />
            </x-stage>

            <div class="action-bar grid gap-2 lg:row-start-3 lg:mt-8 lg:max-w-md">
                <a href="{{ route('start') }}" class="btn btn-primary">{{ __('Start a room') }}</a>
                <div class="grid grid-cols-2 gap-2">
                    <a href="{{ route('join') }}" class="btn">{{ __('Enter a code') }}</a>
                    <a href="{{ route('play') }}" class="btn">{{ __('Play now') }}</a>
                </div>
            </div>
        </div>
    </x-screen>
</x-layouts::app>
