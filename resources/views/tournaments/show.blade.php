@extends('layouts.app')

@section('title', $tournament->name)
@section('page-title', $tournament->name)
@section('breadcrumb', $tournament->venue . ' · ' . $tournament->start_date->format('M j, Y'))

@section('header-actions')
<div class="flex items-center gap-2">
    <a href="{{ route('tournaments.print', $tournament) }}" target="_blank"
       class="inline-flex items-center gap-2 px-3 py-2 bg-white text-gray-600 text-sm font-medium rounded-lg border border-gray-200 hover:bg-gray-50 transition-colors">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
        </svg>
        Print
    </a>
    <a href="{{ route('tournaments.edit', $tournament) }}"
       class="inline-flex items-center gap-2 px-3 py-2 bg-white text-gray-600 text-sm font-medium rounded-lg border border-gray-200 hover:bg-gray-50 transition-colors">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
        </svg>
        Edit
    </a>
</div>
@endsection

@section('content')
<div class="space-y-6">

    {{-- Tournament Status Bar --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm px-6 py-4">
        <div class="flex flex-wrap items-center gap-6 justify-between">
            <div class="flex flex-wrap items-center gap-6">
                @php
                    $meta = [
                        ['label' => 'Format',   'value' => ucfirst($tournament->format)],
                        ['label' => 'Courts',   'value' => $tournament->number_of_courts],
                        ['label' => 'Score Limit', 'value' => $tournament->score_limit . ' pts'],
                        ['label' => 'Teams',    'value' => $tournament->participants->where('is_bye', false)->count()],
                        ['label' => 'Advancing','value' => $tournament->finals_enabled ? 'Top ' . $tournament->advancing_teams_count : 'Disabled'],
                    ];
                @endphp
                @foreach($meta as $m)
                <div>
                    <p class="text-xs text-gray-400 font-medium">{{ $m['label'] }}</p>
                    <p class="text-sm font-semibold text-gray-900 mt-0.5">{{ $m['value'] }}</p>
                </div>
                @endforeach
            </div>

            {{-- Status Badge --}}
            <span class="inline-flex items-center px-3 py-1.5 rounded-full text-sm font-semibold
                @if($tournament->status === 'active') bg-emerald-50 text-emerald-700
                @elseif($tournament->status === 'completed') bg-violet-50 text-violet-700
                @elseif($tournament->status === 'finals') bg-blue-50 text-blue-700
                @elseif($tournament->status === 'round_robin_complete') bg-amber-50 text-amber-700
                @else bg-gray-100 text-gray-600 @endif">
                ● {{ $tournament->status_label }}
            </span>
        </div>

        {{-- Progress --}}
        @if($tournament->total_matches_count > 0)
        <div class="mt-4">
            <div class="flex items-center justify-between mb-1.5">
                <span class="text-xs text-gray-400">Match Progress</span>
                <span class="text-xs font-semibold text-gray-600">{{ $tournament->completed_matches_count }} / {{ $tournament->total_matches_count }} completed ({{ $tournament->progress_percentage }}%)</span>
            </div>
            <div class="h-2 bg-gray-100 rounded-full overflow-hidden">
                <div class="progress-bar h-full bg-brand-500 rounded-full" style="width: {{ $tournament->progress_percentage }}%"></div>
            </div>
        </div>
        @endif
    </div>

    {{-- Action Buttons --}}
    <div class="flex flex-wrap gap-3">
        @if(!$tournament->isScheduled())
        <form action="{{ route('tournaments.generate-schedule', $tournament) }}" method="POST">
            @csrf
            <button type="submit"
                    class="inline-flex items-center gap-2 px-4 py-2.5 bg-brand-600 text-white text-sm font-medium rounded-xl hover:bg-brand-700 transition-colors"
                    onclick="return confirm('Generate round-robin schedule? This will clear any existing schedule.')">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                </svg>
                Generate Schedule
            </button>
        </form>
        @elseif($tournament->isScheduled() && in_array($tournament->status, ['active', 'draft']))
        <form action="{{ route('tournaments.generate-schedule', $tournament) }}" method="POST">
            @csrf
            <button type="submit"
                    class="inline-flex items-center gap-2 px-4 py-2 bg-amber-50 text-amber-700 text-sm font-medium rounded-xl border border-amber-200 hover:bg-amber-100 transition-colors"
                    onclick="return confirm('Re-generate schedule? All existing scores will be lost.')">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                </svg>
                Re-generate Schedule
            </button>
        </form>
        @endif

        @if($tournament->status === 'round_robin_complete' && $tournament->finals_enabled)
        <form action="{{ route('tournaments.generate-finals', $tournament) }}" method="POST">
            @csrf
            <button type="submit"
                    class="inline-flex items-center gap-2 px-4 py-2.5 bg-blue-600 text-white text-sm font-medium rounded-xl hover:bg-blue-700 transition-colors">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/>
                </svg>
                Generate Finals Bracket
            </button>
        </form>
        @endif

        <form action="{{ route('tournaments.destroy', $tournament) }}" method="POST" class="ml-auto">
            @csrf @method('DELETE')
            <button type="submit"
                    class="inline-flex items-center gap-2 px-4 py-2 bg-white text-red-500 text-sm font-medium rounded-xl border border-red-100 hover:bg-red-50 transition-colors"
                    onclick="return confirm('Delete this tournament and all data? This cannot be undone.')">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                </svg>
                Delete Tournament
            </button>
        </form>
    </div>

    {{-- Main Grid --}}
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">

        {{-- Live Standings --}}
        <div class="xl:col-span-2 bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-50 flex items-center justify-between">
                <h2 class="font-semibold text-gray-900">Live Standings</h2>
                <a href="{{route('tournaments.standings.index', $tournament) }}" class="text-xs text-brand-600 hover:text-brand-700 font-medium">Full standings →</a>
            </div>
            @if($tournament->standings->isEmpty())
            <div class="px-6 py-8 text-center text-sm text-gray-400">Standings will appear after matches are completed.</div>
            @else
            <div class="overflow-x-auto">
                <table class="w-full data-table">
                    <thead>
                        <tr class="border-b border-gray-50">
                            <th class="px-4 py-3 text-center w-10">#</th>
                            <th class="px-4 py-3 text-left">Team</th>
                            <th class="px-4 py-3 text-center">GP</th>
                            <th class="px-4 py-3 text-center">W</th>
                            <th class="px-4 py-3 text-center">L</th>
                            <th class="px-4 py-3 text-center">PF</th>
                            <th class="px-4 py-3 text-center">PA</th>
                            <th class="px-4 py-3 text-center">+/-</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach($tournament->standings->take(8) as $standing)
                        <tr class="hover:bg-gray-50/40 transition-colors {{ $standing->advances_to_finals ? 'bg-brand-50/30' : '' }}">
                            <td class="px-4 py-2.5 text-center">
                                @if($standing->rank === 1)
                                    <span class="rank-gold inline-flex items-center justify-center w-7 h-7 rounded-full text-xs font-bold">1</span>
                                @elseif($standing->rank === 2)
                                    <span class="rank-silver inline-flex items-center justify-center w-7 h-7 rounded-full text-xs font-bold">2</span>
                                @elseif($standing->rank === 3)
                                    <span class="rank-bronze inline-flex items-center justify-center w-7 h-7 rounded-full text-xs font-bold">3</span>
                                @else
                                    <span class="text-sm text-gray-400">{{ $standing->rank }}</span>
                                @endif
                            </td>
                            <td class="px-4 py-2.5">
                                <p class="text-sm font-medium text-gray-900">{{ $standing->participant->name }}</p>
                                @if($standing->advances_to_finals)
                                <span class="text-xs text-brand-600 font-medium">✦ Advancing</span>
                                @endif
                            </td>
                            <td class="px-4 py-2.5 text-center text-sm text-gray-600">{{ $standing->games_played }}</td>
                            <td class="px-4 py-2.5 text-center text-sm font-semibold text-brand-700">{{ $standing->wins }}</td>
                            <td class="px-4 py-2.5 text-center text-sm text-gray-500">{{ $standing->losses }}</td>
                            <td class="px-4 py-2.5 text-center text-sm text-gray-700">{{ $standing->points_for }}</td>
                            <td class="px-4 py-2.5 text-center text-sm text-gray-500">{{ $standing->points_against }}</td>
                            <td class="px-4 py-2.5 text-center">
                                <span class="score-badge text-sm font-medium {{ $standing->point_differential >= 0 ? 'text-brand-600' : 'text-red-500' }}">
                                    {{ $standing->point_differential > 0 ? '+' : '' }}{{ $standing->point_differential }}
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @endif
        </div>

        {{-- Right column --}}
        <div class="space-y-4">

            {{-- Upcoming Matches --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-50 flex items-center justify-between">
                    <h2 class="font-semibold text-gray-900">Scheduled</h2>
                    <a href="{{ route('tournaments.matches.index', $tournament) }}" class="text-xs text-brand-600 hover:text-brand-700 font-medium">All →</a>
                </div>
                @if($upcomingMatches->isEmpty())
                <div class="px-6 py-6 text-center text-sm text-gray-400">No scheduled matches.</div>
                @else
                <div class="divide-y divide-gray-50">
                    @foreach($upcomingMatches as $match)
                    <div class="px-6 py-3">
                        <div class="flex items-center gap-2 mb-0.5">
                            <span class="court-pill text-xs px-2 py-0.5 rounded-full font-medium">Court {{ $match->court_number }}</span>
                            <span class="text-xs text-gray-400">{{ $match->round->label }}</span>
                        </div>
                        <p class="text-sm text-gray-900">
                            <span class="font-medium">{{ $match->participant1?->name }}</span>
                            <span class="text-gray-400 mx-1">vs</span>
                            <span class="font-medium">{{ $match->participant2?->name }}</span>
                        </p>
                    </div>
                    @endforeach
                </div>
                @endif
            </div>

            {{-- Recent Results --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-50">
                    <h2 class="font-semibold text-gray-900">Recent Results</h2>
                </div>
                @if($recentResults->isEmpty())
                <div class="px-6 py-6 text-center text-sm text-gray-400">No results yet.</div>
                @else
                <div class="divide-y divide-gray-50">
                    @foreach($recentResults as $match)
                    <div class="px-6 py-3">
                        <div class="flex items-center justify-between">
                            <div class="text-sm">
                                <span class="{{ $match->winner_id === $match->participant1_id ? 'font-semibold text-gray-900' : 'text-gray-400' }}">
                                    {{ $match->participant1?->name }}
                                </span>
                                <span class="text-gray-300 mx-1">·</span>
                                <span class="{{ $match->winner_id === $match->participant2_id ? 'font-semibold text-gray-900' : 'text-gray-400' }}">
                                    {{ $match->participant2?->name }}
                                </span>
                            </div>
                            <span class="score-badge text-sm font-bold text-gray-900 ml-2">{{ $match->score1 }}–{{ $match->score2 }}</span>
                        </div>
                        <p class="text-xs text-gray-400 mt-0.5">{{ $match->round->label }}</p>
                    </div>
                    @endforeach
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection