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
    <x-screen>
        <div class="mx-auto w-full max-w-2xl pt-6 pb-10">
            <h1 tabindex="-1" class="title">{{ __('Reports') }}</h1>
            <p class="mt-1">{{ __('Rude words you find here can go on the blocked list.') }}</p>

            <ul class="mt-5 grid gap-3">
                @forelse ($this->reports as $reportedId => $reports)
                    <li wire:key="reported-{{ $reportedId }}" class="panel min-w-0 px-5 pt-4 pb-8">
                        <h2 class="subtitle break-words">{{ $reports->first()->nickname }}</h2>
                        <p class="text-base">{{ __('Reported by :count, :date.', ['count' => $reports->count(), 'date' => $reports->first()->created_at->isoFormat('LLL')]) }}</p>
                        <ul class="mt-2 grid gap-1">
                            @foreach ($reports->pluck('answers')->flatten()->unique() as $answer)
                                <li class="break-words">{{ $answer }}</li>
                            @endforeach
                        </ul>
                        <button type="button" wire:click="finish({{ $reportedId }})" wire:confirm="{{ __('Delete the reports about :name?', ['name' => $reports->first()->nickname]) }}" class="btn btn-alt mt-3">{{ __('Done, delete') }}</button>
                    </li>
                @empty
                    <li class="panel px-5 pt-4 pb-7">{{ __('Nothing to read.') }}</li>
                @endforelse
            </ul>
        </div>
    </x-screen>
</div>
