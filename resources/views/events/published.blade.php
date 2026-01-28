@extends('layouts.app')

@section('title', 'Événements à Venir')

@section('content')
<div class="min-h-screen bg-linear-to-br from-blue-50 via-purple-50 to-pink-50 py-16 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
        <!-- Header -->
        <div class="text-center mb-16">
            <div class="animation-pulse inline-flex items-center gap-2 bg-linear-to-r from-primaire-500 to-cta-500 text-white px-6 py-2 rounded-full text-sm font-semibold mb-4 shadow-lg">
                <i class="fa-solid fa-fire animate-pulse"></i>
                <span>Événements populaires</span>
            </div>
            
            <p class="text-xl text-secondaire-0/70 max-w-2xl mx-auto">
                Découvrez les événements les plus attendus et réservez votre place dès maintenant
            </p>
        </div>

        

        <!-- Grille des événements -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse ($events as $event)
                <div class="group bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-500 overflow-hidden transform hover:-translate-y-2 border border-gray-100">
                    <!-- Image avec overlay -->
                    <div class="relative h-56 overflow-hidden">
                        @if($event->bannier)
                            <img class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500" 
                                 src="{{ asset('storage/'.$event->bannier) }}" 
                                 alt="{{ $event->title }}" />
                        @else
                            <div class="w-full h-full bg-linear-to-br from-primaire-300 to-secondaire-300 flex items-center justify-center">
                                <i class="fa-solid fa-image text-6xl text-white/30"></i>
                            </div>
                        @endif
                        
                        <!-- Overlay linear -->
                        <div class="absolute inset-0 bg-linear-to-t from-black/60 via-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                        
                        <!-- Badge "Bientôt" -->
                        <div class="absolute top-4 left-4">
                            <span class="inline-flex items-center gap-1 bg-linear-to-r from-orange-500 to-red-500 text-white text-xs font-bold px-3 py-1.5 rounded-full shadow-lg animate-pulse">
                                <i class="fa-solid fa-fire"></i>
                                Bientôt
                            </span>
                        </div>

                        <!-- Date badge -->
                        <div class="absolute top-4 right-4 bg-white/95 backdrop-blur-sm rounded-lg px-3 py-2 text-center shadow-lg">
                            <div class="text-2xl font-bold text-primaire-0">
                                {{ \Carbon\Carbon::parse($event->event_date)->format('d') }}
                            </div>
                            <div class="text-xs font-semibold text-secondaire-0/70 uppercase">
                                {{ \Carbon\Carbon::parse($event->event_date)->format('M') }}
                            </div>
                        </div>
                    </div>

                    <!-- Contenu -->
                    <div class="p-6">
                        <!-- Titre -->
                        <h3 class="text-2xl font-bold text-primaire-0 mb-3 line-clamp-2 group-hover:text-cta-0 transition-colors duration-300">
                            {{ $event->title }}
                        </h3>

                        <!-- Description -->
                        <p class="text-secondaire-0/70 mb-4 line-clamp-2 text-sm">
                            {{ $event->excerpt }}
                        </p>

                        <!-- Informations -->
                        <div class="space-y-3 mb-6">
                            <!-- Lieu -->
                            <div class="flex items-center gap-3 text-sm">
                                <div class="shrink-0 w-10 h-10 bg-primaire-100 rounded-lg flex items-center justify-center">
                                    <i class="fa-solid fa-location-dot text-primaire-0"></i>
                                </div>
                                <div>
                                    <p class="text-xs text-secondaire-0/50 font-medium">Lieu</p>
                                    <p class="font-semibold text-secondaire-0">{{ $event->location }}</p>
                                </div>
                            </div>

                            <!-- Date complète -->
                            <div class="flex items-center gap-3 text-sm">
                                <div class="shrink-0 w-10 h-10 bg-secondaire-100 rounded-lg flex items-center justify-center">
                                    <i class="fa-solid fa-calendar-check text-secondaire-0"></i>
                                </div>
                                <div>
                                    <p class="text-xs text-secondaire-0/50 font-medium">Date</p>
                                    <p class="font-semibold text-secondaire-0">
                                        {{ \Carbon\Carbon::parse(time: $event->event_date)->locale('fr')->isoFormat('dddd D MMMM YYYY') }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Statistiques rapides -->
                        @php
                            $totalTickets = $event->tickets->sum('quantity');
                            $availableTickets = $totalTickets - $event->tickets->sum('sold');
                        @endphp
                        
                        @if($totalTickets > 0)
                            <div class="mb-4 p-3 bg-linear-to-r from-green-50 to-blue-50 rounded-lg border border-green-200">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-2">
                                        <i class="fa-solid fa-ticket text-green-600"></i>
                                        <span class="text-sm font-semibold text-pen-500">Places disponibles</span>
                                    </div>
                                    <span class="text-lg font-bold text-green-600">{{ $availableTickets }}/{{ $totalTickets }}</span>
                                </div>
                                <!-- Barre de progression -->
                                <div class="mt-2 w-full bg-gray-200 rounded-full h-2">
                                    <div class="bg-green-500  h-2 rounded-full transition-all duration-500" 
                                         style="width: {{ $totalTickets > 0 ? (($totalTickets - $availableTickets) / $totalTickets * 100) : 0 }}%">
                                    </div>
                                </div>
                            </div>
                        @endif

                        <!-- Prix minimum -->
                        @php
                            $minPrice = $event->tickets->where('price', '>', 0)->min('price');
                        @endphp
                        
                        @if($minPrice)
                            <div class="mb-4 flex items-center justify-between p-3 bg-linear-to-r from-primaire-50 to-cta-50 rounded-lg">
                                <span class="text-sm font-medium text-pen-500">À partir de</span>
                                <span class="text-2xl font-bold text-primaire-0">{{ number_format($minPrice, 0, ',', ' ') }} <span class="text-sm">FCFA</span></span>
                            </div>
                        @else
                            <div class="mb-4 flex items-center justify-center p-3 bg-linear-to-r from-blue-50 to-green-50 rounded-lg">
                                <i class="fa-solid fa-gift text-green-600 mr-2"></i>
                                <span class="text-lg font-bold text-green-600">Entrée Gratuite</span>
                            </div>
                        @endif

                        <!-- Bouton d'action -->
                        <a href="{{ route('events.show', $event) }}"
                            class="w-full inline-flex items-center justify-center gap-2 text-white bg-linear-to-r from-primaire-0 to-cta-0 hover:from-primaire-600 hover:to-cta-600 focus:ring-4 focus:ring-primaire-300 shadow-lg hover:shadow-xl font-semibold rounded-xl px-6 py-3.5 transition-all duration-300 transform hover:scale-105">
                            Réserver maintenant
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    </div>

                    <!-- Footer card avec compteur de participants -->
                    <div class="px-6 py-4 bg-gray-50 border-t border-gray-100">
                        <div class="flex items-center justify-between text-sm">
                            <div class="flex items-center gap-2 text-secondaire-0/70">
                                <i class="fa-solid fa-users"></i>
                                <span>{{ $event->participants()->where('status', 'confirmed')->count() }} participants</span>
                            </div>
                            <div class="flex items-center gap-1">
                                
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <!-- État vide -->
                <div class="col-span-full">
                    <div class="bg-white rounded-3xl shadow-xl p-16 text-center max-w-2xl mx-auto">
                        <div class="w-32 h-32 bg-linear-to-br from-primaire-100 to-cta-100 rounded-full flex items-center justify-center mx-auto mb-8 animate-bounce">
                            <i class="fa-solid fa-calendar-xmark text-6xl text-primaire-0"></i>
                        </div>
                        <h3 class="text-3xl font-bold text-primaire-0 mb-4">
                            Aucun événement pour le moment
                        </h3>
                        <p class="text-pen-0/70 text-lg mb-8">
                            Les prochains événements seront bientôt annoncés. Revenez régulièrement pour ne rien manquer !
                        </p>
                        <div class="flex gap-4 justify-center">
                            <a href="{{ route('home') }}" 
                                class="inline-flex items-center gap-2 text-white bg-primaire-0 hover:bg-primaire-600 focus:ring-4 focus:ring-primaire-300 shadow-lg font-semibold rounded-xl px-6 py-3">
                                <i class="fa-solid fa-home"></i>
                                Retour à l'accueil
                            </a>
                            @auth
                                <a href="{{ route('events.create') }}" 
                                    class="inline-flex items-center gap-2 text-primaire-0 bg-primaire-100 hover:bg-primaire-200 focus:ring-4 focus:ring-primaire-300 shadow-lg font-semibold rounded-xl px-6 py-3">
                                    <i class="fa-solid fa-plus"></i>
                                    Créer un événement
                                </a>
                            @endauth
                        </div>
                    </div>
                </div>
            @endforelse
        </div>

    </div>
</div>

<!-- Animation CSS supplémentaire -->
<style>
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .grid > div {
        animation: fadeInUp 0.6s ease-out;
        animation-fill-mode: both;
    }

    .grid > div:nth-child(1) { animation-delay: 0.1s; }
    .grid > div:nth-child(2) { animation-delay: 0.2s; }
    .grid > div:nth-child(3) { animation-delay: 0.3s; }
    .grid > div:nth-child(4) { animation-delay: 0.4s; }
    .grid > div:nth-child(5) { animation-delay: 0.5s; }
    .grid > div:nth-child(6) { animation-delay: 0.6s; }
</style>
@endsection