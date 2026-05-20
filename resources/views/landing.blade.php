<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PicklePro — Tournament Management</title>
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
        .hero-gradient {
            background: linear-gradient(135deg, #14532d 0%, #15803d 40%, #16a34a 100%);
        }
        .card-hover {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .card-hover:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.08);
        }
        .fade-up {
            animation: fadeUp 0.6s ease both;
        }
        .fade-up-delay-1 { animation-delay: 0.1s; }
        .fade-up-delay-2 { animation-delay: 0.2s; }
        .fade-up-delay-3 { animation-delay: 0.3s; }
        .fade-up-delay-4 { animation-delay: 0.4s; }
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(20px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .ball-spin {
            animation: spin 8s linear infinite;
        }
        @keyframes spin {
            from { transform: rotate(0deg); }
            to   { transform: rotate(360deg); }
        }
    </style>
</head>
<body class="h-full bg-gray-50 text-gray-900">

{{-- ── Navbar ──────────────────────────────────────────────────────── --}}
<nav class="absolute top-0 left-0 right-0 z-20 px-6 py-4 flex items-center justify-between">
    <div class="flex items-center gap-3">
        <img src="{{ asset('logo.png') }}" alt="PicklePro" class="h-20 w-auto">
    </div>
   
</nav>

{{-- ── Hero ─────────────────────────────────────────────────────────── --}}
<section class="hero-gradient relative overflow-hidden min-h-screen flex items-center">

    {{-- Background decorations --}}
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        {{-- Large circle --}}
        <div class="absolute -top-32 -right-32 w-96 h-96 rounded-full bg-white opacity-5"></div>
        <div class="absolute -bottom-20 -left-20 w-80 h-80 rounded-full bg-white opacity-5"></div>
        {{-- Court lines --}}
        <div class="absolute bottom-0 left-0 right-0 h-64 opacity-10">
            <div class="absolute bottom-20 left-1/4 right-1/4 h-px bg-white"></div>
            <div class="absolute bottom-0 top-0 left-1/2 w-px bg-white"></div>
            <div class="absolute bottom-0 left-1/4 w-px h-full bg-white"></div>
            <div class="absolute bottom-0 right-1/4 w-px h-full bg-white"></div>
        </div>
        {{-- Spinning pickleball --}}
        <div class="absolute top-1/3 right-16 w-32 h-32 opacity-10 ball-spin">
            <svg viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                <circle cx="50" cy="50" r="48" stroke="white" stroke-width="2"/>
                <path d="M50 2 Q75 25 75 50 Q75 75 50 98" stroke="white" stroke-width="2" fill="none"/>
                <path d="M50 2 Q25 25 25 50 Q25 75 50 98" stroke="white" stroke-width="2" fill="none"/>
                <line x1="2" y1="50" x2="98" y2="50" stroke="white" stroke-width="2"/>
            </svg>
        </div>
    </div>

    <div class="relative z-10 max-w-6xl mx-auto px-6 py-32 grid lg:grid-cols-2 gap-16 items-center">

        {{-- Left: Text --}}
        <div>
        
            <h1 class="fade-up fade-up-delay-1 text-5xl font-bold text-white leading-tight mb-6">
                Run Your Tournament <br>
                <span class="text-brand-300">Like a Pro</span>
            </h1>
            <p class="fade-up fade-up-delay-2 text-brand-100 text-lg leading-relaxed mb-10 max-w-md">
                Manage participants, schedule matches, track scores, update standings, and run finals brackets — all in one clean system.
            </p>
            <div class="fade-up fade-up-delay-3 flex flex-wrap gap-4">
                <a href="{{ route('dashboard') }}"
                   class="bg-white text-brand-700 font-semibold px-7 py-3.5 rounded-xl hover:bg-brand-50 transition-colors shadow-lg text-sm">
                    Go to Dashboard →
                </a>
                <a href="{{ route('tournaments.create') }}"
                   class="bg-brand-500 bg-opacity-30 border border-white border-opacity-30 text-white font-semibold px-7 py-3.5 rounded-xl hover:bg-opacity-40 transition-colors text-sm">
                    + New Tournament
                </a>
            </div>
        </div>

        {{-- Right: Feature cards --}}
        <div class="fade-up fade-up-delay-4 grid grid-cols-2 gap-4">
            @php
            $features = [
                ['icon' => '🏆', 'title' => 'Tournaments',   'desc' => 'Create & manage multiple tournaments with different formats'],
                ['icon' => '👥', 'title' => 'Participants',   'desc' => 'Register singles & doubles players with seeding'],
                ['icon' => '📅', 'title' => 'Match Schedule', 'desc' => 'Schedule matches by round, court, and time'],
                ['icon' => '📊', 'title' => 'Live Standings', 'desc' => 'Auto-updated standings with wins, losses & points'],
            ];
            @endphp

            @foreach($features as $feature)
            <div class="bg-white bg-opacity-10 backdrop-blur-sm border border-white border-opacity-20 rounded-2xl p-5 card-hover">
                <div class="text-3xl mb-3">{{ $feature['icon'] }}</div>
                <div class="text-white font-semibold text-sm mb-1">{{ $feature['title'] }}</div>
                <div class="text-brand-200 text-xs leading-relaxed">{{ $feature['desc'] }}</div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ── Stats Bar ────────────────────────────────────────────────────── --}}
@php
$totalTournaments = \App\Models\Tournament::count();
$totalParticipants = \App\Models\Participant::count();
$totalMatches = \App\Models\TournamentMatch::count();
$ongoingTournaments = \App\Models\Tournament::where('status', 'ongoing')->count();
@endphp

<section class="bg-white border-b border-gray-100">
    <div class="max-w-6xl mx-auto px-6 py-8 grid grid-cols-2 md:grid-cols-4 gap-6 text-center">
        <div>
            <div class="text-3xl font-bold text-brand-600">{{ $totalTournaments }}</div>
            <div class="text-sm text-gray-500 mt-1">Tournaments</div>
        </div>
        <div>
            <div class="text-3xl font-bold text-brand-600">{{ $totalParticipants }}</div>
            <div class="text-sm text-gray-500 mt-1">Participants</div>
        </div>
        <div>
            <div class="text-3xl font-bold text-brand-600">{{ $totalMatches }}</div>
            <div class="text-sm text-gray-500 mt-1">Matches Played</div>
        </div>
        <div>
            <div class="text-3xl font-bold text-brand-600">{{ $ongoingTournaments }}</div>
            <div class="text-sm text-gray-500 mt-1">Live Now</div>
        </div>
    </div>
</section>

{{-- ── How It Works ─────────────────────────────────────────────────── --}}
<section class="max-w-6xl mx-auto px-6 py-20">
    <div class="text-center mb-14">
        <h2 class="text-3xl font-bold text-gray-900 mb-3">How It Works</h2>
        <p class="text-gray-500 text-sm">Get your tournament up and running in minutes</p>
    </div>

    <div class="grid md:grid-cols-4 gap-8">
        @php
        $steps = [
            ['step' => '01', 'icon' => '🏟️', 'title' => 'Create Tournament', 'desc' => 'Set up your tournament with format, dates, and location'],
            ['step' => '02', 'icon' => '👤', 'title' => 'Add Participants',   'desc' => 'Register all players or doubles teams with seeding'],
            ['step' => '03', 'icon' => '📋', 'title' => 'Schedule Matches',   'desc' => 'Create rounds and assign players to courts'],
            ['step' => '04', 'icon' => '🥇', 'title' => 'Track & Crown',      'desc' => 'Enter scores and let standings update automatically'],
        ];
        @endphp

        @foreach($steps as $step)
        <div class="text-center card-hover bg-white rounded-2xl p-6 border border-gray-100 shadow-sm">
            <div class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-brand-50 text-brand-600 font-mono text-xs font-bold mb-4">
                {{ $step['step'] }}
            </div>
            <div class="text-3xl mb-3">{{ $step['icon'] }}</div>
            <div class="font-semibold text-gray-900 mb-2 text-sm">{{ $step['title'] }}</div>
            <div class="text-gray-500 text-xs leading-relaxed">{{ $step['desc'] }}</div>
        </div>
        @endforeach
    </div>
</section>

{{-- ── CTA ──────────────────────────────────────────────────────────── --}}
<section class="max-w-6xl mx-auto px-6 pb-20">
    <div class="hero-gradient rounded-3xl px-10 py-16 text-center relative overflow-hidden">
        <div class="absolute -top-10 -right-10 w-40 h-40 rounded-full bg-white opacity-5"></div>
        <div class="absolute -bottom-10 -left-10 w-40 h-40 rounded-full bg-white opacity-5"></div>
        <div class="relative z-10">
            <div class="text-4xl mb-4">🏓</div>
            <h2 class="text-3xl font-bold text-white mb-3">Ready to Manage Your Tournament?</h2>
            <p class="text-brand-200 text-sm mb-8">Everything you need is already set up and waiting.</p>
            <a href="{{ route('dashboard') }}"
               class="inline-block bg-white text-brand-700 font-semibold px-10 py-3.5 rounded-xl hover:bg-brand-50 transition-colors shadow-lg text-sm">
                Open Dashboard →
            </a>
        </div>
    </div>
</section>

{{-- ── Footer ───────────────────────────────────────────────────────── --}}
<footer class="border-t border-gray-100 bg-white">
    <div class="max-w-6xl mx-auto px-6 py-6 flex items-center justify-between">
        <div class="flex items-center gap-2">
            <img src="{{ asset('logo.png') }}" alt="PicklePro" class="h-8 w-auto">
        </div>
        <p class="text-xs text-gray-400">© {{ date('Y') }} PicklePro. All rights reserved.</p>
    </div>
</footer>

</body>
</html>