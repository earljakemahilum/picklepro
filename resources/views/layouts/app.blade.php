<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'PicklePro') — Tournament Management</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('icon.ico') }}">

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600;700&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">

    {{-- Tailwind CDN --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['DM Sans', 'sans-serif'],
                        mono: ['DM Mono', 'monospace'],
                    },
                    colors: {
                        brand: {
                            50:  '#f0fdf4',
                            100: '#dcfce7',
                            200: '#bbf7d0',
                            300: '#86efac',
                            400: '#4ade80',
                            500: '#22c55e',
                            600: '#16a34a',
                            700: '#15803d',
                            800: '#166534',
                            900: '#14532d',
                        },
                        court: '#1a2e1a',
                    }
                }
            }
        }
    </script>

    {{-- Alpine.js --}}
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        body { font-family: 'DM Sans', sans-serif; }
        .sidebar-link.active { background: rgba(34,197,94,0.12); color: #16a34a; font-weight: 600; }
        .sidebar-link.active .link-icon { color: #16a34a; }
        .data-table th { font-size: 0.7rem; text-transform: uppercase; letter-spacing: 0.08em; color: #6b7280; font-weight: 600; }
        .score-badge { font-family: 'DM Mono', monospace; }
        @media print { .no-print { display: none !important; } }
        .court-pill { background: #f0fdf4; border: 1px solid #bbf7d0; color: #15803d; }
        .rank-gold   { background: #fef9c3; color: #854d0e; border: 1px solid #fde047; }
        .rank-silver { background: #f3f4f6; color: #374151; border: 1px solid #d1d5db; }
        .rank-bronze { background: #fff7ed; color: #9a3412; border: 1px solid #fed7aa; }
        .progress-bar { transition: width 0.6s ease; }
        .flash-success { animation: slideDown 0.35s ease; }
        @keyframes slideDown { from { opacity:0; transform:translateY(-8px); } to { opacity:1; transform:none; } }
    </style>
</head>
<body class="h-full bg-gray-50 text-gray-900">

<div class="flex h-full min-h-screen" x-data="{ sidebarOpen: true }">

    {{-- ── Sidebar ──────────────────────────────────────────────────── --}}
    <aside :class="sidebarOpen ? 'w-60' : 'w-16'"
           class="no-print flex-shrink-0 bg-white border-r border-gray-100 flex flex-col transition-all duration-200 shadow-sm">

        {{-- Logo --}}
        <div class="flex items-center gap-3 px-4 py-5 border-b border-gray-100">
            
                <img src="{{ asset('logo.png') }}" alt="Logo" style="height: 90px; width: auto; display: block;">
              
           
        </div>

        {{-- Nav --}}
        <nav class="flex-1 px-2 py-4 space-y-1 overflow-y-auto">
            @php
               $nav = [
                ['route' => 'dashboard',           'label' => 'Dashboard',    'icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6'],
               ['route' => 'tournaments.index',   'label' => 'Tournaments',  'icon' => 'M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z'],
            ];

            $allTournaments = \App\Models\Tournament::orderBy('start_date', 'desc')->get();
            @endphp

            @foreach($nav as $item)
            <a href="{{ route($item['route']) }}"
               class="sidebar-link flex items-center gap-3 px-3 py-2 rounded-lg text-sm text-gray-600 hover:bg-gray-50 hover:text-gray-900 transition-colors {{ request()->routeIs($item['route']) ? 'active' : '' }}">
                <svg class="link-icon w-5 h-5 flex-shrink-0 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="{{ $item['icon'] }}"/>
                </svg>
                <span x-show="sidebarOpen" class="truncate">{{ $item['label'] }}</span>
            </a>
            @endforeach
            {{-- All Tournaments List --}}
@if($allTournaments->isNotEmpty())
<div class="pt-2">
    <p x-show="sidebarOpen"
       class="px-3 text-xs font-semibold text-gray-400 uppercase tracking-widest mb-1">
        Tournaments
    </p>
</div>
@foreach($allTournaments as $t)
<a href="{{ route('tournaments.show', $t) }}"
   class="sidebar-link flex items-center gap-3 px-3 py-2 rounded-lg text-sm text-gray-600 hover:bg-gray-50 hover:text-gray-900 transition-colors {{ request()->routeIs('tournaments.*') && isset($tournament) && $tournament->id === $t->id ? 'active' : '' }}">
    <div class="w-5 h-5 flex-shrink-0 flex items-center justify-center">
        <span class="w-2 h-2 rounded-full flex-shrink-0
            {{ $t->status === 'ongoing' ? 'bg-emerald-400' :
               ($t->status === 'completed' ? 'bg-gray-300' : 'bg-amber-400') }}">
        </span>
    </div>
    <span x-show="sidebarOpen" class="truncate text-xs">{{ $t->name }}</span>
</a>

{{-- Sub-links when this tournament is active --}}
@if(isset($tournament) && $tournament->id === $t->id)
@php
    $tournamentNav = [
        ['route' => 'tournaments.participants.index', 'label' => 'Participants', 'icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z'],
        ['route' => 'tournaments.matches.index',      'label' => 'Schedule',     'icon' => 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z'],
        ['route' => 'tournaments.standings.index',    'label' => 'Standings',    'icon' => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z'],
        ['route' => 'tournaments.brackets.index',     'label' => 'Finals',       'icon' => 'M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z'],
    ];
@endphp
@foreach($tournamentNav as $item)
<a href="{{ route($item['route'], $t) }}"
   class="sidebar-link flex items-center gap-3 pl-8 pr-3 py-1.5 rounded-lg text-xs text-gray-500 hover:bg-gray-50 hover:text-gray-900 transition-colors {{ request()->routeIs($item['route']) ? 'active' : '' }}">
    <svg class="link-icon w-4 h-4 flex-shrink-0 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
        <path stroke-linecap="round" stroke-linejoin="round" d="{{ $item['icon'] }}"/>
    </svg>
    <span x-show="sidebarOpen" class="truncate">{{ $item['label'] }}</span>
</a>
@endforeach
@endif

@endforeach
@endif

            
        </nav>

        {{-- Collapse toggle --}}
        <div class="border-t border-gray-100 p-2">
            <button @click="sidebarOpen = !sidebarOpen"
                    class="w-full flex items-center justify-center p-2 rounded-lg text-gray-400 hover:bg-gray-50 hover:text-gray-600 transition-colors">
                <svg class="w-4 h-4" :class="sidebarOpen ? '' : 'rotate-180'" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 19l-7-7 7-7m8 14l-7-7 7-7"/>
                </svg>
            </button>
        </div>
    </aside>

    {{-- ── Main Content ──────────────────────────────────────────────── --}}
    <div class="flex-1 flex flex-col min-w-0 overflow-hidden">

        {{-- Topbar --}}
        <header class="no-print bg-white border-b border-gray-100 px-6 py-3 flex items-center justify-between flex-shrink-0">
            <div>
                <h1 class="font-semibold text-gray-900 text-base">@yield('page-title', 'Dashboard')</h1>
                @hasSection('breadcrumb')
                <p class="text-xs text-gray-400 mt-0.5">@yield('breadcrumb')</p>
                @endif
            </div>
            <div class="flex items-center gap-3">
                @yield('header-actions')
                <div class="w-8 h-8 rounded-full bg-brand-100 flex items-center justify-center">
                    <span class="text-xs font-semibold text-brand-700">A</span>
                </div>
            </div>
        </header>

        {{-- Flash messages --}}
        @if(session('success'))
        <div class="no-print flash-success mx-6 mt-4 bg-brand-50 border border-brand-200 text-brand-800 rounded-xl px-4 py-3 flex items-center gap-3 text-sm"
             x-data x-init="setTimeout(() => $el.remove(), 4000)">
            <svg class="w-4 h-4 text-brand-500 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
            {{ session('success') }}
        </div>
        @endif

        @if(session('error'))
        <div class="no-print flash-success mx-6 mt-4 bg-red-50 border border-red-200 text-red-800 rounded-xl px-4 py-3 flex items-center gap-3 text-sm"
             x-data x-init="setTimeout(() => $el.remove(), 5000)">
            <svg class="w-4 h-4 text-red-500 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            {{ session('error') }}
        </div>
        @endif

        {{-- Page content --}}
        <main class="flex-1 overflow-y-auto p-6">
            @yield('content')
        </main>
    </div>
</div>

</body>
</html>