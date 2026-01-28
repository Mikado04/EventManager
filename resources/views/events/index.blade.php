@extends('layouts.app')

@section('title', 'Mes Événements')

@section('content')
    <div class="min-h-screen bg-linear-to-br from-primaire-50 to-secondaire-50 py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto">
            <!-- Header -->
            <div class="mb-12 text-center">
                <h1 class="text-5xl font-extrabold text-primaire-0 mb-3">
                    Mes Événements
                </h1>
                <p class="text-xl text-secondaire-0/70">
                    Bienvenue <span class="font-semibold text-primaire-0">{{ $user->name }}</span>, gérez vos événements en
                    toute simplicité
                </p>
            </div>

            <!-- Bouton Créer un événement -->
            <div class="mb-8 flex justify-end">
                <a href="{{ route('events.create') }}"
                    class="inline-flex items-center gap-2 text-white bg-cta-0 hover:bg-cta-600 hover:scale-105 transform transition-all duration-200 box-border border border-transparent focus:ring-4 focus:ring-brand-medium shadow-lg font-semibold leading-5 rounded-lg px-6 py-3 focus:outline-none text-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Créer un événement
                </a>
            </div>

            <!-- Liste des événements -->
            <div class="space-y-6">
                @if ($user->email === 'kavimic@gmail.com')
                @forelse ($events as $event)
                    <div
                        class="bg-white rounded-2xl shadow-xl overflow-hidden hover:shadow-2xl transition-shadow duration-300 border border-primaire-100">
                        <div class="md:flex">
                            <!-- Image/Bannière -->
                            <div class="md:w-1/3 relative">
                                @if($event->bannier)
                                    <img src="{{ asset('storage/' . $event->bannier) }}" alt="{{ $event->title }}"
                                        class="w-full h-64 md:h-full object-cover">
                                @else
                                    <div
                                        class="w-full h-64 md:h-full bg-linear-to-br from-primaire-200 to-secondaire-200 flex items-center justify-center">
                                        <i class="fa-solid fa-calendar-days text-6xl text-primaire-0/30"></i>
                                    </div>
                                @endif

                                <!-- Badge de statut -->
                                <div class="absolute top-4 left-4">
                                    @if($event->status === 'pending')
                                        <span
                                            class="inline-flex items-center gap-1 bg-yellow-500 text-white text-xs font-bold px-3 py-1.5 rounded-full shadow-lg">
                                            <i class="fa-solid fa-clock"></i>
                                            En attente
                                        </span>
                                    @elseif($event->status === 'published')
                                        <span
                                            class="inline-flex items-center gap-1 bg-green-500 text-white text-xs font-bold px-3 py-1.5 rounded-full shadow-lg">
                                            <i class="fa-solid fa-check-circle"></i>
                                            Publié
                                        </span>
                                    @else
                                        <span
                                            class="inline-flex items-center gap-1 bg-gray-500 text-white text-xs font-bold px-3 py-1.5 rounded-full shadow-lg">
                                            <i class="fa-solid fa-flag-checkered"></i>
                                            Terminé
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <!-- Contenu -->
                            <div class="md:w-2/3 p-6 md:p-8">
                                <!-- Titre -->
                                <h2 class="text-3xl font-bold text-primaire-0 mb-3 hover:text-cta-0 transition-colors">
                                    {{ $event->title }}
                                </h2>

                                <!-- Description -->
                                <p class="text-secondaire-0/80 mb-6 line-clamp-2">
                                    {{ $event->resume }}
                                </p>

                                <!-- Informations -->
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                                    <!-- Lieu -->
                                    <div class="flex items-center gap-3 bg-primaire-50 rounded-lg p-3">
                                        <div
                                            class="shrink-0 w-10 h-10 bg-primaire-0 rounded-full flex items-center justify-center">
                                            <i class="fa-solid fa-location-dot text-white"></i>
                                        </div>
                                        <div>
                                            <p class="text-xs text-pen-500/60 font-medium">Lieu</p>
                                            <p class="text-sm font-semibold text-primaire-0">{{ $event->location }}</p>
                                        </div>
                                    </div>

                                    <!-- Date -->
                                    <div class="flex items-center gap-3 bg-secondaire-50 rounded-lg p-3">
                                        <div
                                            class="shrink-0 w-10 h-10 bg-secondaire-0 rounded-full flex items-center justify-center">
                                            <i class="fa-solid fa-calendar text-white"></i>
                                        </div>
                                        <div>
                                            <p class="text-xs text-pen-500/60 font-medium">Date</p>
                                            <p class="text-sm font-semibold text-secondaire-0">
                                                {{ \Carbon\Carbon::parse($event->event_date)->format('d/m/Y') }}
                                            </p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Statistiques -->
                                @php
                                    $totalTickets = $event->tickets->sum('quantity');
                                    $soldTickets = $event->tickets->sum('sold');
                                    $totalParticipants = $event->participants()->where('status', 'confirmed')->count();
                                    $checkedIn = $event->participants()->whereNotNull('checked_in_at')->count();
                                @endphp

                                <div class="grid grid-cols-3 gap-3 mb-6 p-4 bg-gray-50 rounded-lg">
                                    <div class="text-center">
                                        <p class="text-2xl font-bold text-blue-600">{{ $soldTickets }}</p>
                                        <p class="text-xs text-pen-500/60">Tickets vendus</p>
                                    </div>
                                    <div class="text-center border-x border-gray-300">
                                        <p class="text-2xl font-bold text-green-600">{{ $totalParticipants }}</p>
                                        <p class="text-xs text-pen-500/60">Participants</p>
                                    </div>
                                    <div class="text-center">
                                        <p class="text-2xl font-bold text-purple-600">{{ $checkedIn }}</p>
                                        <p class="text-xs text-pen-500/60">Présents</p>
                                    </div>
                                </div>

                                <!-- Actions -->
                                <div class="flex flex-wrap gap-3">
                                    {{-- Bouton Scanner --}}
                                    @can('checkIn', $event)
                                        @if($event->status === 'published')
                                            <a href="{{ route('events.check-in', $event) }}"
                                                class="inline-flex items-center gap-2 text-white bg-green-600 hover:bg-green-700 hover:scale-105 transform transition-all duration-200 focus:ring-4 focus:ring-green-300 shadow-md font-medium rounded-lg px-5 py-2.5 focus:outline-none">
                                                <i class="fa-solid fa-qrcode"></i>
                                                Scanner
                                            </a>
                                        @endif
                                    @endcan

                                    {{-- Bouton Voir les tickets --}}
                                    <a href="{{ route('events.tickets.index', $event) }}"
                                        class="inline-flex items-center gap-2 text-white bg-blue-600 hover:bg-blue-700 hover:scale-105 transform transition-all duration-200 focus:ring-4 focus:ring-blue-300 shadow-md font-medium rounded-lg px-5 py-2.5 focus:outline-none">
                                        <i class="fa-solid fa-ticket"></i>
                                        Tickets
                                    </a>

                                    {{-- Bouton Voir l'événement --}}
                                    <a href="{{ route('events.show', $event) }}"
                                        class="inline-flex items-center gap-2 text-primaire-0 bg-primaire-100 hover:bg-primaire-200 hover:scale-105 transform transition-all duration-200 focus:ring-4 focus:ring-primaire-300 shadow-md font-medium rounded-lg px-5 py-2.5 focus:outline-none">
                                        <i class="fa-solid fa-eye"></i>
                                        Voir
                                    </a>

                                    {{-- Bouton Modifier --}}
                                    @can('update', $event)
                                        <a href="{{ route('events.edit', $event) }}"
                                            class="inline-flex items-center gap-2 text-white bg-cta-0 hover:bg-cta-600 hover:scale-105 transform transition-all duration-200 focus:ring-4 focus:ring-brand-medium shadow-md font-medium rounded-lg px-5 py-2.5 focus:outline-none">
                                            <i class="fa-solid fa-edit"></i>
                                            Modifier
                                        </a>
                                    @endcan

                                    {{-- Bouton Supprimer --}}
                                    @can('delete', $event)
                                        <form action="{{ route('events.destroy', $event) }}" method="post" class="inline-block">
                                            @csrf
                                            @method('delete')
                                            <button type="submit"
                                                onclick="return confirm('⚠️ Voulez-vous vraiment supprimer cet événement ?\n\nCette action est irréversible et supprimera également tous les tickets associés.');"
                                                class="inline-flex items-center gap-2 text-white bg-red-600 hover:bg-red-700 hover:scale-105 transform transition-all duration-200 focus:ring-4 focus:ring-red-300 shadow-md font-medium rounded-lg px-5 py-2.5 focus:outline-none">
                                                <i class="fa-solid fa-trash"></i>
                                                Supprimer
                                            </button>
                                        </form>
                                    @endcan
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <!-- État vide -->
                    <div class="bg-white rounded-2xl shadow-lg p-12 text-center">
                        <div class="max-w-md mx-auto">
                            <div class="w-24 h-24 bg-primaire-100 rounded-full flex items-center justify-center mx-auto mb-6">
                                <i class="fa-solid fa-calendar-plus text-5xl text-primaire-0"></i>
                            </div>
                            <h3 class="text-2xl font-bold text-primaire-0 mb-3">
                                Aucun événement pour le moment
                            </h3>
                            <p class="text-pen-0/70 mb-6">
                                Commencez par créer votre premier événement et gérez vos tickets en toute simplicité
                            </p>
                            <a href="{{ route('events.create') }}"
                                class="inline-flex items-center gap-2 text-white bg-cta-0 hover:bg-cta-600 hover:scale-105 transform transition-all duration-200 focus:ring-4 focus:ring-brand-medium shadow-lg font-semibold rounded-lg px-6 py-3 focus:outline-none text-lg">
                                <i class="fa-solid fa-plus"></i>
                                Créer mon premier événement
                            </a>
                        </div>
                    </div>
                @endforelse
                    @else
                @forelse ($events->where('user_id', $user->id) as $event)
                    <div
                        class="bg-white rounded-2xl shadow-xl overflow-hidden hover:shadow-2xl transition-shadow duration-300 border border-primaire-100">
                        <div class="md:flex">
                            <!-- Image/Bannière -->
                            <div class="md:w-1/3 relative">
                                @if($event->bannier)
                                    <img src="{{ asset('storage/' . $event->bannier) }}" alt="{{ $event->title }}"
                                        class="w-full h-64 md:h-full object-cover">
                                @else
                                    <div
                                        class="w-full h-64 md:h-full bg-linear-to-br from-primaire-200 to-secondaire-200 flex items-center justify-center">
                                        <i class="fa-solid fa-calendar-days text-6xl text-primaire-0/30"></i>
                                    </div>
                                @endif

                                <!-- Badge de statut -->
                                <div class="absolute top-4 left-4">
                                    @if($event->status === 'pending')
                                        <span
                                            class="inline-flex items-center gap-1 bg-yellow-500 text-white text-xs font-bold px-3 py-1.5 rounded-full shadow-lg">
                                            <i class="fa-solid fa-clock"></i>
                                            En attente
                                        </span>
                                    @elseif($event->status === 'published')
                                        <span
                                            class="inline-flex items-center gap-1 bg-green-500 text-white text-xs font-bold px-3 py-1.5 rounded-full shadow-lg">
                                            <i class="fa-solid fa-check-circle"></i>
                                            Publié
                                        </span>
                                    @else
                                        <span
                                            class="inline-flex items-center gap-1 bg-gray-500 text-white text-xs font-bold px-3 py-1.5 rounded-full shadow-lg">
                                            <i class="fa-solid fa-flag-checkered"></i>
                                            Terminé
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <!-- Contenu -->
                            <div class="md:w-2/3 p-6 md:p-8">
                                <!-- Titre -->
                                <h2 class="text-3xl font-bold text-primaire-0 mb-3 hover:text-cta-0 transition-colors">
                                    {{ $event->title }}
                                </h2>

                                <!-- Description -->
                                <p class="text-secondaire-0/80 mb-6 line-clamp-2">
                                    {{ $event->resume }}
                                </p>

                                <!-- Informations -->
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                                    <!-- Lieu -->
                                    <div class="flex items-center gap-3 bg-primaire-50 rounded-lg p-3">
                                        <div
                                            class="shrink-0 w-10 h-10 bg-primaire-0 rounded-full flex items-center justify-center">
                                            <i class="fa-solid fa-location-dot text-white"></i>
                                        </div>
                                        <div>
                                            <p class="text-xs text-pen-500/60 font-medium">Lieu</p>
                                            <p class="text-sm font-semibold text-primaire-0">{{ $event->location }}</p>
                                        </div>
                                    </div>

                                    <!-- Date -->
                                    <div class="flex items-center gap-3 bg-secondaire-50 rounded-lg p-3">
                                        <div
                                            class="shrink-0 w-10 h-10 bg-secondaire-0 rounded-full flex items-center justify-center">
                                            <i class="fa-solid fa-calendar text-white"></i>
                                        </div>
                                        <div>
                                            <p class="text-xs text-pen-500/60 font-medium">Date</p>
                                            <p class="text-sm font-semibold text-secondaire-0">
                                                {{ \Carbon\Carbon::parse($event->event_date)->format('d/m/Y') }}
                                            </p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Statistiques -->
                                @php
                                    $totalTickets = $event->tickets->sum('quantity');
                                    $soldTickets = $event->tickets->sum('sold');
                                    $totalParticipants = $event->participants()->where('status', 'confirmed')->count();
                                    $checkedIn = $event->participants()->whereNotNull('checked_in_at')->count();
                                @endphp

                                <div class="grid grid-cols-3 gap-3 mb-6 p-4 bg-gray-50 rounded-lg">
                                    <div class="text-center">
                                        <p class="text-2xl font-bold text-blue-600">{{ $soldTickets }}</p>
                                        <p class="text-xs text-pen-500/60">Tickets vendus</p>
                                    </div>
                                    <div class="text-center border-x border-gray-300">
                                        <p class="text-2xl font-bold text-green-600">{{ $totalParticipants }}</p>
                                        <p class="text-xs text-pen-500/60">Participants</p>
                                    </div>
                                    <div class="text-center">
                                        <p class="text-2xl font-bold text-purple-600">{{ $checkedIn }}</p>
                                        <p class="text-xs text-pen-500/60">Présents</p>
                                    </div>
                                </div>

                                <!-- Actions -->
                                <div class="flex flex-wrap gap-3">
                                    {{-- Bouton Scanner --}}
                                    @can('checkIn', $event)
                                        @if($event->status === 'published')
                                            <a href="{{ route('events.check-in', $event) }}"
                                                class="inline-flex items-center gap-2 text-white bg-green-600 hover:bg-green-700 hover:scale-105 transform transition-all duration-200 focus:ring-4 focus:ring-green-300 shadow-md font-medium rounded-lg px-5 py-2.5 focus:outline-none">
                                                <i class="fa-solid fa-qrcode"></i>
                                                Scanner
                                            </a>
                                        @endif
                                    @endcan

                                    {{-- Bouton Voir les tickets --}}
                                    <a href="{{ route('events.tickets.index', $event) }}"
                                        class="inline-flex items-center gap-2 text-white bg-blue-600 hover:bg-blue-700 hover:scale-105 transform transition-all duration-200 focus:ring-4 focus:ring-blue-300 shadow-md font-medium rounded-lg px-5 py-2.5 focus:outline-none">
                                        <i class="fa-solid fa-ticket"></i>
                                        Tickets
                                    </a>

                                    {{-- Bouton Voir l'événement --}}
                                    <a href="{{ route('events.show', $event) }}"
                                        class="inline-flex items-center gap-2 text-primaire-0 bg-primaire-100 hover:bg-primaire-200 hover:scale-105 transform transition-all duration-200 focus:ring-4 focus:ring-primaire-300 shadow-md font-medium rounded-lg px-5 py-2.5 focus:outline-none">
                                        <i class="fa-solid fa-eye"></i>
                                        Voir
                                    </a>

                                    {{-- Bouton Modifier --}}
                                    @can('update', $event)
                                        <a href="{{ route('events.edit', $event) }}"
                                            class="inline-flex items-center gap-2 text-white bg-cta-0 hover:bg-cta-600 hover:scale-105 transform transition-all duration-200 focus:ring-4 focus:ring-brand-medium shadow-md font-medium rounded-lg px-5 py-2.5 focus:outline-none">
                                            <i class="fa-solid fa-edit"></i>
                                            Modifier
                                        </a>
                                    @endcan

                                    {{-- Bouton Supprimer --}}
                                    @can('delete', $event)
                                        <form action="{{ route('events.destroy', $event) }}" method="post" class="inline-block">
                                            @csrf
                                            @method('delete')
                                            <button type="submit"
                                                onclick="return confirm('⚠️ Voulez-vous vraiment supprimer cet événement ?\n\nCette action est irréversible et supprimera également tous les tickets associés.');"
                                                class="inline-flex items-center gap-2 text-white bg-red-600 hover:bg-red-700 hover:scale-105 transform transition-all duration-200 focus:ring-4 focus:ring-red-300 shadow-md font-medium rounded-lg px-5 py-2.5 focus:outline-none">
                                                <i class="fa-solid fa-trash"></i>
                                                Supprimer
                                            </button>
                                        </form>
                                    @endcan
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <!-- État vide -->
                    <div class="bg-white rounded-2xl shadow-lg p-12 text-center">
                        <div class="max-w-md mx-auto">
                            <div class="w-24 h-24 bg-primaire-100 rounded-full flex items-center justify-center mx-auto mb-6">
                                <i class="fa-solid fa-calendar-plus text-5xl text-primaire-0"></i>
                            </div>
                            <h3 class="text-2xl font-bold text-primaire-0 mb-3">
                                Aucun événement pour le moment
                            </h3>
                            <p class="text-pen-0/70 mb-6">
                                Commencez par créer votre premier événement et gérez vos tickets en toute simplicité
                            </p>
                            <a href="{{ route('events.create') }}"
                                class="inline-flex items-center gap-2 text-white bg-cta-0 hover:bg-cta-600 hover:scale-105 transform transition-all duration-200 focus:ring-4 focus:ring-brand-medium shadow-lg font-semibold rounded-lg px-6 py-3 focus:outline-none text-lg">
                                <i class="fa-solid fa-plus"></i>
                                Créer mon premier événement
                            </a>
                        </div>
                    </div>
                @endforelse
                @endif
            </div>
        </div>
    </div>
@endsection