@extends('layouts.app')

@section('title', $event->title)

@section('content')
<div class="min-h-screen bg-linear-to-br from-blue-50 via-purple-50 to-pink-50 py-16 px-4">
    <div class="max-w-7xl mx-auto">
        <!-- Breadcrumb -->
        <nav class="flex items-center gap-2 text-sm text-secondaire-0/60 mb-6">
            <a href="{{ route('events.published') }}" class="hover:text-primaire-0 transition-colors">
                Événements
            </a>
            <i class="fa-solid fa-chevron-right text-xs"></i>
            <span class="text-primaire-0 font-semibold">{{ $event->title }}</span>
        </nav>

        <!-- Hero Section avec image de l'événement -->
        <div class="bg-white rounded-3xl shadow-2xl overflow-hidden border border-gray-200 mb-12">
            <!-- Image banner -->
            <div class="relative h-96 overflow-hidden">
                @if($event->bannier)
                    <img src="{{ asset('storage/' . $event->bannier) }}" 
                         alt="{{ $event->title }}" 
                         class="w-full h-full object-cover">
                @else
                    <div class="w-full h-full bg-linear-to-br from-primaire-200 to-secondaire-200 flex items-center justify-center">
                        <i class="fa-solid fa-calendar-days text-9xl text-primaire-0/30"></i>
                    </div>
                @endif
                
                <!-- Overlay linear -->
                <div class="absolute inset-0 bg-linear-to-t from-black/70 via-black/30 to-transparent"></div>
                
                <!-- Informations superposées -->
                <div class="absolute bottom-0 left-0 right-0 p-8 text-white">
                    <div class="max-w-4xl">
                        <div class="inline-flex items-center gap-2 bg-white/20 backdrop-blur-sm text-white px-4 py-2 rounded-full text-sm font-semibold mb-4">
                            <i class="fa-solid fa-fire"></i>
                            <span>Événement à venir</span>
                        </div>
                        <h1 class="text-5xl font-extrabold mb-4 drop-shadow-lg">
                            {{ $event->title }}
                        </h1>
                        <div class="flex flex-wrap gap-4 text-lg">
                            <div class="flex items-center gap-2">
                                <i class="fa-solid fa-location-dot"></i>
                                <span>{{ $event->location }}</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <i class="fa-solid fa-calendar"></i>
                                <span>{{ \Carbon\Carbon::parse($event->event_date)->locale('fr')->isoFormat('dddd D MMMM YYYY') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Description de l'événement -->
            <div class="p-8 md:p-12">
                <div class="max-w-4xl">
                    <h2 class="text-3xl font-bold text-primaire-0 mb-4 flex items-center gap-3">
                        À propos de l'événement
                    </h2>
                    <p class="text-lg text-secondaire-0/80 leading-relaxed">
                        {{ $event->resume }}
                    </p>
                </div>
            </div>
        </div>

        <!-- Section des tickets -->
        <div class="mb-12">
            <div class="text-center mb-10">
                <div class="inline-flex items-center gap-2 bg-linear-to-r from-primaire-0 to-cta-0 text-white px-6 py-2 rounded-full text-sm font-semibold mb-4 shadow-lg">
                    <span>Billetterie</span>
                </div>
                <h2 class="text-4xl font-extrabold text-transparent bg-clip-text bg-linear-to-r from-primaire-0 to-cta-0 mb-3">
                    Choisissez votre ticket
                </h2>
                <p class="text-xl text-secondaire-0/70">
                    Sélectionnez le type de ticket qui vous convient
                </p>
            </div>

            <!-- Grille des tickets -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($tickets as $ticket)
                    @php
                        $ticketConfig = match($ticket->name) {
                            'gratuit' => [
                                'border' => 'border-blue-500',
                                'bg' => 'bg-blue-50',
                                'linear' => 'from-blue-500 to-blue-600',
                                'text' => 'text-blue-700',
                                'icon' => 'fa-gift',
                                'badge' => 'bg-blue-500'
                            ],
                            'standard' => [
                                'border' => 'border-green-500',
                                'bg' => 'bg-green-50',
                                'linear' => 'from-green-500 to-green-600',
                                'text' => 'text-green-700',
                                'icon' => 'fa-ticket',
                                'badge' => 'bg-green-500'
                            ],
                            'vip' => [
                                'border' => 'border-purple-500',
                                'bg' => 'bg-purple-50',
                                'linear' => 'from-purple-500 to-purple-600',
                                'text' => 'text-purple-700',
                                'icon' => 'fa-crown',
                                'badge' => 'bg-purple-500'
                            ],
                            'gold' => [
                                'border' => 'border-yellow-500',
                                'bg' => 'bg-yellow-50',
                                'linear' => 'from-yellow-500 to-yellow-600',
                                'text' => 'text-yellow-700',
                                'icon' => 'fa-star',
                                'badge' => 'bg-yellow-500'
                            ],
                            default => [
                                'border' => 'border-gray-500',
                                'bg' => 'bg-gray-50',
                                'linear' => 'from-gray-500 to-gray-600',
                                'text' => 'text-gray-700',
                                'icon' => 'fa-ticket',
                                'badge' => 'bg-gray-500'
                            ]
                        };

                        $availabilityPercent = $ticket->quantity > 0 ? ($ticket->available / $ticket->quantity) * 100 : 0;
                        $isLowStock = $ticket->available > 0 && $ticket->available <= 10;
                        $isSoldOut = $ticket->available <= 0;
                    @endphp

                    <div class="group bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 overflow-hidden border-2 {{ $ticketConfig['border'] }} transform hover:-translate-y-2 {{ $isSoldOut ? 'opacity-60' : '' }}">
                        <!-- Header coloré -->
                        <div class="bg-linear-to-r {{ $ticketConfig['linear'] }} p-6 text-center relative">
                            @if($isSoldOut)
                                <div class="absolute top-2 right-2">
                                    <span class="inline-flex items-center gap-1 bg-red-500 text-white text-xs font-bold px-3 py-1 rounded-full shadow-lg">
                                        <i class="fa-solid fa-ban"></i>
                                        COMPLET
                                    </span>
                                </div>
                            @elseif($isLowStock)
                                <div class="absolute top-2 right-2">
                                    <span class="inline-flex items-center gap-1 bg-orange-500 text-white text-xs font-bold px-3 py-1 rounded-full shadow-lg animate-pulse">
                                        <i class="fa-solid fa-exclamation-triangle"></i>
                                        {{ $ticket->available }} restant{{ $ticket->available > 1 ? 's' : '' }}
                                    </span>
                                </div>
                            @endif

                            <div class="w-20 h-20 bg-white/20 backdrop-blur-sm rounded-full flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition-transform duration-300">
                                <i class="fa-solid {{ $ticketConfig['icon'] }} text-4xl text-white"></i>
                            </div>
                            <h3 class="text-2xl font-bold text-white uppercase mb-2">
                                {{ $ticket->name }}
                            </h3>
                        </div>

                        <!-- Contenu -->
                        <div class="p-6">
                            <!-- Prix -->
                            <div class="{{ $ticketConfig['bg'] }} rounded-xl p-4 mb-4 text-center">
                                <p class="text-xs text-secondaire-0/60 mb-1">Prix du ticket</p>
                                @if($ticket->price > 0)
                                    <p class="text-3xl font-bold {{ $ticketConfig['text'] }}">
                                        {{ number_format($ticket->price, 0, ',', ' ') }}
                                        <span class="text-lg">FCFA</span>
                                    </p>
                                @else
                                    <p class="text-3xl font-bold text-blue-600">
                                        GRATUIT
                                    </p>
                                @endif
                            </div>

                            <!-- Disponibilité -->
                            <div class="mb-6">
                                <div class="flex items-center justify-between mb-2 text-sm">
                                    <span class="font-semibold text-secondaire-0/70">Disponibilité</span>
                                    <span class="font-bold {{ $ticketConfig['text'] }}">
                                        {{ $ticket->available }} / {{ $ticket->quantity }}
                                    </span>
                                </div>
                                <!-- Barre de progression -->
                                <div class="w-full bg-gray-200 rounded-full h-2.5 overflow-hidden">
                                    <div class="bg-linear-to-r {{ $ticketConfig['linear'] }} h-2.5 rounded-full transition-all duration-500" 
                                         style="width: {{ 100 - $availabilityPercent }}%"></div>
                                </div>
                                <p class="text-xs text-secondaire-0/60 mt-2 text-center">
                                    <i class="fa-solid fa-users mr-1"></i>
                                    {{ $ticket->quantity - $ticket->available }} place{{ ($ticket->quantity - $ticket->available) > 1 ? 's' : '' }} réservée{{ ($ticket->quantity - $ticket->available) > 1 ? 's' : '' }}
                                </p>
                            </div>

                            <!-- Bouton d'action -->
                            @if ($ticket->available > 0)
                                <a href="{{ route('tickets.participants.create', $ticket) }}" 
                                   class="w-full inline-flex items-center justify-center gap-2 px-6 py-3.5 bg-linear-to-r {{ $ticketConfig['linear'] }} text-white font-semibold rounded-xl hover:shadow-xl hover:scale-105 transition-all duration-300">
                                    <i class="fa-solid fa-shopping-cart"></i>
                                    Réserver maintenant
                                </a>
                            @else
                                <button disabled
                                        class="w-full inline-flex items-center justify-center gap-2 px-6 py-3.5 bg-gray-400 text-secondaire-0 font-semibold rounded-xl cursor-not-allowed">
                                    <i class="fa-solid fa-ban"></i>
                                    Complet
                                </button>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Informations supplémentaires -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- À savoir -->
            <div class="bg-white rounded-2xl shadow-xl p-8 border border-gray-200">
                <h3 class="text-2xl font-bold text-primaire-0 mb-6 flex items-center gap-3">
                    Bon à savoir
                </h3>
                <div class="space-y-4">
                    <div class="flex items-start gap-3">
                        <i class="fa-solid fa-check-circle text-2xl text-green-600 mt-1"></i>
                        <div>
                            <p class="font-semibold text-secondaire-0">Confirmation instantanée</p>
                            <p class="text-sm text-secondaire-0/70">Recevez votre billet par email immédiatement</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <i class="fa-solid fa-mobile-screen text-2xl text-blue-600 mt-1"></i>
                        <div>
                            <p class="font-semibold text-secondaire-0">Billet mobile</p>
                            <p class="text-sm text-secondaire-0/70">Présentez votre QR code depuis votre téléphone</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <i class="fa-solid fa-shield-halved text-2xl text-purple-600 mt-1"></i>
                        <div>
                            <p class="font-semibold text-secondaire-0">Paiement sécurisé</p>
                            <p class="text-sm text-secondaire-0/70">Vos données sont protégées à 100%</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <i class="fa-solid fa-headset text-2xl text-orange-600 mt-1"></i>
                        <div>
                            <p class="font-semibold text-secondaire-0">Support disponible</p>
                            <p class="text-sm text-secondaire-0/70">Une question ? Contactez-nous 24/7</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Contact organisateur -->
            <div class="bg-linear-to-br from-primaire-50 to-cta-50 rounded-2xl shadow-xl p-8 border-2 border-primaire-200">
                <h3 class="text-2xl font-bold text-primaire-0 mb-6 flex items-center gap-3">
                    <i class="fa-solid fa-envelope"></i>
                    Besoin d'informations ?
                </h3>
                <p class="text-secondaire-0/70 mb-6">
                    Vous avez des questions sur cet événement ? N'hésitez pas à nous contacter.
                </p>
                <div class="space-y-3">
                    <a href="mailto:amichee98@gmail.com" 
                       class="flex items-center gap-3 p-3 bg-white rounded-xl hover:shadow-md transition-shadow">
                        <div class="w-10 h-10 bg-primaire-100 rounded-lg flex items-center justify-center">
                            <i class="fa-solid fa-envelope text-primaire-0"></i>
                        </div>
                        <span class="font-semibold text-secondaire-0">amichee98@gmail.com.com</span>
                    </a>
                    <a href="tel:+2290158508560" 
                       class="flex items-center gap-3 p-3 bg-white rounded-xl hover:shadow-md transition-shadow">
                        <div class="w-10 h-10 bg-primaire-100 rounded-lg flex items-center justify-center">
                            <i class="fa-solid fa-phone text-primaire-0"></i>
                        </div>
                        <span class="font-semibold text-secondaire-0">+229 01 58 50 85 60</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Bouton retour -->
        <div class="mt-8 text-center">
            <a href="{{ route('events.published') }}" 
               class="inline-flex items-center gap-2 px-6 py-3 border-2 border-primaire-0 text-primaire-0 font-semibold rounded-xl hover:bg-primaire-0 hover:text-white transition-all duration-300">
                <i class="fa-solid fa-arrow-left"></i>
                Retour aux événements
            </a>
        </div>
    </div>
</div>
@endsection