@extends('layouts.app')

@section('title', 'Edit ' . $tournament->name)
@section('page-title', 'Edit Tournament')
@section('breadcrumb', $tournament->name)

@section('content')
<div class="max-w-2xl">
    <form action="{{ route('tournaments.update', $tournament) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-50">
                <h2 class="font-semibold text-gray-900">Tournament Details</h2>
            </div>
            <div class="px-6 py-5 space-y-5">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div class="sm:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Tournament Name</label>
                        <input type="text" name="name" value="{{ old('name', $tournament->name) }}"
                               class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/30 focus:border-brand-400 transition @error('name') border-red-300 @enderror">
                        @error('name') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Venue</label>
                        <input type="text" name="venue" value="{{ old('venue', $tournament->venue) }}"
                               class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/30 focus:border-brand-400 transition">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Start Date</label>
                        <input type="date" name="start_date" value="{{ old('start_date', $tournament->start_date->format('Y-m-d')) }}"
                               class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/30 focus:border-brand-400 transition">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Format</label>
                        <select name="format" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/30 focus:border-brand-400 transition bg-white">
                            <option value="singles" {{ $tournament->format === 'singles' ? 'selected' : '' }}>Singles</option>
                            <option value="doubles" {{ $tournament->format === 'doubles' ? 'selected' : '' }}>Doubles</option>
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
                        <input type="number" name="number_of_courts" value="{{ old('number_of_courts', $tournament->number_of_courts) }}" min="1" max="20"
                               class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/30 focus:border-brand-400 transition">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Score Limit</label>
                        <input type="number" name="score_limit" value="{{ old('score_limit', $tournament->score_limit) }}" min="5" max="50"
                               class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/30 focus:border-brand-400 transition">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Advancing Teams</label>
                        <select name="advancing_teams_count" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/30 focus:border-brand-400 transition bg-white">
                            <option value="2" {{ $tournament->advancing_teams_count == 2 ? 'selected' : '' }}>Top 2</option>
                            <option value="4" {{ $tournament->advancing_teams_count == 4 ? 'selected' : '' }}>Top 4</option>
                            <option value="8" {{ $tournament->advancing_teams_count == 8 ? 'selected' : '' }}>Top 8</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="flex items-center gap-3 cursor-pointer">
                        <input type="hidden" name="finals_enabled" value="0">
                        <input type="checkbox" name="finals_enabled" value="1" {{ $tournament->finals_enabled ? 'checked' : '' }}
                               class="w-4 h-4 rounded text-brand-600 border-gray-300 focus:ring-brand-500">
                        <span class="text-sm font-medium text-gray-700">Enable Finals Stage</span>
                    </label>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="px-6 py-5">
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Notes</label>
                <textarea name="notes" rows="3" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/30 focus:border-brand-400 transition resize-none">{{ old('notes', $tournament->notes) }}</textarea>
            </div>
        </div>

        <div class="flex items-center gap-3">
            <button type="submit" class="px-6 py-2.5 bg-brand-600 text-white text-sm font-medium rounded-xl hover:bg-brand-700 transition-colors">
                Save Changes
            </button>
            <a href="{{ route('tournaments.show', $tournament) }}" class="px-6 py-2.5 bg-white text-gray-600 text-sm font-medium rounded-xl border border-gray-200 hover:bg-gray-50 transition-colors">
                Cancel
            </a>
        </div>
    </form>
</div>
@endsection