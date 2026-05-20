@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')
@section('breadcrumb', 'Overview of all tournaments and recent activity')

@section('header-actions')
<a href="{{ route('tournaments.create') }}"
   class="inline-flex items-center gap-2 px-4 py-2 bg-brand-600 text-white text-sm font-medium rounded-lg hover:bg-brand-700 transition-colors">
    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
    </svg>
    New Tournament
</a>
@endsection

@section('content')
<div class="space-y-6">

    {{-- Stats Row --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        @php
            $statCards = [
                ['label' => 'Total Tournaments', 'value' => $stats['total'],     'color' => 'gray',    'icon' => 'M9 12l2 2 4-4'],
                ['label' => 'Active',             'value' => $stats['active'],    'color' => 'emerald', 'icon' => 'M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z'],
                ['label' => 'Finals Stage',       'value' => $stats['finals'],    'color' => 'blue',    'icon' => 'M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21'],
                ['label' => 'Completed',          'value' => $stats['completed'], 'color' => 'violet',  'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'],
            ];
        @endphp
        @foreach($statCards as $card)
        <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs text-gray-400 font-medium uppercase tracking-wider">{{ $card['label'] }}</p>
                    <p class="text-3xl font-bold text-gray-900 mt-1">{{ $card['value'] }}</p>
                </div>
                <div class="w-10 h-10 rounded-xl bg-{{ $card['color'] }}-50 flex items-center justify-center">
                    <svg class="w-5 h-5 text-{{ $card['color'] }}-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="{{ $card['icon'] }}"/>
                    </svg>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Recent Tournaments --}}
        <div class="lg:col-span-2 bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-50 flex items-center justify-between">
                <h2 class="font-semibold text-gray-900">Recent Tournaments</h2>
                <a href="{{ route('tournaments.index') }}" class="text-xs text-brand-600 hover:text-brand-700 font-medium">View all →</a>
            </div>
            @if($recentTournaments->isEmpty())
            <div class="px-6 py-12 text-center text-gray-400 text-sm">
                No tournaments yet. <a href="{{ route('tournaments.create') }}" class="text-brand-600 hover:underline">Create one</a>.
            </div>
            @else
            <div class="divide-y divide-gray-50">
                @foreach($recentTournaments as $t)
                <a href="{{ route('tournaments.show', $t) }}" class="flex items-center gap-4 px-6 py-3.5 hover:bg-gray-50/60 transition-colors group">
                    <div class="w-9 h-9 rounded-xl bg-gray-100 flex items-center justify-center flex-shrink-0 group-hover:bg-brand-50 transition-colors">
                        <svg class="w-4.5 h-4.5 text-gray-400 group-hover:text-brand-500 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138"/>
                        </svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="font-medium text-gray-900 text-sm truncate">{{ $t->name }}</p>
                        <p class="text-xs text-gray-400 mt-0.5">{{ $t->venue }} · {{ $t->start_date->format('M j, Y') }}</p>
                    </div>
                    <div class="flex items-center gap-3 flex-shrink-0">
                        <span class="text-xs text-gray-400">{{ $t->participants_count }} teams</span>
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium
                            @if($t->status === 'active') bg-emerald-50 text-emerald-700
                            @elseif($t->status === 'completed') bg-violet-50 text-violet-700
                            @elseif($t->status === 'finals') bg-blue-50 text-blue-700
                            @elseif($t->status === 'round_robin_complete') bg-amber-50 text-amber-700
                            @else bg-gray-100 text-gray-500 @endif">
                            {{ $t->status_label }}
                        </span>
                    </div>
                </a>
                @endforeach
            </div>
            @endif
        </div>

        {{-- Upcoming Matches --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-50">
                <h2 class="font-semibold text-gray-900">Upcoming Matches</h2>
            </div>
            @if($upcomingMatches->isEmpty())
            <div class="px-6 py-10 text-center text-gray-400 text-sm">No scheduled matches.</div>
            @else
            <div class="divide-y divide-gray-50">
                @foreach($upcomingMatches as $match)
                <div class="px-6 py-3.5">
                    <div class="flex items-center gap-2 mb-1">
                        <span class="court-pill text-xs px-2 py-0.5 rounded-full font-medium">Court {{ $match->court_number }}</span>
                        <span class="text-xs text-gray-400">{{ $match->round->label ?? '' }}</span>
                    </div>
                    <div class="text-sm font-medium text-gray-900">
                        {{ $match->participant1?->name ?? '—' }}
                        <span class="text-gray-400 font-normal mx-1">vs</span>
                        {{ $match->participant2?->name ?? '—' }}
                    </div>
                    <p class="text-xs text-gray-400 mt-0.5">{{ $match->tournament->name }}</p>
                </div>
                @endforeach
            </div>
            @endif
        </div>
    </div>

    {{-- Recent Results --}}
    @if($recentResults->isNotEmpty())
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-50">
            <h2 class="font-semibold text-gray-900">Recent Results</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full data-table">
                <thead>
                    <tr class="border-b border-gray-50">
                        <th class="px-6 py-3 text-left">Tournament</th>
                        <th class="px-6 py-3 text-left">Round</th>
                        <th class="px-6 py-3 text-left">Matchup</th>
                        <th class="px-6 py-3 text-center">Score</th>
                        <th class="px-6 py-3 text-left">Winner</th>
                        <th class="px-6 py-3 text-right">Completed</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach($recentResults as $match)
                    <tr class="hover:bg-gray-50/40 transition-colors">
                        <td class="px-6 py-3 text-sm font-medium text-gray-900">{{ $match->tournament->name }}</td>
                        <td class="px-6 py-3 text-sm text-gray-500">{{ $match->round->label ?? '—' }}</td>
                        <td class="px-6 py-3 text-sm text-gray-700">
                            {{ $match->participant1?->name }} <span class="text-gray-400">vs</span> {{ $match->participant2?->name }}
                        </td>
                        <td class="px-6 py-3 text-center">
                            <span class="score-badge text-sm font-medium text-gray-900">{{ $match->score1 }} – {{ $match->score2 }}</span>
                        </td>
                        <td class="px-6 py-3">
                            <span class="inline-flex items-center gap-1 text-sm font-medium text-brand-700">
                                <span class="w-1.5 h-1.5 rounded-full bg-brand-500"></span>
                                {{ $match->winner?->name ?? '—' }}
                            </span>
                        </td>
                        <td class="px-6 py-3 text-right text-xs text-gray-400">{{ $match->completed_at?->diffForHumans() }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif

</div>
@endsection