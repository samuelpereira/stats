<div class="flex flex-wrap items-center gap-1" role="group" aria-label="{{ __('Periods') }}">
    <button
        type="button"
        wire:click="showAllStatsQuarters"
        aria-pressed="{{ $statsQuarters === [] ? 'true' : 'false' }}"
        @class([
            'rounded-md px-2 py-1 text-xs font-medium',
            'bg-zinc-900 text-white' => $statsQuarters === [],
            'text-zinc-700 ring-1 ring-zinc-200 ring-inset hover:bg-zinc-100' => $statsQuarters !== [],
        ])
    >{{ __('All') }}</button>
    <span class="mx-1 h-4 w-px bg-zinc-200" aria-hidden="true"></span>
    @foreach ($periods as $period)
        @php
            $periodSelected = in_array($period['quarter'], $statsQuarters, true);
        @endphp
        <button
            type="button"
            wire:key="period-filter-{{ $period['quarter'] }}"
            wire:click="toggleStatsQuarter({{ $period['quarter'] }})"
            aria-pressed="{{ $periodSelected ? 'true' : 'false' }}"
            @class([
                'rounded-md px-2 py-1 text-xs font-medium tabular-nums',
                'bg-zinc-900 text-white' => $periodSelected,
                'text-zinc-700 ring-1 ring-zinc-200 ring-inset hover:bg-zinc-100' => ! $periodSelected,
            ])
        >{{ $period['label'] }}</button>
    @endforeach
</div>
