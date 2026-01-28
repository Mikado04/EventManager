<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Ticket;
use App\Models\Participant;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\TicketRequest;
use Illuminate\Support\Facades\Auth;

class TicketController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Event $event)
    {
         return view('tickets.index', [
        'event' => $event,
        'tickets' => $event->tickets
    ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Event $event)
    {

        return view('tickets.create', compact('event'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(TicketRequest $request)
    {
        $data = $request->validated();
        $event = Event::findOrFail(($data['event_id']));
        $ticket = $event->tickets()->create($data);
        
       
        return redirect()->route('events.tickets.index', $event)->with('success', 'Événement créé avec succès');
    }

    /**
     * Display the specified resource.
     */
    public function show(Ticket $ticket)
    {
        
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Ticket $ticket)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Ticket $ticket)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Ticket $ticket)
    {
        //
    }

    public function myTicket()
    {

        $participants = Auth::user()->participants()->with(['ticket.event'])->where('status','confirmed')->orderBy('created_at','desc')->get();

    return view('tickets.myTicket', compact('participants'));
    }
}
