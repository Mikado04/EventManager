<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\Payment;
use App\Models\Participant;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Services\KkiapayService;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Ticket $ticket, $participant)
    {
        $participant = Participant::findOrFail($participant);

    $payment = Payment::where('participant_id', $participant->id)
        ->where('status', 'pending')
        ->latest()
        ->first();

    if (!$payment) {
        abort(404, 'Payment not found');
    }

        return view('payments.index', ['ticket' => $ticket, 'participant' => $participant, 'payment' => $payment ]);
    }

    public function callback(Request $request)
    {
        Log::info('KKIAPAY CALLBACK', $request->all());
    //     Log::info('Config check', [
    //     'private_key' => config('services.kkiapay.private_key'),
    //     'base_url' => config('services.kkiapay.base_url'),
    // ]);

        $transactionId = $request->input('transaction_id');

        if(!$transactionId) {
            return response()->json(['error' => 'Missing transaction_id'], 400);
        }

        $existingPayment = Payment::where('provider_transaction_id', $transactionId)->first();
    
    if($existingPayment && $existingPayment->status === 'success'){
        return response()->json(['message' => 'Already processed'], 200);
    }

        try {
            $transaction = KkiapayService::verifyTransaction($transactionId);
            Log::info('Transaction verified', ['transaction' => $transaction]);
        }catch(\Exception $e){
            Log::error('Kkiapay verify failed', ['Error' => $e->getMessage()]);
            return response()->json(['error' => 'Verification failed'], 500);
        }

        if(!isset($transaction['status']) || $transaction['status'] !== 'SUCCESS'){
        return response()->json(['message'=> 'Payment not successful'], 400);
    }
    // Cherche le payment par montant et statut pending (le plus récent)

         $payment = Payment::with(['participant', 'ticket'])
        ->where('amount', (int)$transaction['amount'])
        ->where('status', 'pending')
        ->where('currency', 'XOF')
        ->orderBy('created_at', 'desc')
        ->first();

        if(!$payment){
            Log::error('Payment not found', [
            'amount' => $transaction['amount'],
            'transaction' => $transaction
        ]);
            return response()->json(['error' => 'Payment not found'], 400);
        }

        

        $payment->update([
            'status' => 'success',
            'paid_at' => now(),
            'provider_transaction_id' => $transactionId,
        ]);

        $payment->participant->update(['status' => 'confirmed']);
        $payment->ticket->increment('sold');

        $participant = Participant::findOrFail( $payment->participant_id);

        return redirect()->route('participants.success', $participant)->with('success', 'Ticket pris avec succès !');
        // response()->json(['status' => 'ok']);

    }
    public function redirectAfterPayment($transactionId)
{
    // Ici tu peux chercher le participant par transaction_id si nécessaire
    // ou juste afficher un message "Merci pour votre paiement"
    return view('payments.success');
}


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Payment $payment)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Payment $payment)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Payment $payment)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Payment $payment)
    {
        //
    }
}
