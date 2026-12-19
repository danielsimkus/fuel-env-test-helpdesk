<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Helpdesk</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-stone-50 text-stone-900">
<main class="mx-auto max-w-3xl p-8 space-y-8">
    <header class="flex items-baseline justify-between">
        <h1 class="text-3xl font-semibold">Helpdesk</h1>
        <p class="text-sm text-stone-500" data-auto-refresh>refreshes every 5 s</p>
    </header>

    <section class="grid grid-cols-2 gap-4 text-sm sm:grid-cols-4" id="health">
        <div class="border border-stone-300 p-3"><div class="text-stone-500">New</div><div class="text-2xl">{{ $counts['new'] ?? 0 }}</div></div>
        <div class="border border-stone-300 p-3"><div class="text-stone-500">Triaged</div><div class="text-2xl">{{ $counts['triaged'] ?? 0 }}</div></div>
        <div class="border border-stone-300 p-3"><div class="text-stone-500">Queue (redis)</div><div class="text-2xl" id="queue-size">{{ $queued }}</div></div>
        <div class="border border-stone-300 p-3"><div class="text-stone-500">Closed</div><div class="text-2xl">{{ $counts['closed'] ?? 0 }}</div></div>
        <div class="col-span-2 border border-stone-300 p-3" id="worker">Worker: {{ $workerHeartbeat ? 'last job '.\Illuminate\Support\Carbon::parse($workerHeartbeat)->diffForHumans() : 'has not run yet' }}</div>
        <div class="col-span-2 border border-stone-300 p-3" id="scheduler">Scheduler: {{ $schedulerHeartbeat ? 'last run '.\Illuminate\Support\Carbon::parse($schedulerHeartbeat)->diffForHumans() : 'has not run yet' }}</div>
    </section>

    @if (session('status'))
        <p class="border border-green-700 bg-green-50 p-3">{{ session('status') }}</p>
    @endif

    <form method="post" action="{{ route('tickets.store') }}" class="grid gap-2 border border-stone-300 p-4">
        @csrf
        <input name="requester" placeholder="Your name" class="border p-2" required>
        <input name="subject" placeholder="Subject (try the word 'outage')" class="border p-2" required>
        <textarea name="body" placeholder="What happened?" class="border p-2" required></textarea>
        <button class="bg-stone-900 p-2 text-white">Open ticket</button>
    </form>

    <table class="w-full text-left text-sm">
        <thead><tr class="border-b"><th class="py-2">#</th><th>Subject</th><th>Requester</th><th>Status</th><th>Priority</th></tr></thead>
        <tbody>
        @foreach ($tickets as $ticket)
            <tr class="border-b border-stone-200">
                <td class="py-2">{{ $ticket->id }}</td>
                <td>{{ $ticket->subject }}</td>
                <td>{{ $ticket->requester }}</td>
                <td>{{ $ticket->status->value }}</td>
                <td class="{{ $ticket->priority?->value === 'urgent' ? 'font-semibold text-red-700' : '' }}">{{ $ticket->priority?->value ?? '—' }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
</main>
</body>
</html>
