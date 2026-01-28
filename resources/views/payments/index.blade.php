@extends('layouts.app')

@section('title', 'Paiement - ' . $ticket->event->title)

@section('content')
<div class="min-h-screen bg-linear-to-br from-blue-50 via-purple-50 to-pink-50 py-16 px-4">
    <div class="max-w-4xl mx-auto">
        <!-- Header -->
        <div class="text-center mb-12">
            <div class="inline-flex items-center gap-2 bg-linear-to-r from-blue-500 to-purple-500 text-white px-6 py-2 rounded-full text-sm font-semibold mb-4 shadow-lg">
                <i class="fa-solid fa-lock"></i>
                <span>Paiement Sécurisé</span>
            </div>
            <h1 class="text-5xl font-extrabold text-transparent bg-clip-text bg-linear-to-r from-primaire-0 to-cta-0 mb-3">
                Finaliser votre réservation
            </h1>
            <p class="text-xl text-secondaire-0/70">
                Plus qu'une étape pour obtenir votre ticket !
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Récapitulatif de la commande -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Informations de l'événement -->
                <div class="bg-white rounded-2xl shadow-xl overflow-hidden border border-gray-200">
                    <div class="bg-linear-to-r from-primaire-0 to-cta-0 px-6 py-4">
                        <h2 class="text-xl font-bold text-white flex items-center gap-2">
                            Détails de l'événement
                        </h2>
                    </div>
                    
                    <div class="p-6">
                        <div class="flex items-start gap-4 mb-6">
                            @if($ticket->event->bannier)
                                <img src="{{ asset('storage/' . $ticket->event->bannier) }}" 
                                     alt="{{ $ticket->event->title }}" 
                                     class="w-24 h-24 object-cover rounded-xl shadow-md">
                            @else
                                <div class="w-24 h-24 bg-linear-to-br from-primaire-200 to-secondaire-200 rounded-xl flex items-center justify-center shadow-md">
                                    <i class="fa-solid fa-calendar-days text-3xl text-primaire-0/30"></i>
                                </div>
                            @endif
                            
                            <div class="flex-1">
                                <h3 class="text-2xl font-bold text-primaire-0 mb-2">
                                    {{ $ticket->event->title }}
                                </h3>
                                <div class="space-y-2 text-sm text-secondaire-0/70">
                                    <div class="flex items-center gap-2">
                                        <i class="fa-solid fa-location-dot text-orange-500"></i>
                                        <span>{{ $ticket->event->location }}</span>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <i class="fa-solid fa-calendar text-blue-500"></i>
                                        <span>{{ \Carbon\Carbon::parse($ticket->event->event_date)->locale('fr')->isoFormat('dddd D MMMM YYYY') }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Type de ticket -->
                        @php
                            $ticketColor = match($ticket->name) {
                                'gratuit' => ['bg' => 'bg-blue-50', 'text' => 'text-blue-700', 'border' => 'border-blue-500'],
                                'standard' => ['bg' => 'bg-green-50', 'text' => 'text-green-700', 'border' => 'border-green-500'],
                                'vip' => ['bg' => 'bg-purple-50', 'text' => 'text-purple-700', 'border' => 'border-purple-500'],
                                'gold' => ['bg' => 'bg-yellow-50', 'text' => 'text-yellow-700', 'border' => 'border-yellow-500'],
                                default => ['bg' => 'bg-gray-50', 'text' => 'text-gray-700', 'border' => 'border-gray-500']
                            };
                        @endphp

                        <div class="{{ $ticketColor['bg'] }} {{ $ticketColor['border'] }} border-2 rounded-xl p-4">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-xs text-secondaire-0/60 mb-1">Type de ticket</p>
                                    <p class="text-lg font-bold {{ $ticketColor['text'] }} uppercase">
                                        <i class="fa-solid fa-ticket mr-2"></i>
                                        {{ $ticket->name }}
                                    </p>
                                </div>
                                <div class="text-right">
                                    <p class="text-xs text-secondaire-0/60 mb-1">Prix</p>
                                    <p class="text-2xl font-bold {{ $ticketColor['text'] }}">
                                        @if($ticket->price > 0)
                                            {{ number_format($ticket->price, 0, ',', ' ') }} <span class="text-sm">FCFA</span>
                                        @else
                                            <span class="text-green-600">Gratuit</span>
                                        @endif
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Informations du participant -->
                <div class="bg-white rounded-2xl shadow-xl overflow-hidden border border-gray-200">
                    <div class="bg-linear-to-r from-green-500 to-teal-500 px-6 py-4">
                        <h2 class="text-xl font-bold text-white flex items-center gap-2">
                            Informations du participant
                        </h2>
                    </div>
                    
                    <div class="p-6">
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <p class="text-xs text-secondaire-0/60 mb-1">Nom complet</p>
                                <p class="font-semibold text-secondaire-0">{{ $participant->name }}</p>
                            </div>
                            <div>
                                <p class="text-xs text-secondaire-0/60 mb-1">Email</p>
                                <p class="font-semibold text-secondaire-0">{{ $participant->email }}</p>
                            </div>
                            <div>
                                
                            </div>
                            <div>
                                <p class="text-xs text-secondaire-0/60 mb-1">Statut</p>
                                <span class="inline-flex items-center gap-1 bg-yellow-500 text-white text-xs font-bold px-3 py-1 rounded-full">
                                    <i class="fa-solid fa-clock"></i>
                                    En attente de paiement
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Zone de paiement KKiaPay -->
                @if($ticket->price > 0)
                    <div id="payment-section" class="bg-white rounded-2xl shadow-xl overflow-hidden border border-gray-200">
                        <div class="bg-linear-to-r from-purple-500 to-pink-500 px-6 py-4">
                            <h2 class="text-xl font-bold text-white flex items-center gap-2">
                                Procéder au paiement
                            </h2>
                        </div>
                        
                        <div class="p-8 text-center">
                            <div class="mb-6">
                                <div class="inline-flex items-center gap-3 bg-purple-50 px-6 py-3 rounded-xl border-2 border-purple-200">
                                    <i class="fa-solid fa-credit-card text-3xl text-purple-600"></i>
                                    <div class="text-left">
                                        <p class="text-xs text-secondaire-0/60">Montant à payer</p>
                                        <p class="text-3xl font-bold text-purple-600">
                                            {{ number_format($ticket->price, 0, ',', ' ') }} <span class="text-lg">FCFA</span>
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <!-- Widget KKiaPay -->
                            <div class="flex justify-center">
                                <kkiapay-widget
                                    amount="{{ (int) $ticket->price }}"
                                    key="ef6aad30f79c11f0837e2fc2dcae2a3f"
                                    sandbox="true"
                                    paymentmethod="momo"
                                    callback="{{ url('/kkiapay/callback') }}"
                                    redirect="{{ route('participants.success', $participant->id) }}"
                                    data='{"ticket_id": {{ $ticket->id }}, "participant_id": {{ $participant->id }}, "reference":"{{ $payment->reference }}"}'>
                                </kkiapay-widget>
                            </div>

                            <div class="mt-6 p-4 bg-blue-50 border-l-4 border-blue-500 rounded-lg text-left">
                                <div class="flex items-start gap-3">
                                    <i class="fa-solid fa-info-circle text-xl text-blue-600 mt-1"></i>
                                    <div class="text-sm text-blue-800">
                                        <p class="font-bold mb-1">Moyens de paiement acceptés</p>
                                        <p>Mobile Money (MTN, Moov, Togocom)</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @else
                    <!-- Ticket gratuit -->
                    <div class="bg-white rounded-2xl shadow-xl overflow-hidden border border-green-200">
                        <div class="bg-linear-to-r from-green-500 to-teal-500 px-6 py-4">
                            <h2 class="text-xl font-bold text-white flex items-center gap-2">
                                <i class="fa-solid fa-gift"></i>
                                Ticket Gratuit
                            </h2>
                        </div>
                        
                        <div class="p-8 text-center">
                            <i class="fa-solid fa-check-circle text-6xl text-green-600 mb-4"></i>
                            <h3 class="text-2xl font-bold text-green-600 mb-2">
                                Réservation confirmée !
                            </h3>
                            <p class="text-secondaire-0/70 mb-6">
                                Votre ticket gratuit a été automatiquement confirmé.
                            </p>
                            <a href="{{ route('participants.success', $participant->id) }}" 
                                class="inline-flex items-center gap-2 px-8 py-4 bg-linear-to-r from-green-500 to-teal-500 text-white font-semibold rounded-xl hover:shadow-xl hover:scale-105 transition-all duration-300">
                                Voir mon ticket
                                <i class="fa-solid fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Sidebar récapitulatif -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-2xl shadow-xl overflow-hidden border border-gray-200 sticky top-24">
                    <div class="bg-linear-to-r from-gray-700 to-gray-900 px-6 py-4">
                        <h2 class="text-lg font-bold text-white flex items-center gap-2">
                            Récapitulatif
                        </h2>
                    </div>
                    
                    <div class="p-6 space-y-4">
                        <!-- Ligne de prix -->
                        <div class="flex justify-between items-center pb-4 border-b border-gray-200">
                            <span class="text-secondaire-0/70">Ticket {{ $ticket->name }}</span>
                            <span class="font-semibold text-secondaire-0">
                                {{ number_format($ticket->price, 0, ',', ' ') }} FCFA
                            </span>
                        </div>

                        <!-- Frais (si applicable) -->
                        <div class="flex justify-between items-center pb-4 border-b border-gray-200">
                            <span class="text-secondaire-0/70">Frais de service</span>
                            <span class="font-semibold text-green-600">Gratuit</span>
                        </div>

                        <!-- Total -->
                        <div class="bg-linear-to-r from-primaire-50 to-cta-50 rounded-xl p-4">
                            <div class="flex justify-between items-center">
                                <span class="text-lg font-bold text-secondaire-0">Total à payer</span>
                                <span class="text-2xl font-bold text-primaire-0">
                                    {{ number_format($ticket->price, 0, ',', ' ') }} <span class="text-sm">FCFA</span>
                                </span>
                            </div>
                        </div>

                        <!-- Garanties -->
                        <div class="pt-4 space-y-3 text-sm text-secondaire-0/70">
                            <div class="flex items-start gap-2">
                                <i class="fa-solid fa-shield-halved text-green-600 mt-1"></i>
                                <span>Paiement 100% sécurisé</span>
                            </div>
                            <div class="flex items-start gap-2">
                                <i class="fa-solid fa-ticket text-blue-600 mt-1"></i>
                                <span>Ticket envoyé instantanément</span>
                            </div>
                            <div class="flex items-start gap-2">
                                <i class="fa-solid fa-headset text-purple-600 mt-1"></i>
                                <span>Support disponible 24/7</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Aide -->
                <div class="mt-6 bg-blue-50 border-l-4 border-blue-500 rounded-xl p-4">
                    <h3 class="font-bold text-blue-900 mb-2 flex items-center gap-2">
                        <i class="fa-solid fa-question-circle"></i>
                        Besoin d'aide ?
                    </h3>
                    <p class="text-sm text-blue-800 mb-3">
                        Notre équipe est là pour vous assister
                    </p>
                    <div class="space-y-2 text-sm text-blue-800">
                        <div class="flex items-center gap-2">
                            <i class="fa-solid fa-envelope"></i>
                            <span>amichee98@gmail.com</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <i class="fa-solid fa-phone"></i>
                            <span>+229 01 58 50 85 60</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Loading overlay -->
<div id="loading-overlay" class="fixed inset-0 bg-black/50 backdrop-blur-sm z-50 hidden flex items-center justify-center">
    <div class="bg-white rounded-2xl p-8 text-center max-w-md">
        <div class="animate-spin w-16 h-16 border-4 border-primaire-200 border-t-primaire-0 rounded-full mx-auto mb-4"></div>
        <h3 class="text-xl font-bold text-primaire-0 mb-2">Traitement en cours...</h3>
        <p class="text-secondaire-0/70">Veuillez patienter pendant la vérification du paiement</p>
    </div>
</div>

<script src="https://cdn.kkiapay.me/k.js"></script>
<script>
    // Afficher le loading lors du traitement
    function showLoading() {
        document.getElementById('loading-overlay').classList.remove('hidden');
    }

    function hideLoading() {
        document.getElementById('loading-overlay').classList.add('hidden');
    }

    // Écoute des événements KKiaPay
    addSuccessListener((response) => {
        console.log('SUCCESS:', response);
        showLoading();
        
        // Afficher une notification de succès
        setTimeout(() => {
            hideLoading();
            // Redirection vers la page de succès
            window.location.href = "{{ route('participants.success', $participant->id) }}";
        }, 2000);
    });

    addFailedListener((error) => {
        console.log('FAILED:', error);
        hideLoading();
        
        // Afficher une notification d'erreur élégante
        const errorDiv = document.createElement('div');
        errorDiv.className = 'fixed top-24 right-4 bg-red-500 text-white px-6 py-4 rounded-xl shadow-2xl flex items-start gap-3 border-l-4 border-red-700 z-50 animate-slideIn';
        errorDiv.innerHTML = `
            <i class="fa-solid fa-circle-exclamation text-2xl mt-1"></i>
            <div>
                <strong class="font-bold block mb-1">Paiement échoué</strong>
                <span class="block text-sm">Une erreur est survenue lors du paiement. Veuillez réessayer.</span>
            </div>
            <button onclick="this.parentElement.remove()" class="text-white/80 hover:text-white">
                <i class="fa-solid fa-xmark"></i>
            </button>
        `;
        document.body.appendChild(errorDiv);
        
        // Auto-suppression après 5 secondes
        setTimeout(() => {
            errorDiv.style.opacity = '0';
            errorDiv.style.transform = 'translateX(400px)';
            setTimeout(() => errorDiv.remove(), 300);
        }, 5000);
    });

    // Animation pour les notifications
    const style = document.createElement('style');
    style.textContent = `
        @keyframes slideIn {
            from {
                transform: translateX(400px);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
        .animate-slideIn {
            animation: slideIn 0.5s ease-out;
        }
    `;
    document.head.appendChild(style);
</script>
@endsection