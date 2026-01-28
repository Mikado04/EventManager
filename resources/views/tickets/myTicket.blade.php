@extends('layouts.app')

@section('title', 'Mes Tickets')

@section('content')
<div class="min-h-screen bg-linear-to-br from-blue-50 via-purple-50 to-pink-50 py-16 px-4">
    <div class="max-w-6xl mx-auto">
        <!-- Header -->
        <div class="text-center mb-12">
            <div class="inline-flex items-center gap-2 bg-linear-to-r from-primaire-0 to-cta-0 text-white px-6 py-2 rounded-full text-sm font-semibold mb-4 shadow-lg animate-bounce">
                <i class="fa-solid fa-ticket"></i>
                <span>Mon Portefeuille</span>
            </div>
            <h1 class="text-5xl font-extrabold text-transparent bg-clip-text bg-linear-to-r from-primaire-0 to-cta-0 mb-3">
                Mes Tickets
            </h1>
            <p class="text-xl text-secondaire-0/70">
                Retrouvez tous vos billets d'événements en un seul endroit
            </p>
        </div>

        <!-- Statistiques rapides -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
            @php
                $totalTickets = $participants->count();
                $upcomingEvents = $participants->filter(function($p) {
                    return \Carbon\Carbon::parse($p->ticket->event->event_date)->isFuture();
                })->count();
                $checkedInTickets = $participants->where('checked_in_at', '!=', null)->count();
            @endphp

            <div class="bg-white rounded-2xl p-6 shadow-lg border border-blue-200 hover:shadow-xl transition-shadow">
                <div class="flex items-center justify-between mb-3">
                    <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                        <i class="fa-solid fa-ticket text-2xl text-blue-600"></i>
                    </div>
                </div>
                <p class="text-3xl font-bold text-blue-600">{{ $totalTickets }}</p>
                <p class="text-sm text-secondaire-0/60 mt-1">Total de tickets</p>
            </div>

            <div class="bg-white rounded-2xl p-6 shadow-lg border border-green-200 hover:shadow-xl transition-shadow">
                <div class="flex items-center justify-between mb-3">
                    <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                        <i class="fa-solid fa-calendar-days text-2xl text-green-600"></i>
                    </div>
                </div>
                <p class="text-3xl font-bold text-green-600">{{ $upcomingEvents }}</p>
                <p class="text-sm text-secondaire-0/60 mt-1">Événements à venir</p>
            </div>

            <div class="bg-white rounded-2xl p-6 shadow-lg border border-purple-200 hover:shadow-xl transition-shadow">
                <div class="flex items-center justify-between mb-3">
                    <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center">
                        <i class="fa-solid fa-check-circle text-2xl text-purple-600"></i>
                    </div>
                </div>
                <p class="text-3xl font-bold text-purple-600">{{ $checkedInTickets }}</p>
                <p class="text-sm text-secondaire-0/60 mt-1">Déjà utilisés</p>
            </div>
        </div>

        <!-- Liste des tickets -->
        <div class="space-y-6">
            @forelse ($participants as $participant)
                @php
                    $event = $participant->ticket->event;
                    $ticket = $participant->ticket;
                    $isUpcoming = \Carbon\Carbon::parse($event->event_date)->isFuture();
                    $isPast = \Carbon\Carbon::parse($event->event_date)->isPast();
                    $daysUntil = \Carbon\Carbon::parse($event->event_date)->diffInDays(now());
                    
                    $ticketColor = match($ticket->name) {
                        'gratuit' => ['border' => 'border-blue-500', 'bg' => 'bg-blue-50', 'text' => 'text-blue-700', 'badge' => 'bg-blue-500'],
                        'standard' => ['border' => 'border-green-500', 'bg' => 'bg-green-50', 'text' => 'text-green-700', 'badge' => 'bg-green-500'],
                        'vip' => ['border' => 'border-purple-500', 'bg' => 'bg-purple-50', 'text' => 'text-purple-700', 'badge' => 'bg-purple-500'],
                        'gold' => ['border' => 'border-yellow-500', 'bg' => 'bg-yellow-50', 'text' => 'text-yellow-700', 'badge' => 'bg-yellow-500'],
                        default => ['border' => 'border-gray-500', 'bg' => 'bg-gray-50', 'text' => 'text-gray-700', 'badge' => 'bg-gray-500']
                    };
                @endphp

                <div class="bg-white rounded-2xl shadow-xl overflow-hidden border-2 {{ $ticketColor['border'] }} hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1">
                    <div class="md:flex">
                        <!-- Image de l'événement -->
                        <div class="md:w-1/3 relative">
                            @if($event->bannier)
                                <img src="{{ asset('storage/' . $event->bannier) }}" 
                                     alt="{{ $event->title }}" 
                                     class="w-full h-64 md:h-full object-cover">
                            @else
                                <div class="w-full h-64 md:h-full bg-linear-to-br from-primaire-200 to-secondaire-200 flex items-center justify-center">
                                    <i class="fa-solid fa-calendar-days text-6xl text-primaire-0/30"></i>
                                </div>
                            @endif

                            <!-- Badge de statut -->
                            <div class="absolute top-4 left-4">
                                @if($participant->checked_in_at)
                                    <span class="inline-flex items-center gap-1 bg-green-500 text-white text-xs font-bold px-3 py-1.5 rounded-full shadow-lg">
                                        <i class="fa-solid fa-check-circle"></i>
                                        Utilisé
                                    </span>
                                @elseif($isUpcoming)
                                    <span class="inline-flex items-center gap-1 bg-blue-500 text-white text-xs font-bold px-3 py-1.5 rounded-full shadow-lg">
                                        <i class="fa-solid fa-clock"></i>
                                        À venir
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 bg-gray-500 text-white text-xs font-bold px-3 py-1.5 rounded-full shadow-lg">
                                        <i class="fa-solid fa-flag-checkered"></i>
                                        Terminé
                                    </span>
                                @endif
                            </div>

                            <!-- Badge type de ticket -->
                            <div class="absolute top-4 right-4">
                                <span class="inline-flex items-center gap-1 {{ $ticketColor['badge'] }} text-white text-xs font-bold px-3 py-1.5 rounded-full shadow-lg uppercase">
                                    <i class="fa-solid fa-star"></i>
                                    {{ $ticket->name }}
                                </span>
                            </div>
                        </div>

                        <!-- Contenu du ticket -->
                        <div class="md:w-2/3 p-6 md:p-8">
                            <!-- Titre de l'événement -->
                            <h2 class="text-3xl font-bold text-primaire-0 mb-3">
                                {{ $event->title }}
                            </h2>

                            <!-- Informations principales -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                                <!-- Date -->
                                <div class="flex items-center gap-3 {{ $ticketColor['bg'] }} rounded-xl p-3">
                                    <div class="w-10 h-10 {{ $ticketColor['badge'] }} rounded-lg flex items-center justify-center shrink-0">
                                        <i class="fa-solid fa-calendar text-white"></i>
                                    </div>
                                    <div>
                                        <p class="text-xs text-secondaire-0/60 font-medium">Date</p>
                                        <p class="text-sm font-semibold {{ $ticketColor['text'] }}">
                                            {{ \Carbon\Carbon::parse($event->event_date)->locale('fr')->isoFormat('dddd D MMMM YYYY') }}
                                        </p>
                                    </div>
                                </div>

                                <!-- Lieu -->
                                <div class="flex items-center gap-3 bg-gray-50 rounded-xl p-3">
                                    <div class="w-10 h-10 bg-gray-200 rounded-lg flex items-center justify-center shrink-0">
                                        <i class="fa-solid fa-location-dot text-gray-600"></i>
                                    </div>
                                    <div>
                                        <p class="text-xs text-secondaire-0/60 font-medium">Lieu</p>
                                        <p class="text-sm font-semibold text-gray-700">
                                            {{ $event->location }}
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <!-- Informations du ticket -->
                            <div class="grid grid-cols-2 gap-4 mb-6 p-4 bg-gray-50 rounded-xl">
                                <div>
                                    <p class="text-xs text-secondaire-0/60 mb-1">Type de ticket</p>
                                    <p class="font-bold {{ $ticketColor['text'] }} uppercase">{{ $ticket->name }}</p>
                                </div>
                                <div>
                                    <p class="text-xs text-secondaire-0/60 mb-1">Prix payé</p>
                                    <p class="font-bold text-secondaire-0">
                                        @if($ticket->price > 0)
                                            {{ number_format($ticket->price, 0, ',', ' ') }} FCFA
                                        @else
                                            <span class="text-green-600">Gratuit</span>
                                        @endif
                                    </p>
                                </div>
                                <div>
                                    <p class="text-xs text-secondaire-0/60 mb-1">Participant</p>
                                    <p class="font-bold text-secondaire-0">{{ $participant->name }}</p>
                                </div>
                                <div>
                                    <p class="text-xs text-secondaire-0/60 mb-1">Statut</p>
                                    @if($participant->checked_in_at)
                                        <p class="font-bold text-green-600">✓ Utilisé</p>
                                    @else
                                        <p class="font-bold text-blue-600">En attente</p>
                                    @endif
                                </div>
                            </div>

                           

                            <!-- Boutons d'action -->
                            <div class="flex flex-wrap gap-3">
                                <a href="{{ route('participants.success', $participant) }}" 
                                    class="inline-flex items-center gap-2 px-6 py-3 bg-linear-to-r from-primaire-0 to-cta-0 text-white font-semibold rounded-xl hover:shadow-xl hover:scale-105 transition-all duration-300">
                                    <i class="fa-solid fa-qrcode"></i>
                                    Voir le QR Code
                                </a>

                                <a href="{{ route('events.show', $event) }}" 
                                    class="inline-flex items-center gap-2 px-6 py-3 border-2 border-primaire-0 text-primaire-0 font-semibold rounded-xl hover:bg-primaire-0 hover:text-white transition-all duration-300">
                                    <i class="fa-solid fa-eye"></i>
                                    Détails de l'événement
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <!-- État vide -->
                <div class="bg-white rounded-3xl shadow-xl p-16 text-center">
                    <div class="max-w-md mx-auto">
                        <div class="w-32 h-32 bg-linear-to-br from-primaire-100 to-cta-100 rounded-full flex items-center justify-center mx-auto mb-8">
                            <i class="fa-solid fa-ticket text-6xl text-primaire-0"></i>
                        </div>
                        <h3 class="text-3xl font-bold text-primaire-0 mb-4">
                            Aucun ticket pour le moment
                        </h3>
                        <p class="text-secondaire-0/70 text-lg mb-8">
                            Vous n'avez pas encore de tickets confirmés. Explorez les événements disponibles et réservez votre place !
                        </p>
                        <a href="{{ route('events.published') }}" 
                            class="inline-flex items-center gap-2 px-8 py-4 bg-linear-to-r from-primaire-0 to-cta-0 text-white font-semibold rounded-xl hover:shadow-xl hover:scale-105 transition-all duration-300 text-lg">
                            <i class="fa-solid fa-search"></i>
                            Découvrir les événements
                        </a>
                    </div>
                </div>
            @endforelse
        </div>

        <!-- Conseils -->
        @if($participants->count() > 0)
            <div class="mt-10 bg-linear-to-r from-blue-50 to-purple-50 border-l-4 border-blue-500 rounded-xl p-6">
                <div class="flex items-start gap-4">
                    <i class="fa-solid fa-lightbulb text-3xl text-blue-500 mt-1"></i>
                    <div>
                        <h3 class="text-lg font-bold text-blue-900 mb-3">💡 Conseils pratiques</h3>
                        <div class="grid md:grid-cols-2 gap-3 text-sm text-blue-800">
                            <div class="flex items-start gap-2">
                                <i class="fa-solid fa-check text-green-600 mt-1"></i>
                                <span>Prenez une capture d'écran de votre QR code par sécurité</span>
                            </div>
                            <div class="flex items-start gap-2">
                                <i class="fa-solid fa-check text-green-600 mt-1"></i>
                                <span>Arrivez 15-30 minutes avant le début de l'événement</span>
                            </div>
                            <div class="flex items-start gap-2">
                                <i class="fa-solid fa-check text-green-600 mt-1"></i>
                                <span>Vérifiez le lieu exact avant de partir</span>
                            </div>
                            <div class="flex items-start gap-2">
                                <i class="fa-solid fa-check text-green-600 mt-1"></i>
                                <span>Le QR code ne peut être utilisé qu'une seule fois</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection