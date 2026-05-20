@extends('layouts.app')

@section('title', 'Schedule — ' . $tournament->name)
@section('page-title', 'Match Schedule')
@section('breadcrumb', $tournament->name)

@section('content')
<div class="space-y-6" x-data="{
    activeRound: parseInt(window.location.hash.replace('#round-', '')) || {{ $rounds->firstWhere(fn($r) => $r->status !== 'completed')?->id ?? $rounds->last()?->id ?? 0 }}
}">

    {{-- Round Tabs --}}
    @if($rounds->isNotEmpty())
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-1.5 flex gap-1 flex-wrap">
        @foreach($rounds as $round)
        <button @click="activeRound = {{ $round->id }}"
                :class="activeRound === {{ $round->id }}
                    ? 'bg-brand-600 text-white shadow-sm'
                    : 'text-gray-500 hover:bg-gray-50 hover:text-gray-800'"
                class="px-4 py-2 rounded-xl text-sm font-medium transition-all flex items-center gap-2">
            {{ $round->label }}
            @php $completedInRound = $round->matches->where('status', 'completed')->count(); $totalInRound = $round->matches->where('is_bye', false)->count(); @endphp
            @if($totalInRound > 0)
            <span :class="activeRound === {{ $round->id }} ? 'bg-brand-500 text-brand-100' : 'bg-gray-100 text-gray-500'"
                  class="text-xs px-1.5 py-0.5 rounded-full font-semibold">
                {{ $completedInRound }}/{{ $totalInRound }}
            </span>
            @endif
            @if($round->status === 'completed')
            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
            @endif
        </button>
        @endforeach
    </div>
    @endif

    {{-- Round Content --}}
    @foreach($rounds as $round)
   <div x-show="activeRound === {{ $round->id }}" x-cloak id="round-{{ $round->id }}">

        {{-- Court Schedule Grid --}}
        @php $courtGroups = $round->matches->where('is_bye', false)->groupBy('court_number'); @endphp
        @if($courtGroups->isNotEmpty())
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-2 gap-4 mb-4">
            @foreach($courtGroups as $courtNum => $courtMatches)
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                <div class="px-4 py-3 border-b border-gray-50 flex items-center gap-2">
                    <span class="court-pill text-xs px-3 py-1 rounded-full font-semibold">Court {{ $courtNum }}</span>
                </div>
                <div class="p-3 space-y-2">
                    @foreach($courtMatches as $match)
                    <div class="rounded-xl border {{ $match->status === 'completed' ? 'bg-gray-50 border-gray-100' : 'bg-white border-gray-100' }} p-3">
                        <div class="flex items-center gap-3">
                            {{-- Team 1 --}}
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-semibold text-gray-900 truncate {{ $match->winner_id === $match->participant1_id ? '' : ($match->status === 'completed' ? 'text-gray-400 font-normal' : '') }}">
                                    {{ $match->participant1?->name ?? '—' }}
                                </p>
                            </div>

                            {{-- Score / VS --}}
                            @if($match->status === 'completed')
                            <div class="flex items-center gap-1 flex-shrink-0">
                                <span class="score-badge text-base font-bold {{ $match->winner_id === $match->participant1_id ? 'text-brand-700' : 'text-gray-400' }}">{{ $match->score1 }}</span>
                                <span class="text-gray-300 text-xs">–</span>
                                <span class="score-badge text-base font-bold {{ $match->winner_id === $match->participant2_id ? 'text-brand-700' : 'text-gray-400' }}">{{ $match->score2 }}</span>
                            </div>
                            @else
                            <span class="text-xs text-gray-400 font-medium flex-shrink-0">vs</span>
                            @endif

                            {{-- Team 2 --}}
                            <div class="flex-1 min-w-0 text-right">
                                <p class="text-sm font-semibold text-gray-900 truncate {{ $match->winner_id === $match->participant2_id ? '' : ($match->status === 'completed' ? 'text-gray-400 font-normal' : '') }}">
                                    {{ $match->participant2?->name ?? '—' }}
                                </p>
                            </div>
                        </div>

                        {{-- Score Entry --}}
                        @if($match->status !== 'completed')
                        <div class="mt-3 pt-3 border-t border-gray-100" x-data="{ open: false }">
                            <button @click="open = !open" class="text-xs text-brand-600 hover:text-brand-700 font-medium">
                                Enter Score
                            </button>
                            <form x-show="open" x-cloak
      action="{{ route('tournaments.matches.updateScore', [$tournament, $match]) }}" method="POST"
      class="mt-2 space-y-2">
    @csrf @method('PUT')
    <input type="hidden" name="status" value="completed">
    <div class="flex items-center gap-2">
        <input type="number" name="score1" min="0" max="99" placeholder="{{ $match->participant1?->name ?? 'P1' }}"
               class="flex-1 px-2 py-1.5 rounded-lg border border-gray-200 text-sm text-center focus:outline-none focus:ring-2 focus:ring-brand-500/30">
        <span class="text-gray-400 text-xs">vs</span>
        <input type="number" name="score2" min="0" max="99" placeholder="{{ $match->participant2?->name ?? 'P2' }}"
               class="flex-1 px-2 py-1.5 rounded-lg border border-gray-200 text-sm text-center focus:outline-none focus:ring-2 focus:ring-brand-500/30">
        <button type="submit" class="px-3 py-1.5 bg-brand-600 text-white text-xs font-medium rounded-lg hover:bg-brand-700 transition-colors">
            Save
        </button>
    </div>
</form>
                        </div>
                        @else
                        <div class="mt-2 flex items-center justify-between">
                            <div class="flex items-center gap-1.5">
                                <span class="w-2 h-2 rounded-full bg-brand-400"></span>
                                <span class="text-xs text-brand-700 font-medium">{{ $match->winner?->name }}</span>
                            </div>
                          <form action="{{ route('tournaments.matches.updateScore', [$tournament, $match]) }}" method="POST">
    @csrf @method('PUT')
    <input type="hidden" name="score1" value="0">
    <input type="hidden" name="score2" value="0">
    <input type="hidden" name="status" value="scheduled">
    <button type="submit" class="text-xs text-gray-400 hover:text-gray-600 transition-colors"
            onclick="return confirm('Reset this score?')">Reset</button>
</form>
                        </div>
                        @endif
                    </div>
                    @endforeach
                </div>
            </div>
            @endforeach
        </div>
        @endif

        {{-- BYE Matches --}}
        @php $byeMatches = $round->matches->where('is_bye', true); @endphp
        @if($byeMatches->isNotEmpty())
        <div class="bg-gray-50 rounded-xl border border-gray-100 px-4 py-3 flex flex-wrap gap-3">
            <span class="text-xs font-semibold text-gray-500 uppercase tracking-wider">BYE:</span>
            @foreach($byeMatches as $bye)
            <span class="text-xs text-gray-500 bg-white border border-gray-100 px-3 py-1 rounded-full">
                {{ $bye->participant1?->name ?? $bye->participant2?->name }} — BYE
            </span>
            @endforeach
        </div>
        @endif

    </div>
    @endforeach

    @if($rounds->isEmpty())
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm px-6 py-16 text-center">
        <div class="w-16 h-16 rounded-2xl bg-gray-100 flex items-center justify-center mx-auto mb-4">
            <svg class="w-8 h-8 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
        </div>
        <h3 class="font-semibold text-gray-900 mb-1">No schedule generated yet</h3>
        <p class="text-sm text-gray-400 mb-5">Add at least 2 participants, then generate the schedule.</p>
        <a href="{{ route('tournaments.show', $tournament) }}" class="inline-flex items-center gap-2 px-4 py-2 bg-brand-600 text-white text-sm font-medium rounded-xl hover:bg-brand-700 transition-colors">
            Go to Tournament Overview
        </a>
    </div>
    @endif

</div>


@endsection