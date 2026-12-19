<?php

namespace App\Http\Controllers;

use App\Enums\TicketStatus;
use App\Jobs\TriageTicket;
use App\Models\Ticket;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Queue;
use Illuminate\View\View;

class TicketController extends Controller
{
    public function index(): View
    {
        return view('tickets.index', [
            'tickets' => Ticket::query()->latest('id')->get(),
            'counts' => Ticket::query()->toBase()->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status'),
            'workerHeartbeat' => Cache::get('heartbeat:worker'),
            'schedulerHeartbeat' => Cache::get('heartbeat:scheduler'),
            'queued' => Queue::size(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'requester' => ['required', 'string', 'max:100'],
            'subject' => ['required', 'string', 'max:200'],
            'body' => ['required', 'string', 'max:5000'],
        ]);

        TriageTicket::dispatch(Ticket::create($validated + ['status' => TicketStatus::New]));

        return redirect()->route('tickets.index')->with('status', 'Ticket received. The triage worker will pick it up shortly.');
    }
}
