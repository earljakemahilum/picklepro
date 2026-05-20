@extends('layouts.app')

@section('title', 'Participants — ' . $tournament->name)
@section('page-title', 'Participants')
@section('breadcrumb', $tournament->name)

@section('content')
<div class="grid grid-cols-1 xl:grid-cols-3 gap-6" x-data="{ editId: null, editData: {} }">

    {{-- Participants List --}}
    <div class="xl:col-span-2">
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-50 flex items-center justify-between">
                <div>
                    <h2 class="font-semibold text-gray-900">Registered Teams</h2>
                    <p class="text-xs text-gray-400 mt-0.5">{{ $participants->count() }} participant{{ $participants->count() !== 1 ? 's' : '' }}</p>
                </div>
                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-600">
                    {{ ucfirst($tournament->format) }}
                </span>
            </div>

            @if($participants->isEmpty())
            <div class="px-6 py-12 text-center">
                <div class="w-12 h-12 rounded-xl bg-gray-100 flex items-center justify-center mx-auto mb-3">
                    <svg class="w-6 h-6 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </div>
                <p class="text-sm text-gray-500 font-medium">No participants yet</p>
                <p class="text-xs text-gray-400 mt-1">Add teams using the form →</p>
            </div>
            @else
            <div class="overflow-x-auto">
                <table class="w-full data-table">
                    <thead>
                        <tr class="border-b border-gray-50">
                            <th class="px-6 py-3 text-left">Team / Name</th>
                            @if($tournament->format === 'doubles')
                            <th class="px-6 py-3 text-left">Players</th>
                            @endif
                            <th class="px-6 py-3 text-left">Contact</th>
                            <th class="px-6 py-3 text-center">Seed</th>
                            <th class="px-6 py-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach($participants as $p)
                        <tr class="hover:bg-gray-50/40 transition-colors">
                            <td class="px-6 py-3">
                                <p class="text-sm font-semibold text-gray-900">{{ $p->name }}</p>
                                @if($tournament->format === 'singles')
                                <p class="text-xs text-gray-400">{{ $p->player1_name }}</p>
                                @endif
                            </td>
                            @if($tournament->format === 'doubles')
                            <td class="px-6 py-3 text-sm text-gray-600">{{ $p->players }}</td>
                            @endif
                            <td class="px-6 py-3 text-sm text-gray-500">{{ $p->contact ?: '—' }}</td>
                            <td class="px-6 py-3 text-center">
                                @if($p->seed)
                                <span class="inline-flex items-center justify-center w-7 h-7 rounded-full bg-gray-100 text-xs font-bold text-gray-600">{{ $p->seed }}</span>
                                @else
                                <span class="text-gray-300">—</span>
                                @endif
                            </td>
                            <td class="px-6 py-3 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <button @click="editId = {{ $p->id }}; editData = {{ json_encode(['name' => $p->name, 'player1_name' => $p->player1_name, 'player2_name' => $p->player2_name, 'contact' => $p->contact, 'seed' => $p->seed]) }}"
                                            class="text-xs text-gray-500 hover:text-gray-800 px-2 py-1 rounded hover:bg-gray-100 transition-colors">
                                        Edit
                                    </button>
                                    <form action="{{ route('tournaments.participants.destroy', [$tournament, $p]) }}" method="POST" class="inline">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-xs text-red-400 hover:text-red-600 px-2 py-1 rounded hover:bg-red-50 transition-colors"
                                                onclick="return confirm('Remove {{ $p->name }} from this tournament?')">
                                            Remove
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>

                        {{-- Inline edit row --}}
                        <tr x-show="editId === {{ $p->id }}" x-cloak class="bg-brand-50/30">
                            <td colspan="{{ $tournament->format === 'doubles' ? 5 : 4 }}" class="px-6 py-4">
                                <form action="{{ route('tournaments.participants.update', [$tournament, $p]) }}" method="POST">
                                    @csrf @method('PUT')
                                    <div class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-3">
                                        <div>
                                            <label class="text-xs font-medium text-gray-600 mb-1 block">Team Name</label>
                                            <input type="text" name="name" :value="editData.name"
                                                   class="w-full px-3 py-1.5 rounded-lg border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/30">
                                        </div>
                                        <div>
                                            <label class="text-xs font-medium text-gray-600 mb-1 block">Player 1</label>
                                            <input type="text" name="player1_name" :value="editData.player1_name"
                                                   class="w-full px-3 py-1.5 rounded-lg border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/30">
                                        </div>
                                        @if($tournament->format === 'doubles')
                                        <div>
                                            <label class="text-xs font-medium text-gray-600 mb-1 block">Player 2</label>
                                            <input type="text" name="player2_name" :value="editData.player2_name"
                                                   class="w-full px-3 py-1.5 rounded-lg border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/30">
                                        </div>
                                        @endif
                                        <div>
                                            <label class="text-xs font-medium text-gray-600 mb-1 block">Contact</label>
                                            <input type="text" name="contact" :value="editData.contact"
                                                   class="w-full px-3 py-1.5 rounded-lg border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/30">
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <button type="submit" class="px-4 py-1.5 bg-brand-600 text-white text-xs font-medium rounded-lg hover:bg-brand-700 transition-colors">
                                            Save
                                        </button>
                                        <button type="button" @click="editId = null" class="px-4 py-1.5 bg-white text-gray-600 text-xs font-medium rounded-lg border border-gray-200 hover:bg-gray-50 transition-colors">
                                            Cancel
                                        </button>
                                    </div>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @endif
        </div>
    </div>

    {{-- Add Participant Form --}}
    <div>
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden sticky top-6">
            <div class="px-6 py-4 border-b border-gray-50">
                <h2 class="font-semibold text-gray-900">Add Participant</h2>
                <p class="text-xs text-gray-400 mt-0.5">{{ ucfirst($tournament->format) }} format</p>
            </div>
            <form action="{{ route('tournaments.participants.store', $tournament) }}" method="POST" class="px-6 py-5 space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">
                        {{ $tournament->format === 'doubles' ? 'Team Name' : 'Player Name' }} <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="name" value="{{ old('name') }}"
                           placeholder="{{ $tournament->format === 'doubles' ? 'Team Alpha' : 'Juan Dela Cruz' }}"
                           class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/30 focus:border-brand-400 transition @error('name') border-red-300 @enderror">
                    @error('name') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Player 1 Full Name <span class="text-red-500">*</span></label>
                    <input type="text" name="player1_name" value="{{ old('player1_name') }}"
                           placeholder="First Last"
                           class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/30 focus:border-brand-400 transition @error('player1_name') border-red-300 @enderror">
                    @error('player1_name') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>

                @if($tournament->format === 'doubles')
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Player 2 Full Name</label>
                    <input type="text" name="player2_name" value="{{ old('player2_name') }}"
                           placeholder="First Last"
                           class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/30 focus:border-brand-400 transition">
                </div>
                @endif

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Contact <span class="text-gray-400 font-normal text-xs">(optional)</span></label>
                    <input type="text" name="contact" value="{{ old('contact') }}"
                           placeholder="Phone or email"
                           class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/30 focus:border-brand-400 transition">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Seed <span class="text-gray-400 font-normal text-xs">(optional)</span></label>
                    <input type="number" name="seed" value="{{ old('seed') }}" min="1" max="100"
                           class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/30 focus:border-brand-400 transition">
                </div>

                <button type="submit" class="w-full py-2.5 bg-brand-600 text-white text-sm font-medium rounded-xl hover:bg-brand-700 transition-colors">
                    Add Participant
                </button>
            </form>

                        {{-- Regenerate Schedule --}}
@if($participants->count() >= 2)
<div class="mt-6 bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
    <div class="flex items-center justify-between">
        <div>
            <h3 class="font-semibold text-gray-900 text-sm">Regenerate Schedule</h3>
            <p class="text-xs text-gray-400 mt-0.5">After adding or removing participants, regenerate the schedule to reflect changes.</p>
        </div>
        <form action="{{ route('tournaments.generate-schedule', $tournament) }}" method="POST">
            @csrf
            <button type="submit"
                    onclick="return confirm('This will delete all existing rounds and matches and regenerate. Continue?')"
                    class="inline-flex items-center gap-2 px-4 py-2 bg-brand-600 text-white text-sm font-medium rounded-lg hover:bg-brand-700 transition-colors">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                </svg>
                Regenerate Schedule
            </button>
        </form>
    </div>
</div>
@endif
        </div>

    </div>

</div>
@endsection