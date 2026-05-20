@extends('layouts.app')

@section('title', 'Finals Bracket — ' . $tournament->name)
@section('page-title', 'Finals Bracket')
@section('breadcrumb', $tournament->name)

@section('header-actions')
<button onclick="document.dispatchEvent(new CustomEvent('open-add-bracket'))"
        class="inline-flex items-center gap-2 px-4 py-2 bg-brand-600 text-white text-sm font-medium rounded-lg hover:bg-brand-700 transition-colors">
    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
    </svg>
    Add Bracket Slot
</button>
<form action="{{ route('tournaments.brackets.autoGenerate', $tournament) }}" method="POST" class="inline">
    @csrf
    <button type="submit"
            onclick="return confirm('This will delete existing brackets and regenerate from standings. Continue?')"
            class="inline-flex items-center gap-2 px-4 py-2 bg-white text-gray-700 text-sm font-medium rounded-lg border border-gray-200 hover:bg-gray-50 transition-colors">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
        </svg>
        Auto-Generate from Standings
    </button>
</form>
@endsection

@section('content')

<div x-data="{ addOpen: false }" @open-add-bracket.document="addOpen = true">

    {{-- Bracket Stages --}}
    @forelse($brackets as $stage => $slots)
    <div class="mb-6">
        <h3 class="text-xs font-semibold text-gray-400 uppercase tracking-widest mb-3">
            {{ ucwords(str_replace('_', ' ', $stage)) }}
        </h3>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($slots as $slot)
            <div class="bg-white rounded-2xl border {{ $slot->status === 'completed' ? 'border-brand-200' : 'border-gray-100' }} shadow-sm overflow-hidden"
                 x-data="{ open: false, score1: {{ $slot->score1 ?? 0 }}, score2: {{ $slot->score2 ?? 0 }} }">

                {{-- Header --}}
                <div class="px-4 py-3 border-b border-gray-50 flex items-center justify-between">
                    <span class="text-xs font-medium text-gray-400 uppercase tracking-wider">Position {{ $slot->bracket_position }}</span>
                    @if($slot->status === 'completed')
                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-brand-50 text-brand-700">Done</span>
                    @else
                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-500">Pending</span>
                    @endif
                </div>

                {{-- Participants --}}
                <div class="px-4 py-3 space-y-2">
                    <div class="flex items-center gap-3 px-3 py-2 rounded-xl {{ $slot->winner_id && $slot->winner_id === $slot->participant1_id ? 'bg-brand-50 border border-brand-200' : 'bg-gray-50' }}">
                        @if($slot->winner_id === $slot->participant1_id)
                        <svg class="w-4 h-4 text-brand-500 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        @endif
                        <span class="text-sm font-medium {{ $slot->winner_id === $slot->participant1_id ? 'text-brand-700' : 'text-gray-700' }}">
                            {{ $slot->participant1?->name ?? 'TBD' }}
                        </span>
                        @if($slot->status === 'completed')
                        <span class="ml-auto text-sm font-bold text-gray-700">{{ $slot->score1 }}</span>
                        @endif
                    </div>

                    <div class="text-center text-xs text-gray-400 font-medium">vs</div>

                    <div class="flex items-center gap-3 px-3 py-2 rounded-xl {{ $slot->winner_id && $slot->winner_id === $slot->participant2_id ? 'bg-brand-50 border border-brand-200' : 'bg-gray-50' }}">
                        @if($slot->winner_id === $slot->participant2_id)
                        <svg class="w-4 h-4 text-brand-500 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        @endif
                        <span class="text-sm font-medium {{ $slot->winner_id === $slot->participant2_id ? 'text-brand-700' : 'text-gray-700' }}">
                            {{ $slot->participant2?->name ?? 'TBD' }}
                        </span>
                        @if($slot->status === 'completed')
                        <span class="ml-auto text-sm font-bold text-gray-700">{{ $slot->score2 }}</span>
                        @endif
                    </div>
                </div>

                {{-- Footer Buttons --}}
                <div class="px-4 py-3 border-t border-gray-50 flex items-center gap-2">
                    @if($slot->status !== 'completed' && $slot->participant1_id && $slot->participant2_id)
                    <button @click="open = !open"
                            class="flex-1 py-1.5 bg-brand-600 text-white text-xs font-medium rounded-lg hover:bg-brand-700 transition-colors">
                        Enter Score
                    </button>
                    @endif
                    <form action="{{ route('tournaments.brackets.destroy', [$tournament, $slot]) }}"
                          method="POST"
                          class="{{ $slot->status !== 'completed' && $slot->participant1_id && $slot->participant2_id ? '' : 'flex-1' }}"
                          onsubmit="return confirm('Delete this bracket slot?')">
                        @csrf @method('DELETE')
                        <button class="w-full py-1.5 bg-white text-red-400 text-xs font-medium rounded-lg border border-gray-200 hover:bg-red-50 hover:text-red-600 transition-colors">
                            Remove
                        </button>
                    </form>
                </div>

                {{-- Score Entry Panel --}}
                <div x-show="open" x-cloak class="px-4 py-3 border-t border-brand-100 bg-brand-50/40">
                    <form action="{{ route('tournaments.brackets.updateWinner', [$tournament, $slot]) }}" method="POST">
                        @csrf @method('PUT')

                        {{-- Auto-detected winner_id --}}
                        <input type="hidden" name="winner_id"
                               :value="score1 > score2 ? '{{ $slot->participant1_id }}' : (score2 > score1 ? '{{ $slot->participant2_id }}' : '')">

                        <p class="text-xs font-medium text-gray-600 mb-3">Enter Score</p>

                        <div class="flex items-center gap-3 mb-3">
                            <div class="flex-1 text-center">
                                <p class="text-xs text-gray-400 mb-1 truncate font-medium">{{ $slot->participant1?->name ?? 'P1' }}</p>
                                <input type="number" name="score1" min="0" max="99"
                                       x-model.number="score1"
                                       class="w-full px-2 py-2 rounded-lg border border-gray-200 text-lg text-center font-bold focus:outline-none focus:ring-2 focus:ring-brand-500/30 transition-colors"
                                       :class="score1 > score2 ? 'border-brand-400 bg-brand-50 text-brand-700' : ''">
                            </div>
                            <span class="text-gray-400 text-sm font-medium flex-shrink-0">vs</span>
                            <div class="flex-1 text-center">
                                <p class="text-xs text-gray-400 mb-1 truncate font-medium">{{ $slot->participant2?->name ?? 'P2' }}</p>
                                <input type="number" name="score2" min="0" max="99"
                                       x-model.number="score2"
                                       class="w-full px-2 py-2 rounded-lg border border-gray-200 text-lg text-center font-bold focus:outline-none focus:ring-2 focus:ring-brand-500/30 transition-colors"
                                       :class="score2 > score1 ? 'border-brand-400 bg-brand-50 text-brand-700' : ''">
                            </div>
                        </div>

                        {{-- Auto winner display --}}
                        <div class="mb-3 px-3 py-2 rounded-lg bg-white border border-gray-100 text-xs text-center">
                            <template x-if="score1 > score2">
                                <span class="text-brand-700 font-semibold">🏆 Winner: {{ $slot->participant1?->name ?? 'P1' }}</span>
                            </template>
                            <template x-if="score2 > score1">
                                <span class="text-brand-700 font-semibold">🏆 Winner: {{ $slot->participant2?->name ?? 'P2' }}</span>
                            </template>
                            <template x-if="score1 === score2">
                                <span class="text-gray-400">Enter scores to detect winner</span>
                            </template>
                        </div>

                        <div class="flex gap-2">
                            <button type="submit"
                                    :disabled="score1 === score2"
                                    :class="score1 === score2 ? 'opacity-50 cursor-not-allowed' : 'hover:bg-brand-700'"
                                    class="flex-1 py-1.5 bg-brand-600 text-white text-xs font-medium rounded-lg transition-colors">
                                Save & Advance
                            </button>
                            <button type="button" @click="open = false"
                                    class="flex-1 py-1.5 bg-white text-gray-600 text-xs font-medium rounded-lg border border-gray-200 hover:bg-gray-50 transition-colors">
                                Cancel
                            </button>
                        </div>
                    </form>
                </div>

            </div>
            @endforeach
        </div>
    </div>
    @empty
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm px-6 py-16 text-center">
        <div class="w-12 h-12 rounded-xl bg-gray-100 flex items-center justify-center mx-auto mb-3">
            <svg class="w-6 h-6 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/>
            </svg>
        </div>
        <p class="text-sm text-gray-500 font-medium">No bracket slots yet</p>
        <p class="text-xs text-gray-400 mt-1">Add slots to build the finals bracket.</p>
    </div>
    @endforelse

    {{-- Add Bracket Slot Modal --}}
    <div x-show="addOpen" x-cloak
         class="fixed inset-0 bg-black/30 z-50 flex items-center justify-center p-4"
         @click.self="addOpen = false">
        <div class="bg-white rounded-2xl shadow-xl w-full max-w-md overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                <h3 class="font-semibold text-gray-900">Add Bracket Slot</h3>
                <button @click="addOpen = false" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
            <form action="{{ route('tournaments.brackets.store', $tournament) }}" method="POST" class="px-6 py-5 space-y-4">
                @csrf
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Stage <span class="text-red-500">*</span></label>
                        <select name="stage" required
                                class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-brand-500/30">
                            <option value="quarterfinals">Quarterfinals</option>
                            <option value="semifinals">Semifinals</option>
                            <option value="finals">Finals</option>
                            <option value="third_place">Third Place</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Position <span class="text-red-500">*</span></label>
                        <input type="number" name="bracket_position" min="1" required
                               class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/30">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Player 1</label>
                    <select name="participant1_id"
                            class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-brand-500/30">
                        <option value="">TBD</option>
                        @foreach($participants as $p)
                        <option value="{{ $p->id }}">{{ $p->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Player 2</label>
                    <select name="participant2_id"
                            class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-brand-500/30">
                        <option value="">TBD</option>
                        @foreach($participants as $p)
                        <option value="{{ $p->id }}">{{ $p->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex gap-3 pt-2">
                    <button type="submit" class="flex-1 py-2.5 bg-brand-600 text-white text-sm font-medium rounded-xl hover:bg-brand-700 transition-colors">
                        Add Slot
                    </button>
                    <button type="button" @click="addOpen = false"
                            class="flex-1 py-2.5 bg-white text-gray-600 text-sm font-medium rounded-xl border border-gray-200 hover:bg-gray-50 transition-colors">
                        Cancel
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection