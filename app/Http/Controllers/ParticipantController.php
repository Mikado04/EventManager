<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\Payment;
use App\Models\Participant;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\ParticipantRequest;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class ParticipantController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Ticket $ticket)
    {

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Ticket $ticket)
    {
        $participants = $ticket->participants;
        return view('participants.create', compact('ticket', 'participants'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ParticipantRequest $request)
    {
        $ticket = Ticket::findOrFail($request->ticket_id);

        $participant = Participant::create([
            'event_id' => $request->event_id,
            'ticket_id' => $request->ticket_id,
            'user_id' => Auth::id(),
            'name' => Auth::user()->name,
            'email' => Auth::user()->email,
            'status' => ((int) $ticket->price === 0) ? 'confirmed' : 'pending',
            'is_checked' => false,
            'qr_code' => Str::uuid(),
        ]);



        if ($ticket->price > 0) {

            $payment = Payment::create([
                'user_id' => $participant->user_id ?? Auth::user()->id,
                'participant_id' => $participant->id,
                'ticket_id' => $ticket->id,
                'amount' => $ticket->price,
                'currency' => 'XOF',
                'provider' => 'kkiapay',
                'status' => 'pending',
                'reference' => Str::uuid(),
                'payment_method' => 'momo',
            ]);
            return redirect()->route('payments.ticket', ['ticket' => $ticket->id, 'participant' => $participant->id, 'payment' =>$payment]);
        }
        $ticket->increment('sold');
        return redirect()->route('participants.success', $participant)->with('success', 'Ticket pris avec succès !');

    }

    /**
     * Display the specified resource.
     */
    public function show(Participant $participant)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Participant $participant)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Participant $participant)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Participant $participant)
    {
        //
    }

    public function success(Participant $participant)
    {
        $qr_code = QrCode::size(250)->generate($participant->qr_code);
        return view('participants.success', compact('qr_code', 'participant'));

    }
}
