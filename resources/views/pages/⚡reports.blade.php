<?php

use App\Models\Report;
use Illuminate\Support\Collection;
use Livewire\Attributes\Computed;
use Livewire\Component;

new class extends Component
{
    private const PLAYERS_SHOWN = 50;

    /**
     * @return Collection<int, Collection<int, Report>> the oldest first, all reports about one player together
     */
    #[Computed]
    public function reports(): Collection
    {
        $reportedIds = Report::query()->groupBy('reported_id')->orderByRaw('min(id)')->limit(self::PLAYERS_SHOWN)->pluck('reported_id');

        return Report::query()->whereIn('reported_id', $reportedIds)->oldest('id')->get()->toBase()->groupBy('reported_id');
    }

    public function finish(int $reportedId): void
    {
        Report::query()->where('reported_id', $reportedId)->delete();
        unset($this->reports);
    }
};
?>

<div>
    <x-plates>
        <x-slot:top>
            <x-site-header />
            <x-plate-title>
                {{ __('Reports') }}
                <x-slot:note>{{ __('Rude words you find here can go on the blocked list.') }}</x-slot:note>
            </x-plate-title>
        </x-slot:top>

        <ul class="grid gap-7">
            @forelse ($this->reports as $reportedId => $reports)
                <li wire:key="reported-{{ $reportedId }}" class="min-w-0">
                    <h2 class="text-3xl leading-none font-semibold tracking-[-0.03em] break-words">{{ $reports->first()->nickname }}</h2>
                    <p class="text-base">{{ __('Reported by :count, :date.', ['count' => $reports->count(), 'date' => $reports->first()->created_at->isoFormat('LLL')]) }}</p>
                    <ul class="mt-2 grid gap-1">
                        @foreach ($reports->pluck('answers')->flatten()->unique() as $answer)
                            <li class="break-words">{{ $answer }}</li>
                        @endforeach
                    </ul>
                    <button type="button" wire:click="finish({{ $reportedId }})" wire:confirm="{{ __('Delete the reports about :name?', ['name' => $reports->first()->nickname]) }}" class="btn mt-3 w-full">{{ __('Done, delete') }}</button>
                </li>
            @empty
                <li class="text-xl font-semibold">{{ __('Nothing to read.') }}</li>
            @endforelse
        </ul>
    </x-plates>
</div>
