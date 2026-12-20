@php
    $week = $this->week;
    $board = $this->board;
    $filters = ['all' => 'All', 'live' => 'Live', 'final' => 'Final', 'upcoming' => 'Upcoming'];
@endphp

<div @if ($this->polling) wire:poll.60s @endif>
    <header class="sticky top-0 z-10 border-b border-line bg-page/95 pt-[env(safe-area-inset-top)] backdrop-blur">
        <nav
            aria-label="Weeks"
            class="mx-auto grid h-12 max-w-6xl grid-cols-[1fr_auto_1fr] items-center gap-2 px-4 text-sm"
        >
            <div class="justify-self-start">
                @if ($prev = $this->previousWeek)
                    <a
                        href="{{ $this->weekUrl($prev) }}"
                        wire:navigate
                        class="-mx-2 px-2 py-2 whitespace-nowrap text-muted hover:text-fg"
                        rel="prev"
                    >
                        <span aria-hidden="true">‹</span>
                        <span class="hidden min-[400px]:inline">{{ $prev->label() }}</span>
                        <span class="min-[400px]:hidden" aria-hidden="true">{{ $prev->shortLabel() }}</span>
                        <span class="sr-only min-[400px]:hidden">{{ $prev->label() }}</span>
                    </a>
                @endif
            </div>

            <h1 class="font-semibold tracking-wider whitespace-nowrap uppercase">
                {{ $week?->label() ?? 'Scoreboard' }}
            </h1>

            <div class="flex items-center gap-2 justify-self-end">
                @if ($next = $this->nextWeek)
                    <a
                        href="{{ $this->weekUrl($next) }}"
                        wire:navigate
                        class="-mx-2 px-2 py-2 whitespace-nowrap text-muted hover:text-fg"
                        rel="next"
                    >
                        <span class="hidden min-[400px]:inline">{{ $next->label() }}</span>
                        <span class="min-[400px]:hidden" aria-hidden="true">{{ $next->shortLabel() }}</span>
                        <span class="sr-only min-[400px]:hidden">{{ $next->label() }}</span>
                        <span aria-hidden="true">›</span>
                    </a>
                @endif

                <x-theme-toggle class="-mr-1.5" />
            </div>
        </nav>
    </header>

    <main class="mx-auto max-w-6xl px-4 pb-16">
        @if (! $week)
            <p class="py-16 text-center text-muted">
                No schedule has been synced yet. Run <code class="text-fg">php artisan cfbd:sync</code>.
            </p>
        @else
            <div class="py-3 text-center">
                <p class="text-sm text-muted">{{ $week->dateRange() }}</p>

                <p class="mt-0.5 text-xs text-faint" aria-live="polite">{{ $board->summary() }}</p>
            </div>

            <form
                method="get"
                action="{{ $week->url() }}"
                class="flex flex-wrap items-center justify-between gap-x-4 gap-y-2 border-t border-line py-2"
                wire:submit.prevent
            >
                <nav aria-label="Filter by status" class="-ml-1 flex min-[360px]:-ml-2">
                    @foreach ($filters as $value => $name)
                        <a
                            href="{{ $this->filterUrl($value) }}"
                            wire:click.prevent="$set('status', '{{ $value }}')"
                            @if ($status === $value || ($value === 'all' && ! array_key_exists($status, $filters))) aria-current="true" @endif
                            @class([
                                'rounded px-1 py-1.5 text-sm min-[360px]:px-2',
                                'font-semibold text-fg underline decoration-2 underline-offset-[6px]' => $status === $value,
                                'text-muted hover:text-fg' => $status !== $value,
                            ])
                        >{{ $name }}</a>
                    @endforeach

                    <span class="mx-0.5 my-2 border-l border-line min-[360px]:mx-1" aria-hidden="true"></span>

                    <a
                        href="{{ $this->top25Url() }}"
                        wire:click.prevent="$toggle('top25')"
                        aria-pressed="{{ $top25 ? 'true' : 'false' }}"
                        role="button"
                        @class([
                            'rounded px-1 py-1.5 text-sm min-[360px]:px-2 whitespace-nowrap',
                            'font-semibold text-fg underline decoration-2 underline-offset-[6px]' => $top25,
                            'text-muted hover:text-fg' => ! $top25,
                        ])
                    >Top 25</a>

                    @if ($board->hasPlayoffGames())
                        <a
                            href="{{ $this->playoffUrl() }}"
                            wire:click.prevent="$toggle('playoff')"
                            aria-pressed="{{ $playoff ? 'true' : 'false' }}"
                            role="button"
                            @class([
                                'rounded px-1 py-1.5 text-sm min-[360px]:px-2 whitespace-nowrap',
                                'font-semibold text-fg underline decoration-2 underline-offset-[6px]' => $playoff,
                                'text-muted hover:text-fg' => ! $playoff,
                            ])
                        >Playoffs</a>
                    @endif
                </nav>

                @if ($status !== 'all')
                    <input type="hidden" name="status" value="{{ $status }}" />
                @endif

                @if ($top25)
                    <input type="hidden" name="top25" value="1" />
                @endif

                @if ($playoff && $board->hasPlayoffGames())
                    <input type="hidden" name="playoff" value="1" />
                @endif

                <div class="flex w-full items-center gap-2 sm:w-auto">
                    <label for="search" class="sr-only">Search teams</label>
                    <div class="relative min-w-0 flex-1 sm:w-44 sm:flex-none">
                        <input
                            id="search"
                            type="search"
                            name="q"
                            value="{{ $search }}"
                            placeholder="Search teams"
                            autocomplete="off"
                            wire:model.live.debounce.250ms="search"
                            class="w-full rounded border border-line bg-control py-1.5 pr-8 pl-2 text-sm text-fg placeholder:text-faint"
                        />

                        @if ($search !== '')
                            <a
                                href="{{ $this->clearSearchUrl() }}"
                                wire:click.prevent="$set('search', '')"
                                class="absolute inset-y-0 right-0 flex w-8 items-center justify-center rounded text-faint hover:text-fg"
                                aria-label="Clear search"
                            >
                                <svg
                                    class="size-3.5"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="2.5"
                                    stroke-linecap="round"
                                    aria-hidden="true"
                                >
                                    <path d="M18 6 6 18M6 6l12 12" />
                                </svg>
                            </a>
                        @endif
                    </div>

                    <label for="conference" class="sr-only">Conference</label>
                    <select
                        id="conference"
                        name="conference"
                        wire:model.live="conference"
                        class="max-w-44 shrink-0 rounded border border-line bg-control px-2 py-1.5 text-sm text-fg sm:max-w-52"
                    >
                        <option value="">All conferences</option>
                        @foreach ($board->conferences() as $name)
                            <option value="{{ $name }}">{{ $name }}</option>
                        @endforeach
                    </select>
                    <noscript
                        ><button type="submit" class="rounded border border-line px-2 py-1.5 text-sm">
                            Apply
                        </button></noscript>
                </div>
            </form>

            @if ($this->games->isEmpty())
                <p class="border-t border-line py-12 text-center text-sm text-muted">
                    {{ $board->games->isEmpty() ? 'No FBS games this week.' : 'No games match these filters.' }}
                </p>
            @else
                <div class="grid grid-cols-1 gap-x-8 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($this->games as $game)
                        <x-game :$game :$board />
                    @endforeach
                </div>
            @endif

            @if ($playoff && $board->awaitingPlayoffGames())
                <p class="border-t border-line py-3 text-center text-xs text-faint">
                    Later rounds appear once their matchups are set.
                </p>
            @endif
        @endif
    </main>
</div>
