<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Event;
use Illuminate\Http\Request;
use App\Http\Requests\EventRequest;
use App\Http\Controllers\Controller;
use App\Models\Ticket;
use Illuminate\Support\Facades\Storage; 
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class EventController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $events = Event::all();
        $tickets = Ticket::all();
        $user = Auth::user();
        return view('events.index', [
            'events' => $events, 
            'tickets' => $tickets,
            'user' => $user

        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view ('events.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(EventRequest $request)
    {
        
        $user = Auth::user();
        
        $data = $request->validated();

        if($request->hasFile('bannier')){
            $data['bannier'] = $request->file('bannier')->store('events/banners','public');

        }
        $event = $user->events()->create($data);

        return redirect()->route('events.tickets.create', $event)->with('success', 'Événement créé avec succès');
        
    }

    /**
     * Display the specified resource.
     */
    public function show(Event $event)
    {
        $tickets = $event->tickets;
        return view('events.show', compact('event', 'tickets'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Event $event)
    {
        $event = Event::find($event->id);
        $user = Auth::user();

        return view('events.edit', [
            'event' => $event,
            'user' => $user
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(EventRequest $request, Event $event)
    {
        $data = $request->validated();

        if($request->hasFile('bannier')){
            if($event->bannier){
                Storage::disk('public')->delete($event->bannier);
            }

            $data['bannier'] = $request->file('bannier')->store('events/banners', 'public');
        }
        $event->update($data);
        return redirect()->route('events.index', $event)->with('success', 'Événement mis à jour');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Event $event)
    {
        $event->delete();
        return redirect()->route('events.index')->with('success', 'Suppression reussie');
    }

    public function published(Event $event)
    {
        $events = Event::where('status', 'published')->where('event_date','>=',now())->get();
        return view('events.published', compact('events'));
    }
}
