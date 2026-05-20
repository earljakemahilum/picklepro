<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $tournament->name }} — Print</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: sans-serif; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body class="p-8">
    <div class="no-print mb-6">
        <button onclick="window.print()" class="px-4 py-2 bg-green-600 text-white rounded-lg text-sm">Print</button>
        <button onclick="window.close()" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg text-sm ml-2">Close</button>
    </div>

    <h1 class="text-2xl font-bold text-gray-900 mb-1">{{ $tournament->name }}</h1>
    <p class="text-sm text-gray-500 mb-6">{{ $tournament->venue }} · {{ $tournament->start_date->format('M j, Y') }}</p>

    {{-- Participants --}}
    <h2 class="text-lg font-semibold mb-3">Participants ({{ $tournament->participants->count() }})</h2>
    <table class="w-full text-sm border border-gray-200 mb-8">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-4 py-2 text-left">#</th>
                <th class="px-4 py-2 text-left">Name</th>
                <th class="px-4 py-2 text-left">Player 1</th>
                <th class="px-4 py-2 text-left">Player 2</th>
            </tr>
        </thead>
        <tbody>
            @foreach($tournament->participants as $i => $p)
            <tr class="border-t border-gray-100">
                <td class="px-4 py-2">{{ $i + 1 }}</td>
                <td class="px-4 py-2 font-medium">{{ $p->name }}</td>
                <td class="px-4 py-2">{{ $p->player1_name }}</td>
                <td class="px-4 py-2">{{ $p->player2_name ?? '—' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{-- Standings --}}
    @if($tournament->standings->isNotEmpty())
    <h2 class="text-lg font-semibold mb-3">Standings</h2>
    <table class="w-full text-sm border border-gray-200 mb-8">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-4 py-2 text-left">Rank</th>
                <th class="px-4 py-2 text-left">Team</th>
                <th class="px-4 py-2 text-center">W</th>
                <th class="px-4 py-2 text-center">L</th>
                <th class="px-4 py-2 text-center">Pts For</th>
                <th class="px-4 py-2 text-center">Pts Against</th>
            </tr>
        </thead>
        <tbody>
            @foreach($tournament->standings->sortBy('rank') as $s)
            <tr class="border-t border-gray-100">
                <td class="px-4 py-2">{{ $s->rank ?? '—' }}</td>
                <td class="px-4 py-2 font-medium">{{ $s->participant->name }}</td>
                <td class="px-4 py-2 text-center">{{ $s->wins }}</td>
                <td class="px-4 py-2 text-center">{{ $s->losses }}</td>
                <td class="px-4 py-2 text-center">{{ $s->points_for }}</td>
                <td class="px-4 py-2 text-center">{{ $s->points_against }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @endif
</body>
</html>