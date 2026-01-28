<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Event;
use App\Models\Participant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class CheckInController extends Controller
{
    use AuthorizesRequests;
    public function scanPage(Event $event)
    {
        
        
        $this->authorize('checkIn', $event);

        $totalParticipants = $event->participants()->where('status', 'confirmed')->count();
        $checkedIn = $event->participants()->whereNotNull('checked_in_at')->count();

        return view('events.check-in.scan', compact('event', 'totalParticipants', 'checkedIn'));
    }

    public function verify(Request $request, Event $event)
    {
        $this->authorize('checkIn', $event);
        $qrCode = $request->input('qr_code');

        $participant = Participant::where('qr_code', $qrCode)->where('event_id', $event->id)->with(['user', 'ticket'])->first();

        if (!$participant) {
            return response()->json([
                'success' => false,
                'message' => 'Ticket invalide ou non trouvé pour cet événement ',
                'status' => 'invalid',
            ]);
        }

        if ($participant->status !== 'confirmed') {
            return response()->json([
                'success' => false,
                'message' => 'Ce Ticket n\'est pas encore valide (paiement en attente)',
                'status' => 'not_confirmed',
                'participant' => [
                    'name' => $participant->name,
                    'email' => $participant->email,
                    'ticket_type' => $participant->ticket->name
                ]
            ]);
        }

        if ($participant->checked_in_at) {
            return response()->json([
                'success' => false,
                'message' => 'Ticket scannee deja',
                'status' => 'already_checked',
                'checked_in_at' => $participant->cheched_in_at->format('d/m/Y à H:i'),
                'participant' => [
                    'name' => $participant->name,
                    'email' => $participant->email,
                    'ticket_type' => $participant->ticket->name
                ]
            ]);
        }

        $participant->checked_in_at = Carbon::now();
        $participant->checked_in_by = Auth::id();
        $participant->is_checked = true;
        $participant->save();

        return response()->json([
            'success' => true,
            'message' => 'Ticket validé avec succès !',
            'status' => 'success',
            'participant' => [
                'name' => $participant->name,
                'email' => $participant->email,
                'ticket_type' => $participant->ticket->name
            ]
        ]);
    }

    public function history(Event $event)
    {
        $this->authorize('viewCheckInHistory', $event);

        $checkedInParticipants = $event->participants()->whereNotNull('checked_in_at')->with(['user', 'ticket'])->orderBy('checked_in_at', 'desc')->get();

        return view('events.check-in.history', compact('event', 'checkedInParticipants'));
    }
}
