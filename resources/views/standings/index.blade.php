@extends('layouts.app')

@section('title', 'Standings — ' . $tournament->name)
@section('page-title', 'Standings')
@section('breadcrumb', $tournament->name)

@section('content')
<div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-50 flex items-center justify-between">
        <div>
            <h2 class="font-semibold text-gray-900">Standings</h2>
            <p class="text-xs text-gray-400 mt-0.5">{{ $standings->count() }} participant{{ $standings->count() !== 1 ? 's' : '' }}</p>
        </div>
        <a href="{{ route('tournaments.show', $tournament) }}" class="text-xs text-brand-600 hover:text-brand-700 font-medium">← Back</a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full data-table">
            <thead>
                <tr class="border-b border-gray-50">
                    <th class="px-6 py-3 text-left">Rank</th>
                    <th class="px-6 py-3 text-left">Player / Team</th>
                    <th class="px-6 py-3 text-center">Played</th>
                    <th class="px-6 py-3 text-center">Wins</th>
                    <th class="px-6 py-3 text-center">Losses</th>
                    <th class="px-6 py-3 text-center">Pts For</th>
                    <th class="px-6 py-3 text-center">Pts Against</th>
                    <th class="px-6 py-3 text-center">Diff</th>
                    <th class="px-6 py-3 text-center">Total Pts</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($standings as $standing)
                @php $diff = $standing->points_for - $standing->points_against; @endphp
                <tr class="hover:bg-gray-50/40 transition-colors {{ $loop->first ? 'bg-yellow-50/40' : '' }}">
                    <td class="px-6 py-3">
                        @if($loop->first)
                            <span class="rank-gold inline-flex items-center justify-center w-7 h-7 rounded-full text-xs font-bold">1</span>
                        @elseif($loop->iteration === 2)
                            <span class="rank-silver inline-flex items-center justify-center w-7 h-7 rounded-full text-xs font-bold">2</span>
                        @elseif($loop->iteration === 3)
                            <span class="rank-bronze inline-flex items-center justify-center w-7 h-7 rounded-full text-xs font-bold">3</span>
                        @else
                            <span class="inline-flex items-center justify-center w-7 h-7 rounded-full bg-gray-100 text-xs font-bold text-gray-500">{{ $loop->iteration }}</span>
                        @endif
                    </td>
                    <td class="px-6 py-3 font-semibold text-gray-900 text-sm">{{ $standing->participant->name }}</td>
                    <td class="px-6 py-3 text-center text-sm text-gray-600">{{ $standing->games_played }}</td>
                    <td class="px-6 py-3 text-center text-sm font-bold text-emerald-600">{{ $standing->wins }}</td>
                    <td class="px-6 py-3 text-center text-sm text-red-500">{{ $standing->losses }}</td>
                    <td class="px-6 py-3 text-center text-sm text-gray-600">{{ $standing->points_for }}</td>
                    <td class="px-6 py-3 text-center text-sm text-gray-600">{{ $standing->points_against }}</td>
                    <td class="px-6 py-3 text-center text-sm font-medium {{ $diff >= 0 ? 'text-emerald-600' : 'text-red-500' }}">
                        {{ $diff > 0 ? '+' : '' }}{{ $diff }}
                    </td>
                    <td class="px-6 py-3 text-center">
                        <span class="score-badge font-bold text-gray-900 text-sm">{{ $standing->total_score }}</span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" class="px-6 py-12 text-center text-sm text-gray-400">
                        No standings yet. Complete some matches first.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection