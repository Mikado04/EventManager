@extends('layouts.app')

@section('title', 'Tickets - ' . $event->title)

@section('content')
<div class="min-h-screen bg-linear-to-br from-blue-50 via-purple-50 to-pink-50 py-16 px-4">
    <div class="max-w-6xl mx-auto">
        <!-- Header avec breadcrumb -->
        <div class="mb-8">
            <nav class="flex items-center gap-2 text-sm text-secondaire-0/60 mb-4">
                <a href="{{ route('events.index') }}" class="hover:text-primaire-0 transition-colors">
                    Mes événements
                </a>
                <i class="fa-solid fa-chevron-right text-xs"></i>
                <span class="text-primaire-0 font-semibold">Tickets</span>
            </nav>
            
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <h1 class="text-4xl font-extrabold text-primaire-0 mb-2">
                        Gestion des Tickets
                    </h1>
                    <p class="text-xl text-secondaire-0/70">
                        {{ $event->title }}
                    </p>
                </div>
                
                <a href="{{ route('events.tickets.create', $event) }}"
                    class="inline-flex items-center gap-2 px-6 py-3.5 bg-linear-to-r from-primaire-0 to-cta-0 text-white font-semibold rounded-xl hover:shadow-xl hover:scale-105 transition-all duration-300">
                    <i class="fa-solid fa-plus-circle"></i>
                    Ajouter un ticket
                </a>
            </div>
        </div>

        <!-- Statistiques globales -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-10">
            @php
                $totalTickets = $tickets->sum('quantity');
                $totalSold = $tickets->sum('sold');
                $totalRevenue = $tickets->sum(function($ticket) {
                    return $ticket->price * $ticket->sold;
                });
                $availableTickets = $totalTickets - $totalSold;
            @endphp

            <div class="bg-white rounded-2xl p-6 shadow-lg border border-blue-200 hover:shadow-xl transition-shadow">
                <div class="flex items-center justify-between mb-3">
                    <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                        <i class="fa-solid fa-ticket text-2xl text-blue-600"></i>
                    </div>
                </div>
                <p class="text-3xl font-bold text-blue-600">{{ $totalTickets }}</p>
                <p class="text-sm text-secondaire-0/60 mt-1">Tickets créés</p>
            </div>

            <div class="bg-white rounded-2xl p-6 shadow-lg border border-green-200 hover:shadow-xl transition-shadow">
                <div class="flex items-center justify-between mb-3">
                    <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                        <i class="fa-solid fa-chart-line text-2xl text-green-600"></i>
                    </div>
                </div>
                <p class="text-3xl font-bold text-green-600">{{ $totalSold }}</p>
                <p class="text-sm text-secondaire-0/60 mt-1">Tickets vendus</p>
            </div>

            <div class="bg-white rounded-2xl p-6 shadow-lg border border-orange-200 hover:shadow-xl transition-shadow">
                <div class="flex items-center justify-between mb-3">
                    <div class="w-12 h-12 bg-orange-100 rounded-xl flex items-center justify-center">
                        <i class="fa-solid fa-box-open text-2xl text-orange-600"></i>
                    </div>
                </div>
                <p class="text-3xl font-bold text-orange-600">{{ $availableTickets }}</p>
                <p class="text-sm text-secondaire-0/60 mt-1">Places disponibles</p>
            </div>

            <div class="bg-white rounded-2xl p-6 shadow-lg border border-purple-200 hover:shadow-xl transition-shadow">
                <div class="flex items-center justify-between mb-3">
                    <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center">
                        <i class="fa-solid fa-coins text-2xl text-purple-600"></i>
                    </div>
                </div>
                <p class="text-3xl font-bold text-purple-600">{{ number_format($totalRevenue, 0, ',', ' ') }}</p>
                <p class="text-sm text-secondaire-0/60 mt-1">FCFA de revenus</p>
            </div>
        </div>

        <!-- Liste des tickets -->
        <div class="bg-white rounded-3xl shadow-2xl overflow-hidden border border-gray-200">
            <div class="bg-linear-to-r from-primaire-0 to-cta-0 px-8 py-6">
                <h2 class="text-2xl font-bold text-white flex items-center gap-3">
                    <i class="fa-solid fa-list"></i>
                    Types de tickets ({{ $tickets->count() }})
                </h2>
            </div>

            @forelse($tickets as $ticket)
                @php
                    $percentSold = $ticket->quantity > 0 ? ($ticket->sold / $ticket->quantity) * 100 : 0;
                    $borderColor = match($ticket->name) {
                        'gratuit' => 'border-blue-500',
                        'standard' => 'border-green-500',
                        'vip' => 'border-purple-500',
                        'gold' => 'border-yellow-500',
                        default => 'border-gray-500'
                    };
                    $bgColor = match($ticket->name) {
                        'gratuit' => 'bg-blue-50',
                        'standard' => 'bg-green-50',
                        'vip' => 'bg-purple-50',
                        'gold' => 'bg-yellow-50',
                        default => 'bg-gray-50'
                    };
                    $textColor = match($ticket->name) {
                        'gratuit' => 'text-blue-700',
                        'standard' => 'text-green-700',
                        'vip' => 'text-purple-700',
                        'gold' => 'text-yellow-700',
                        default => 'text-gray-700'
                    };
                    $iconBg = match($ticket->name) {
                        'gratuit' => 'bg-blue-500',
                        'standard' => 'bg-green-500',
                        'vip' => 'bg-purple-500',
                        'gold' => 'bg-yellow-500',
                        default => 'bg-gray-500'
                    };
                @endphp

                <div class="border-b border-gray-200 last:border-b-0 hover:bg-gray-50 transition-colors">
                    <div class="p-8">
                        <div class="flex flex-col lg:flex-row lg:items-center gap-6">
                            <!-- Icône et nom -->
                            <div class="flex items-center gap-4 lg:w-1/4">
                                <div class="w-16 h-16 {{ $iconBg }} rounded-2xl flex items-center justify-center shadow-lg shrink-0">
                                    <i class="fa-solid fa-ticket text-2xl text-white"></i>
                                </div>
                                <div>
                                    <h3 class="text-2xl font-bold {{ $textColor }} uppercase">
                                        {{ $ticket->name }}
                                    </h3>
                                    <p class="text-sm text-secondaire-0/60">Type de ticket</p>
                                </div>
                            </div>

                            <!-- Statistiques -->
                            <div class="grid grid-cols-2 md:grid-cols-3 gap-4 lg:flex-1">
                                <!-- Prix -->
                                <div class="bg-white rounded-xl p-4 border-2 {{ $borderColor }}">
                                    <p class="text-xs text-secondaire-0/60 mb-1 flex items-center gap-1">
                                        <i class="fa-solid fa-tag"></i>
                                        Prix
                                    </p>
                                    <p class="text-2xl font-bold {{ $textColor }}">
                                        @if($ticket->price > 0)
                                            {{ number_format($ticket->price, 0, ',', ' ') }} <span class="text-sm">FCFA</span>
                                        @else
                                            <span class="text-blue-600">Gratuit</span>
                                        @endif
                                    </p>
                                </div>

                                <!-- Quantité totale -->
                                <div class="{{ $bgColor }} rounded-xl p-4 border-2 {{ $borderColor }}">
                                    <p class="text-xs text-secondaire-0/60 mb-1 flex items-center gap-1">
                                        <i class="fa-solid fa-layer-group"></i>
                                        Total
                                    </p>
                                    <p class="text-2xl font-bold {{ $textColor }}">
                                        {{ $ticket->quantity }}
                                    </p>
                                </div>

                                <!-- Vendus -->
                                <div class="bg-green-50 rounded-xl p-4 border-2 border-green-500">
                                    <p class="text-xs text-secondaire-0/60 mb-1 flex items-center gap-1">
                                        <i class="fa-solid fa-check-circle"></i>
                                        Vendus
                                    </p>
                                    <p class="text-2xl font-bold text-green-700">
                                        {{ $ticket->sold }}
                                    </p>
                                </div>

                                <!-- Disponibles -->
                                <div class="bg-orange-50 rounded-xl p-4 border-2 border-orange-500">
                                    <p class="text-xs text-secondaire-0/60 mb-1 flex items-center gap-1">
                                        <i class="fa-solid fa-box-open"></i>
                                        Disponibles
                                    </p>
                                    <p class="text-2xl font-bold text-orange-700">
                                        {{ $ticket->available }}
                                    </p>
                                </div>

                                <!-- Revenus -->
                                <div class="bg-purple-50 rounded-xl p-4 border-2 border-purple-500 col-span-2 md:col-span-1">
                                    <p class="text-xs text-secondaire-0/60 mb-1 flex items-center gap-1">
                                        <i class="fa-solid fa-coins"></i>
                                        Revenus
                                    </p>
                                    <p class="text-2xl font-bold text-purple-700">
                                        {{ number_format($ticket->price * $ticket->sold, 0, ',', ' ') }} <span class="text-sm">FCFA</span>
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Barre de progression -->
                        <div class="mt-6">
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-sm font-medium text-secondaire-0/70">Taux de vente</span>
                                <span class="text-sm font-bold {{ $textColor }}">{{ number_format($percentSold, 1) }}%</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-3 overflow-hidden">
                                <div class="{{ $iconBg }} h-3 rounded-full transition-all duration-500 shadow-inner" 
                                     style="width: {{ $percentSold }}%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <!-- État vide -->
                <div class="p-16 text-center">
                    <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fa-solid fa-ticket text-5xl text-gray-400"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-primaire-0 mb-2">
                        Aucun ticket créé
                    </h3>
                    <p class="text-secondaire-0/70 mb-6">
                        Créez votre premier ticket pour commencer à vendre
                    </p>
                    <a href="{{ route('events.tickets.create', $event) }}"
                        class="inline-flex items-center gap-2 px-6 py-3 bg-linear-to-r from-primaire-0 to-cta-0 text-white font-semibold rounded-xl hover:shadow-xl hover:scale-105 transition-all duration-300">
                        <i class="fa-solid fa-plus-circle"></i>
                        Créer un ticket
                    </a>
                </div>
            @endforelse
        </div>

        <!-- Boutons de navigation -->
        <div class="mt-10 flex flex-col sm:flex-row justify-between items-center gap-4">
            <a href="{{ route('events.tickets.create', $event) }}"
                class="inline-flex items-center gap-2 px-6 py-3 border-2 border-primaire-0 text-primaire-0 font-semibold rounded-xl hover:bg-primaire-0 hover:text-white transition-all duration-300">
                <i class="fa-solid fa-plus"></i>
                Ajouter un autre type de ticket
            </a>

            <a href="{{ route('events.index') }}"
                class="inline-flex items-center gap-2 px-8 py-3.5 bg-linear-to-r from-primaire-0 to-cta-0 text-white font-semibold rounded-xl hover:shadow-xl hover:scale-105 transition-all duration-300">
                Terminer et voir mes événements
                <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>

        <!-- Conseils -->
        <div class="mt-8 bg-linear-to-r from-blue-50 to-purple-50 border-l-4 border-blue-500 rounded-xl p-6">
            <div class="flex items-start gap-4">
                <i class="fa-solid fa-lightbulb text-3xl text-blue-500 mt-1"></i>
                <div>
                    <h3 class="text-lg font-bold text-blue-900 mb-3">Conseils pour optimiser vos ventes</h3>
                    <div class="grid md:grid-cols-2 gap-3 text-sm text-blue-800">
                        <div class="flex items-start gap-2">
                            <i class="fa-solid fa-check text-green-600 mt-1"></i>
                            <span>Proposez plusieurs types de tickets pour différents budgets</span>
                        </div>
                        <div class="flex items-start gap-2">
                            <i class="fa-solid fa-check text-green-600 mt-1"></i>
                            <span>Limitez le nombre de places pour créer l'urgence</span>
                        </div>
                        <div class="flex items-start gap-2">
                            <i class="fa-solid fa-check text-green-600 mt-1"></i>
                            <span>Offrez des avantages exclusifs aux tickets VIP</span>
                        </div>
                        <div class="flex items-start gap-2">
                            <i class="fa-solid fa-check text-green-600 mt-1"></i>
                            <span>Surveillez régulièrement vos statistiques de vente</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection