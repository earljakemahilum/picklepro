@extends('layouts.app')

@section('title', 'Tournaments')
@section('page-title', 'Tournaments')
@section('breadcrumb', 'All tournaments')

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
<div class="space-y-4">

    @if($tournaments->isEmpty())
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm px-8 py-16 text-center">
        <div class="w-16 h-16 rounded-2xl bg-brand-50 flex items-center justify-center mx-auto mb-4">
            <svg class="w-8 h-8 text-brand-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0"/>
            </svg>
        </div>
        <h3 class="font-semibold text-gray-900 mb-1">No tournaments yet</h3>
        <p class="text-sm text-gray-400 mb-5">Create your first tournament to get started.</p>
        <a href="{{ route('tournaments.create') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-brand-600 text-white text-sm font-medium rounded-lg hover:bg-brand-700 transition-colors">
            Create Tournament
        </a>
    </div>
    @else
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
        @foreach($tournaments as $tournament)
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden hover:shadow-md transition-shadow group">
            {{-- Card header --}}
            <div class="px-6 pt-5 pb-4 border-b border-gray-50">
                <div class="flex items-start justify-between gap-3">
                    <div class="flex-1 min-w-0">
                        <a href="{{ route('tournaments.show', $tournament) }}" class="font-semibold text-gray-900 hover:text-brand-600 transition-colors line-clamp-1">
                            {{ $tournament->name }}
                        </a>
                        <p class="text-sm text-gray-400 mt-0.5 flex items-center gap-1">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            {{ $tournament->venue }}
                        </p>
                    </div>
                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold flex-shrink-0
                        @if($tournament->status === 'active') bg-emerald-50 text-emerald-700
                        @elseif($tournament->status === 'completed') bg-violet-50 text-violet-700
                        @elseif($tournament->status === 'finals') bg-blue-50 text-blue-700
                        @elseif($tournament->status === 'round_robin_complete') bg-amber-50 text-amber-700
                        @else bg-gray-100 text-gray-500 @endif">
                        {{ $tournament->status_label }}
                    </span>
                </div>
            </div>

            {{-- Stats row --}}
            <div class="px-6 py-3.5 grid grid-cols-3 gap-4 text-center">
                <div>
                    <p class="text-lg font-bold text-gray-900">{{ $tournament->participants_count }}</p>
                    <p class="text-xs text-gray-400 mt-0.5">Teams</p>
                </div>
                <div>
                    <p class="text-lg font-bold text-gray-900">{{ $tournament->matches_count }}</p>
                    <p class="text-xs text-gray-400 mt-0.5">Matches</p>
                </div>
                <div>
                    <p class="text-lg font-bold text-gray-900">{{ $tournament->number_of_courts }}</p>
                    <p class="text-xs text-gray-400 mt-0.5">Courts</p>
                </div>
            </div>

            {{-- Progress --}}
            @if($tournament->total_matches_count > 0)
            <div class="px-6 pb-4">
                <div class="flex items-center justify-between mb-1">
                    <p class="text-xs text-gray-400">Progress</p>
                    <p class="text-xs font-medium text-gray-600">{{ $tournament->progress_percentage }}%</p>
                </div>
                <div class="h-1.5 bg-gray-100 rounded-full overflow-hidden">
                    <div class="progress-bar h-full bg-brand-500 rounded-full" style="width: {{ $tournament->progress_percentage }}%"></div>
                </div>
            </div>
            @endif

            {{-- Footer --}}
            <div class="px-6 py-3 bg-gray-50/50 flex items-center justify-between border-t border-gray-50">
                <span class="text-xs text-gray-400">{{ $tournament->start_date->format('M j, Y') }} · {{ ucfirst($tournament->format) }}</span>
                <div class="flex items-center gap-2">
                    <a href="{{ route('tournaments.show', $tournament) }}"
                       class="text-xs text-brand-600 hover:text-brand-700 font-medium">View →</a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    @endif

</div>
@endsection