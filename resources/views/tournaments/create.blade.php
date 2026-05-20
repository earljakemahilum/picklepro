@extends('layouts.app')

@section('title', 'Create Tournament')
@section('page-title', 'Create Tournament')
@section('breadcrumb', 'Set up a new tournament')

@section('content')
<div class="max-w-2xl">
    <form action="{{ route('tournaments.store') }}" method="POST" class="space-y-6">
        @csrf

        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-50">
                <h2 class="font-semibold text-gray-900">Tournament Details</h2>
            </div>
            <div class="px-6 py-5 space-y-5">

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div class="sm:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Tournament Name <span class="text-red-500">*</span></label>
                        <input type="text" name="name" value="{{ old('name') }}" placeholder="e.g. Summer Pickleball Open 2024"
                               class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/30 focus:border-brand-400 transition @error('name') border-red-300 @enderror">
                        @error('name') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="sm:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Venue <span class="text-red-500">*</span></label>
                        <input type="text" name="venue" value="{{ old('venue') }}" placeholder="e.g. City Sports Complex"
                               class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/30 focus:border-brand-400 transition @error('venue') border-red-300 @enderror">
                        @error('venue') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Start Date <span class="text-red-500">*</span></label>
                        <input type="date" name="start_date" value="{{ old('start_date') }}"
                               class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/30 focus:border-brand-400 transition @error('start_date') border-red-300 @enderror">
                        @error('start_date') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Format <span class="text-red-500">*</span></label>
                        <select name="format" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/30 focus:border-brand-400 transition bg-white">
                            <option value="singles" {{ old('format') === 'singles' ? 'selected' : '' }}>Singles</option>
                            <option value="doubles" {{ old('format') === 'doubles' ? 'selected' : '' }}>Doubles</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-50">
                <h2 class="font-semibold text-gray-900">Match Configuration</h2>
            </div>
            <div class="px-6 py-5 space-y-5">
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-5">

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Number of Courts</label>
                        <input type="number" name="number_of_courts" value="{{ old('number_of_courts', 2) }}" min="1" max="20"
                               class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/30 focus:border-brand-400 transition">
                        @error('number_of_courts') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Score Limit</label>
                        <input type="number" name="score_limit" value="{{ old('score_limit', 15) }}" min="5" max="50"
                               class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/30 focus:border-brand-400 transition">
                        @error('score_limit') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Advancing Teams</label>
                        <select name="advancing_teams_count" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/30 focus:border-brand-400 transition bg-white">
                            <option value="2" {{ old('advancing_teams_count', 4) == 2 ? 'selected' : '' }}>Top 2</option>
                            <option value="4" {{ old('advancing_teams_count', 4) == 4 ? 'selected' : '' }}>Top 4</option>
                            <option value="8" {{ old('advancing_teams_count', 4) == 8 ? 'selected' : '' }}>Top 8</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="flex items-center gap-3 cursor-pointer">
                        <input type="hidden" name="finals_enabled" value="0">
                        <input type="checkbox" name="finals_enabled" value="1" {{ old('finals_enabled', true) ? 'checked' : '' }}
                               class="w-4 h-4 rounded text-brand-600 border-gray-300 focus:ring-brand-500">
                        <div>
                            <span class="text-sm font-medium text-gray-700">Enable Finals Stage</span>
                            <p class="text-xs text-gray-400">After round-robin, generate semifinals and finals bracket</p>
                        </div>
                    </label>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="px-6 py-5">
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Notes <span class="text-gray-400 font-normal">(optional)</span></label>
                <textarea name="notes" rows="3" placeholder="Any additional notes about this tournament…"
                          class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/30 focus:border-brand-400 transition resize-none">{{ old('notes') }}</textarea>
            </div>
        </div>

        <div class="flex items-center gap-3">
            <button type="submit" class="px-6 py-2.5 bg-brand-600 text-white text-sm font-medium rounded-xl hover:bg-brand-700 transition-colors">
                Create Tournament
            </button>
            <a href="{{ route('tournaments.index') }}" class="px-6 py-2.5 bg-white text-gray-600 text-sm font-medium rounded-xl border border-gray-200 hover:bg-gray-50 transition-colors">
                Cancel
            </a>
        </div>
    </form>
</div>
@endsection