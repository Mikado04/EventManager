<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CheckInController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\ParticipantController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\TicketController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::middleware('auth')->group(function(){
    Route::get('/events/{event}/check-in', [CheckInController::class, 'scanPage'])->name('events.check-in')->can('checkIn', 'event');

    Route::post('/events/{event}/check-in/verify', [CheckInController::class, 'verify'])->name('events.check-in.verify')->can('checkIn', 'event');

    Route::get('/events/{event}/check-in/history', [CheckInController::class, 'history'])->name('events.check-in.history')->can('viewCheckInHistory', 'event');
});

Route::get('/tickets/myTicket', [TicketController::class, 'myTicket'])->name('myTicket')->middleware('auth');

Route::get('/participants/{participant}/success', [ParticipantController::class, 'success'])->middleware('auth')->name('participants.success');

Route::get('/events/published', [EventController::class, 'published'])->name('events.published');
Route::get('/payments/{ticket}/{participant}/{payment}', [PaymentController::class, 'index'])->name('payments.ticket');
    
// Route::get('/tickets/{ticket}/pay', [PaymentController::class, 'index'])->name('tickets.pay')->middleware('auth');
    
    
// Route::get
Route::resource('events', EventController::class)->middleware('auth');
Route::resource('tickets', TicketController::class)->middleware('auth')->except(['create', 'store','index']);
Route::resource('participants', ParticipantController::class)->middleware('auth');
Route::resource('payments', PaymentController::class)->middleware('auth');

Route::prefix('auth')->name('auth.')->controller(AuthController::class)->group(function (){
    Route::get('/register','register')->name('register');
    Route::post('/register','doRegister');
    Route::get('/login','login')->name('login');
    Route::get('/profile','profile')->name('profile');
    Route::delete('/profile','deleteProfile');
    Route::put('/profile','profileUpdate')->name('profile.update');
    Route::put('/profile/password','passwordUpdate')->name('password.update');
    Route::post('/login','doLogin');
    Route::delete('/profile','logout')->name('logout');

});

Route::match(['post','get'],'/kkiapay/callback', [PaymentController::class, 'callback'])->name('kkiapay.callback');
Route::get('/kkiapay/redirect/{transaction_id}', [PaymentController::class, 'redirectAfterPayment']);

Route::get('/tickets/{ticket}/participants', [ParticipantController::class, 'create'])->name('tickets.participants.create');
Route::get('/participants/{participant}/success', [ParticipantController::class, 'success'])
    ->name('participants.success');

// Création de tickets POUR un événement
Route::get('/events/{event}/tickets/create', [TicketController::class, 'create'])
    ->name('events.tickets.create')
    ->middleware('auth');

// Enregistrement du ticket
Route::post('/tickets', [TicketController::class, 'store'])
    ->name('tickets.store')
    ->middleware('auth');
Route::get('/events/{event}/tickets', [TicketController::class, 'index'])
    ->name('events.tickets.index')
    ->middleware('auth');








