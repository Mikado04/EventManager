@extends('layouts.app')

@section('title', 'Réserver mon ticket')

@section('content')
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
@endphp

<div class="min-h-screen bg-linear-to-br from-blue-50 via-purple-50 to-pink-50 py-16 px-4">
    <div class="max-w-4xl mx-auto">
        <!-- Breadcrumb -->
        <nav class="flex items-center gap-2 text-sm text-secondaire-0/60 mb-6">
            <a href="{{ route('events.published') }}" class="hover:text-primaire-0 transition-colors">
                Événements
            </a>
            <i class="fa-solid fa-chevron-right text-xs"></i>
            <a href="{{ route('tickets.show', $ticket->event_id) }}" class="hover:text-primaire-0 transition-colors">
                {{ $ticket->event->title ?? 'Événement' }}
            </a>
            <i class="fa-solid fa-chevron-right text-xs"></i>
            <span class="text-primaire-0 font-semibold">Réservation</span>
        </nav>

        <!-- Header -->
        <div class="text-center mb-12">
            <div class="inline-flex items-center gap-2 bg-linear-to-r {{ $ticketConfig['linear'] }} text-white px-6 py-2 rounded-full text-sm font-semibold mb-4 shadow-lg">
                <i class="fa-solid {{ $ticketConfig['icon'] }}"></i>
                <span>Ticket {{ ucfirst($ticket->name) }}</span>
            </div>
            <h1 class="text-5xl font-extrabold text-transparent bg-clip-text bg-linear-to-r from-primaire-0 to-cta-0 mb-4">
                Réserver mon ticket
            </h1>
            <div class="{{ $ticketConfig['bg'] }} inline-flex items-center gap-3 px-8 py-4 rounded-2xl border-2 {{ $ticketConfig['border'] }} shadow-lg">
                <i class="fa-solid fa-tag text-3xl {{ $ticketConfig['text'] }}"></i>
                <div class="text-left">
                    <p class="text-xs text-secondaire-0/60 mb-1">Prix du ticket</p>
                    @if($ticket->price > 0)
                        <p class="text-3xl font-bold {{ $ticketConfig['text'] }}">
                            {{ number_format($ticket->price, 0, ',', ' ') }} <span class="text-lg">FCFA</span>
                        </p>
                    @else
                        <p class="text-3xl font-bold text-green-600">GRATUIT</p>
                    @endif
                </div>
            </div>
        </div>

        <!-- Formulaire de réservation -->
        <div class="bg-white rounded-3xl shadow-2xl overflow-hidden border-2 {{ $ticketConfig['border'] }}">
            <!-- Header du formulaire -->
            <div class="bg-linear-to-r {{ $ticketConfig['linear'] }} px-8 py-6">
                <div class="flex items-center gap-4">
                    <div class="w-16 h-16 bg-white/20 backdrop-blur-sm rounded-full flex items-center justify-center">
                        <i class="fa-solid fa-user-plus text-3xl text-white"></i>
                    </div>
                    <div>
                        <h2 class="text-2xl font-bold text-white">Vos informations</h2>
                        <p class="text-white/90">Remplissez le formulaire pour réserver votre place</p>
                    </div>
                </div>
            </div>

            <!-- Formulaire -->
            <form action="{{ route('participants.store') }}" method="post" class="p-8 md:p-10">
                @csrf
                <input type="hidden" name="ticket_id" value="{{ $ticket->id }}">
                <input type="hidden" name="event_id" value="{{ $ticket->event_id }}">
                <input type="hidden" name="is_checked" value="false">

                <div class="space-y-6">
                    <!-- Nom -->
                    <div>
                        <label for="name" class="block text-sm font-semibold text-secondaire-0 mb-2">
                            Votre Nom
                        </label>
                        <div class="relative">
                            <input 
                                type="text" 
                                id="name" 
                                name="name"
                                value="{{ Auth::user()->name }}"
                                class="w-full pl-12 pr-4 py-3.5 bg-gray-50 border-2 border-gray-200 text-secondaire-0 rounded-xl focus:ring-4 focus:ring-{{ str_replace('text-', '', $ticketConfig['text']) }}-200 focus:border-{{ str_replace('text-', '', $ticketConfig['text']) }}-500 transition-all duration-300 placeholder:text-secondaire-0/40"
                                placeholder="Votre nom complet"
                                required
                            />
                            <i class="fa-solid fa-user absolute left-4 top-1/2 -translate-y-1/2 {{ $ticketConfig['text'] }}/60"></i>
                        </div>
                        @error('name')
                            <p class="mt-2 text-sm text-red-600 flex items-center gap-1">
                                <i class="fa-solid fa-circle-exclamation"></i>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- Email -->
                    <div>
                        <label for="email" class="block text-sm font-semibold text-secondaire-0 mb-2">
                            Votre Email
                        </label>
                        <div class="relative">
                            <input 
                                type="email" 
                                id="email" 
                                name="email"
                                value="{{ Auth::user()->email }}"
                                class="w-full pl-12 pr-4 py-3.5 bg-gray-50 border-2 border-gray-200 text-secondaire-0 rounded-xl focus:ring-4 focus:ring-{{ str_replace('text-', '', $ticketConfig['text']) }}-200 focus:border-{{ str_replace('text-', '', $ticketConfig['text']) }}-500 transition-all duration-300 placeholder:text-secondaire-0/40"
                                placeholder="votre@email.com"
                                required
                            />
                            <i class="fa-solid fa-envelope absolute left-4 top-1/2 -translate-y-1/2 {{ $ticketConfig['text'] }}/60"></i>
                        </div>
                        @error('email')
                            <p class="mt-2 text-sm text-red-600 flex items-center gap-1">
                                <i class="fa-solid fa-circle-exclamation"></i>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- Numéro de téléphone (optionnel) -->
                    <div>
                        <label for="phone" class="block text-sm font-semibold text-secondaire-0 mb-2">
                            Numéro de téléphone <span class="text-xs text-secondaire-0/60">(pour le paiement mobile)</span>
                        </label>
                        <div class="relative">
                            <input 
                                type="tel" 
                                id="phone" 
                                name="phone"
                                value="{{ Auth::user()->phone ?? '' }}"
                                class="w-full pl-12 pr-4 py-3.5 bg-gray-50 border-2 border-gray-200 text-secondaire-0 rounded-xl focus:ring-4 focus:ring-{{ str_replace('text-', '', $ticketConfig['text']) }}-200 focus:border-{{ str_replace('text-', '', $ticketConfig['text']) }}-500 transition-all duration-300 placeholder:text-secondaire-0/40"
                                placeholder="+229 XX XX XX XX XX"
                            />
                            <i class="fa-solid fa-mobile-screen absolute left-4 top-1/2 -translate-y-1/2 {{ $ticketConfig['text'] }}/60"></i>
                        </div>
                    </div>
                </div>

                <!-- Récapitulatif -->
                <div class="mt-8 {{ $ticketConfig['bg'] }} border-2 {{ $ticketConfig['border'] }} rounded-xl p-6">
                    <h3 class="text-lg font-bold {{ $ticketConfig['text'] }} mb-4 flex items-center gap-2">
                        Récapitulatif de votre réservation
                    </h3>
                    <div class="space-y-3">
                        <div class="flex justify-between items-center">
                            <span class="text-secondaire-0/70">Type de ticket</span>
                            <span class="font-bold {{ $ticketConfig['text'] }} uppercase">
                                <i class="fa-solid {{ $ticketConfig['icon'] }} mr-1"></i>
                                {{ $ticket->name }}
                            </span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-secondaire-0/70">Événement</span>
                            <span class="font-semibold text-secondaire-0">{{ Str::limit($ticket->event->title ?? 'N/A', 30) }}</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-secondaire-0/70">Date</span>
                            <span class="font-semibold text-secondaire-0">
                                {{ \Carbon\Carbon::parse($ticket->event->event_date ?? now())->locale('fr')->isoFormat('D MMMM YYYY') }}
                            </span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-secondaire-0/70">Lieu</span>
                            <span class="font-semibold text-secondaire-0">{{ Str::limit($ticket->event->location ?? 'N/A', 30) }}</span>
                        </div>
                        <div class="border-t-2 {{ $ticketConfig['border'] }} pt-3 mt-3">
                            <div class="flex justify-between items-center">
                                <span class="text-lg font-bold text-secondaire-0">Total à payer</span>
                                @if($ticket->price > 0)
                                    <span class="text-2xl font-bold {{ $ticketConfig['text'] }}">
                                        {{ number_format($ticket->price, 0, ',', ' ') }} <span class="text-base">FCFA</span>
                                    </span>
                                @else
                                    <span class="text-2xl font-bold text-green-600">GRATUIT</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Informations importantes -->
                <div class="mt-6 p-4 bg-blue-50 border-l-4 border-blue-500 rounded-lg">
                    <div class="flex items-start gap-3">
                        <i class="fa-solid fa-info-circle text-xl text-blue-600 mt-1"></i>
                        <div class="text-sm text-blue-800">
                            <p class="font-bold mb-2">À savoir :</p>
                            <ul class="space-y-1">
                                <li class="flex items-start gap-2">
                                    <i class="fa-solid fa-circle text-xs mt-1.5"></i>
                                    <span>Vous recevrez votre billet par email après validation</span>
                                </li>
                                <li class="flex items-start gap-2">
                                    <i class="fa-solid fa-circle text-xs mt-1.5"></i>
                                    <span>Présentez votre QR code à l'entrée de l'événement</span>
                                </li>
                                @if($ticket->price > 0)
                                <li class="flex items-start gap-2">
                                    <i class="fa-solid fa-circle text-xs mt-1.5"></i>
                                    <span>Le paiement sera effectué via Mobile Money (sécurisé)</span>
                                </li>
                                @endif
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Boutons d'action -->
                <div class="mt-8 flex flex-col sm:flex-row gap-4">
                    <a href="{{ route('tickets.show', $ticket->event_id) }}" 
                       class="inline-flex items-center justify-center gap-2 px-6 py-3.5 border-2 border-gray-300 text-gray-700 font-semibold rounded-xl hover:bg-gray-50 transition-all duration-300">
                        <i class="fa-solid fa-arrow-left"></i>
                        Retour
                    </a>
                    <button 
                        type="submit" 
                        class="flex-1 inline-flex items-center justify-center gap-2 px-6 py-4 bg-linear-to-r {{ $ticketConfig['linear'] }} text-white font-bold rounded-xl hover:shadow-xl hover:scale-105 transition-all duration-300 text-lg">
                        <i class="fa-solid fa-shopping-cart"></i>
                        @if($ticket->price > 0)
                            Procéder au paiement
                        @else
                            Confirmer ma réservation
                        @endif
                        <i class="fa-solid fa-arrow-right"></i>
                    </button>
                </div>
            </form>
        </div>

        <!-- Garanties -->
        <div class="mt-8 grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="bg-white rounded-xl p-4 shadow-lg text-center">
                <i class="fa-solid fa-shield-halved text-3xl text-green-600 mb-2"></i>
                <p class="font-semibold text-secondaire-0 text-sm">Paiement 100% sécurisé</p>
            </div>
            <div class="bg-white rounded-xl p-4 shadow-lg text-center">
                <i class="fa-solid fa-bolt text-3xl text-blue-600 mb-2"></i>
                <p class="font-semibold text-secondaire-0 text-sm">Confirmation instantanée</p>
            </div>
            <div class="bg-white rounded-xl p-4 shadow-lg text-center">
                <i class="fa-solid fa-headset text-3xl text-purple-600 mb-2"></i>
                <p class="font-semibold text-secondaire-0 text-sm">Support disponible 24/7</p>
            </div>
        </div>
    </div>
</div>
@endsection