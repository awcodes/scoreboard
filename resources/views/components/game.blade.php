@props(['game', 'board'])

@php
    use App\Enums\GameStatus;

    $live = $game->status === GameStatus::InProgress;
    $final = $game->status === GameStatus::Final;
    $showScore = $game->hasScore();

    $sides = collect([
        ['team' => $game->awayTeam, 'score' => $game->away_score, 'other' => $game->home_score],
        ['team' => $game->homeTeam, 'score' => $game->home_score, 'other' => $game->away_score],
    ])->map(fn ($side) => $side + [
        'record' => $board->record($side['team']->id),
        'rank' => $board->rank($side['team']->id),
        'lost' => $final && $showScore && $side['score'] < $side['other'],
    ]);

    $label = $game->awayTeam->name.($game->neutral_site ? ' vs. ' : ' at ').$game->homeTeam->name;
@endphp

<article
    {{ $attributes->class('border-t border-line py-2.5') }}
    aria-label="{{ $label }}"
    wire:key="game-{{ $game->id }}"
>
    <div class="flex items-baseline justify-between gap-3 text-[11px] font-semibold tracking-wide text-muted uppercase">
        <span @class(['flex items-center gap-1.5', 'text-live' => $live])>
            @if ($live)
                <span class="size-1.5 translate-y-[-1px] rounded-full bg-live" aria-hidden="true"></span>
                <span class="sr-only">Live:</span>
            @endif
            {{ $game->stateLabel() }}
            @if ($game->isDelayed())
                <span class="text-live">· Delayed</span>
            @elseif ($movedFrom = $game->movedFromLabel())
                <span class="text-faint">· Was {{ $movedFrom }}</span>
            @endif
        </span>
        <span class="truncate">{{ $game->networkLabel() }}</span>
    </div>

    <div class="mt-1 space-y-0.5">
        @foreach ($sides as $side)
            <div class="flex items-baseline gap-3">
                <p @class(['flex min-w-0 flex-1 items-baseline gap-1', 'text-muted' => $side['lost']])>
                    <span class="truncate font-medium">{{ $side['team']->name }}</span>
                    @if ($side['record'])
                        <span class="shrink-0 text-sm text-faint">({{ $side['record'] }})</span>
                    @endif
                    @if ($side['rank'])
                        <span class="shrink-0 text-sm font-semibold text-rank"><span class="sr-only">Rank </span>#{{ $side['rank'] }}</span>
                    @endif
                </p>
                @if ($showScore)
                    <span @class(['w-8 shrink-0 text-right text-lg leading-6 font-bold tabular-nums', 'text-muted' => $side['lost']])>{{ $side['score'] }}</span>
                @endif
            </div>
        @endforeach
    </div>

    @if ($event = $game->eventLabel())
        <p class="mt-1 truncate text-xs text-faint">{{ $event }}</p>
    @endif
</article>
