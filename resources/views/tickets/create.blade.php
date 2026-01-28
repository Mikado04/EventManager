@extends('layouts.app')

@section('title', 'Créer un Ticket - ' . $event->title)

@section('content')
<div class="min-h-screen bg-linear-to-br from-blue-50 via-purple-50 to-pink-50 py-16 px-4">
    <div class="max-w-5xl mx-auto">
        <!-- Breadcrumb -->
        <nav class="flex items-center gap-2 text-sm text-secondaire-0/60 mb-6">
            <a href="{{ route('events.index') }}" class="hover:text-primaire-0 transition-colors">
                Mes événements
            </a>
            <i class="fa-solid fa-chevron-right text-xs"></i>
            <a href="{{ route('events.tickets.index', $event) }}" class="hover:text-primaire-0 transition-colors">
                Tickets
            </a>
            <i class="fa-solid fa-chevron-right text-xs"></i>
            <span class="text-primaire-0 font-semibold">Nouveau ticket</span>
        </nav>

        <!-- Header -->
        <div class="text-center mb-12">
            <div class="inline-flex items-center gap-2 bg-linear-to-r from-primaire-0 to-cta-0 text-white px-6 py-2 rounded-full text-sm font-semibold mb-4 shadow-lg animate-bounce">
                <span>Configuration</span>
            </div>
            <h1 class="text-5xl font-extrabold text-transparent bg-clip-text bg-linear-to-r from-primaire-0 to-cta-0 mb-3">
                Créer un Ticket
            </h1>
            <p class="text-xl text-secondaire-0/70">
                Pour l'événement : <span class="font-semibold text-primaire-0">{{ $event->title }}</span>
            </p>
            <p class="text-secondaire-0/60 mt-2">
                Choisissez le type de ticket que vous souhaitez créer
            </p>
        </div>

        <!-- Grille des types de tickets -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-10">
            <!-- Ticket Gratuit -->
            <button 
                class="ticket-btn group bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 overflow-hidden border-2 border-blue-200 hover:border-blue-500 transform hover:-translate-y-2"
                data-ticket="gratuit" 
                data-label="Ticket Gratuit"
                data-color="blue">
                <div class="p-8">
                    <div class="flex items-center gap-6 mb-6">
                        <div class="w-20 h-20 bg-linear-to-br from-blue-400 to-blue-600 rounded-2xl flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform duration-300">
                            <i class="fa-solid fa-gift text-3xl text-white"></i>
                        </div>
                        <div class="text-left flex-1">
                            <h2 class="text-3xl font-bold text-blue-700 group-hover:text-blue-800 transition-colors">
                                GRATUIT
                            </h2>
                            <p class="text-secondaire-0/60 mt-1">Entrée libre pour tous</p>
                        </div>
                        <i class="fa-solid fa-arrow-right text-2xl text-blue-500 group-hover:translate-x-2 transition-transform duration-300"></i>
                    </div>
                    
                    <div class="space-y-2 text-sm text-secondaire-0/70">
                        <div class="flex items-center gap-2">
                            <i class="fa-solid fa-check text-green-600"></i>
                            <span>Idéal pour maximiser la participation</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <i class="fa-solid fa-check text-green-600"></i>
                            <span>Aucun frais pour les participants</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <i class="fa-solid fa-check text-green-600"></i>
                            <span>Parfait pour les événements communautaires</span>
                        </div>
                    </div>
                </div>
                <div class="bg-linear-to-r from-blue-500 to-blue-600 px-8 py-4">
                    <p class="text-white font-semibold text-center">
                        <i class="fa-solid fa-tag mr-2"></i>
                        0 FCFA
                    </p>
                </div>
            </button>

            <!-- Ticket Standard -->
            <button 
                class="ticket-btn group bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 overflow-hidden border-2 border-green-200 hover:border-green-500 transform hover:-translate-y-2"
                data-ticket="standard" 
                data-label="Ticket Standard"
                data-color="green">
                <div class="p-8">
                    <div class="flex items-center gap-6 mb-6">
                        <div class="w-20 h-20 bg-linear-to-br from-green-400 to-green-600 rounded-2xl flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform duration-300">
                            <i class="fa-solid fa-ticket text-3xl text-white"></i>
                        </div>
                        <div class="text-left flex-1">
                            <h2 class="text-3xl font-bold text-green-700 group-hover:text-green-800 transition-colors">
                                STANDARD
                            </h2>
                            <p class="text-secondaire-0/60 mt-1">Accès classique</p>
                        </div>
                        <i class="fa-solid fa-arrow-right text-2xl text-green-500 group-hover:translate-x-2 transition-transform duration-300"></i>
                    </div>
                    
                    <div class="space-y-2 text-sm text-secondaire-0/70">
                        <div class="flex items-center gap-2">
                            <i class="fa-solid fa-check text-green-600"></i>
                            <span>Accès à tous les espaces publics</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <i class="fa-solid fa-check text-green-600"></i>
                            <span>Tarif abordable</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <i class="fa-solid fa-check text-green-600"></i>
                            <span>Le plus populaire auprès du public</span>
                        </div>
                    </div>
                </div>
                <div class="bg-linear-to-r from-green-500 to-green-600 px-8 py-4">
                    <p class="text-white font-semibold text-center">
                        <i class="fa-solid fa-tag mr-2"></i>
                        Prix personnalisé
                    </p>
                </div>
            </button>

            <!-- Ticket VIP -->
            <button 
                class="ticket-btn group bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 overflow-hidden border-2 border-purple-200 hover:border-purple-500 transform hover:-translate-y-2"
                data-ticket="vip" 
                data-label="Ticket VIP"
                data-color="purple">
                <div class="p-8">
                    <div class="flex items-center gap-6 mb-6">
                        <div class="w-20 h-20 bg-linear-to-br from-purple-400 to-purple-600 rounded-2xl flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform duration-300">
                            <i class="fa-solid fa-crown text-3xl text-white"></i>
                        </div>
                        <div class="text-left flex-1">
                            <h2 class="text-3xl font-bold text-purple-700 group-hover:text-purple-800 transition-colors">
                                VIP
                            </h2>
                            <p class="text-secondaire-0/60 mt-1">Expérience premium</p>
                        </div>
                        <i class="fa-solid fa-arrow-right text-2xl text-purple-500 group-hover:translate-x-2 transition-transform duration-300"></i>
                    </div>
                    
                    <div class="space-y-2 text-sm text-secondaire-0/70">
                        <div class="flex items-center gap-2">
                            <i class="fa-solid fa-check text-green-600"></i>
                            <span>Accès zones VIP exclusives</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <i class="fa-solid fa-check text-green-600"></i>
                            <span>Services premium inclus</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <i class="fa-solid fa-check text-green-600"></i>
                            <span>Expérience privilégiée</span>
                        </div>
                    </div>
                </div>
                <div class="bg-linear-to-r from-purple-500 to-purple-600 px-8 py-4">
                    <p class="text-white font-semibold text-center">
                        <i class="fa-solid fa-gem mr-2"></i>
                        Prix personnalisé
                    </p>
                </div>
            </button>

            <!-- Ticket Gold -->
            <button 
                class="ticket-btn group bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 overflow-hidden border-2 border-yellow-200 hover:border-yellow-500 transform hover:-translate-y-2"
                data-ticket="gold" 
                data-label="Ticket Gold"
                data-color="yellow">
                <div class="p-8">
                    <div class="flex items-center gap-6 mb-6">
                        <div class="w-20 h-20 bg-linear-to-br from-yellow-400 to-yellow-600 rounded-2xl flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform duration-300">
                            <i class="fa-solid fa-star text-3xl text-white"></i>
                        </div>
                        <div class="text-left flex-1">
                            <h2 class="text-3xl font-bold text-yellow-700 group-hover:text-yellow-800 transition-colors">
                                GOLD
                            </h2>
                            <p class="text-secondaire-0/60 mt-1">Prestige absolu</p>
                        </div>
                        <i class="fa-solid fa-arrow-right text-2xl text-yellow-500 group-hover:translate-x-2 transition-transform duration-300"></i>
                    </div>
                    
                    <div class="space-y-2 text-sm text-secondaire-0/70">
                        <div class="flex items-center gap-2">
                            <i class="fa-solid fa-check text-green-600"></i>
                            <span>Accès illimité toutes zones</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <i class="fa-solid fa-check text-green-600"></i>
                            <span>Services ultra-premium</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <i class="fa-solid fa-check text-green-600"></i>
                            <span>Expérience exceptionnelle</span>
                        </div>
                    </div>
                </div>
                <div class="bg-linear-to-r from-yellow-500 to-yellow-600 px-8 py-4">
                    <p class="text-white font-semibold text-center">
                        <i class="fa-solid fa-trophy mr-2"></i>
                        Prix personnalisé
                    </p>
                </div>
            </button>
        </div>

        <!-- Conseils -->
        <div class="bg-linear-to-r from-blue-50 to-purple-50 border-l-4 border-blue-500 rounded-xl p-6">
            <div class="flex items-start gap-4">
                <i class="fa-solid fa-lightbulb text-3xl text-blue-500 mt-1"></i>
                <div>
                    <h3 class="text-lg font-bold text-blue-900 mb-3">Conseils pour vos tickets</h3>
                    <div class="grid md:grid-cols-2 gap-3 text-sm text-blue-800">
                        <div class="flex items-start gap-2">
                            <i class="fa-solid fa-check text-green-600 mt-1"></i>
                            <span>Proposez plusieurs niveaux de prix pour toucher différents publics</span>
                        </div>
                        <div class="flex items-start gap-2">
                            <i class="fa-solid fa-check text-green-600 mt-1"></i>
                            <span>Les tickets gratuits augmentent significativement la participation</span>
                        </div>
                        <div class="flex items-start gap-2">
                            <i class="fa-solid fa-check text-green-600 mt-1"></i>
                            <span>Limitez le nombre de places pour créer un sentiment d'urgence</span>
                        </div>
                        <div class="flex items-start gap-2">
                            <i class="fa-solid fa-check text-green-600 mt-1"></i>
                            <span>Les tickets VIP et Gold attirent des participants premium</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal de configuration (remplace le drawer) -->
<div id="ticketModal" class="fixed inset-0 bg-black/50 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl shadow-2xl max-w-lg w-full transform transition-all">
        <form action="{{ route('tickets.store') }}" method="post" id="ticketForm">
            @csrf
            <input type="hidden" name="event_id" value="{{ $event->id }}">
            <input type="hidden" name="name" id="ticket-type">
            
            <!-- Header du modal -->
            <div id="modal-header" class="bg-linear-to-r from-blue-500 to-blue-600 px-8 py-6 rounded-t-3xl">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-4">
                        <div id="modal-icon" class="w-14 h-14 bg-white/20 rounded-xl flex items-center justify-center">
                            <i class="fa-solid fa-ticket text-2xl text-white"></i>
                        </div>
                        <div>
                            <h2 id="drawer-title" class="text-2xl font-bold text-white"></h2>
                            <p class="text-white/80 text-sm">Configuration du ticket</p>
                        </div>
                    </div>
                    <button type="button" onclick="closeModal()" class="text-white/80 hover:text-white transition-colors">
                        <i class="fa-solid fa-xmark text-2xl"></i>
                    </button>
                </div>
            </div>

            <!-- Contenu du modal -->
            <div class="p-8">
                <!-- Prix -->
                <div class="mb-6" id="price-wrapper">
                    <label for="ticket-price" class="block text-sm font-semibold text-secondaire-0 mb-2">
                        <i class="fa-solid fa-tag text-primaire-0 mr-2"></i>
                        Prix du ticket (FCFA)
                    </label>
                    <div class="relative">
                        <input type="number" 
                            id="ticket-price"
                            name="price"
                            min="0"
                            step="100"
                            required
                            class="w-full pl-12 pr-4 py-3.5 bg-gray-50 border-2 border-gray-200 text-secondaire-0 rounded-xl focus:ring-4 focus:ring-primaire-200 focus:border-primaire-0 transition-all duration-300 placeholder:text-secondaire-0/40"
                            placeholder="Ex: 5000">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-secondaire-0/60 font-semibold">
                            FCFA
                        </span>
                    </div>
                    <p class="mt-2 text-xs text-secondaire-0/60">
                        <i class="fa-solid fa-info-circle mr-1"></i>
                        Définissez un prix attractif pour votre public cible
                    </p>
                </div>

                <!-- Quantité -->
                <div class="mb-6">
                    <label for="quantity" class="block text-sm font-semibold text-secondaire-0 mb-2">
                        <i class="fa-solid fa-layer-group text-primaire-0 mr-2"></i>
                        Nombre de places disponibles
                    </label>
                    <div class="relative">
                        <input type="number" 
                            id="ticket-quantity"
                            name="quantity"
                            min="1"
                            required
                            class="w-full pl-12 pr-4 py-3.5 bg-gray-50 border-2 border-gray-200 text-secondaire-0 rounded-xl focus:ring-4 focus:ring-primaire-200 focus:border-primaire-0 transition-all duration-300 placeholder:text-secondaire-0/40"
                            placeholder="Ex: 100">
                        <i class="fa-solid fa-users absolute left-4 top-1/2 -translate-y-1/2 text-secondaire-0/60"></i>
                    </div>
                    <p class="mt-2 text-xs text-secondaire-0/60">
                        <i class="fa-solid fa-info-circle mr-1"></i>
                        Limitez le nombre de places pour créer l'urgence
                    </p>
                </div>

                <!-- Boutons -->
                <div class="flex gap-3">
                    <button type="button" onclick="closeModal()"
                        class="flex-1 px-6 py-3.5 border-2 border-gray-300 text-gray-700 font-semibold rounded-xl hover:bg-gray-50 transition-all duration-300">
                        <i class="fa-solid fa-xmark mr-2"></i>
                        Annuler
                    </button>
                    <button type="submit"
                        class="flex-1 px-6 py-3.5 bg-linear-to-r from-primaire-0 to-cta-0 text-white font-semibold rounded-xl hover:shadow-xl hover:scale-105 transition-all duration-300">
                        Créer le ticket
                        <i class="fa-solid fa-check ml-2"></i>
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
const modal = document.getElementById('ticketModal');
const modalHeader = document.getElementById('modal-header');
const modalIcon = document.getElementById('modal-icon');

const colorSchemes = {
    blue: {
        linear: 'from-blue-500 to-blue-600',
        icon: 'fa-gift'
    },
    green: {
        linear: 'from-green-500 to-green-600',
        icon: 'fa-ticket'
    },
    purple: {
        linear: 'from-purple-500 to-purple-600',
        icon: 'fa-crown'
    },
    yellow: {
        linear: 'from-yellow-500 to-yellow-600',
        icon: 'fa-star'
    }
};

document.querySelectorAll('.ticket-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        const type = this.dataset.ticket;
        const label = this.dataset.label;
        const color = this.dataset.color;
        
        // Mettre à jour les valeurs
        document.getElementById('drawer-title').textContent = label;
        document.getElementById('ticket-type').value = type;
        
        // Mettre à jour les couleurs
        const scheme = colorSchemes[color];
        modalHeader.className = `bg-linear-to-r ${scheme.linear} px-8 py-6 rounded-t-3xl`;
        modalIcon.querySelector('i').className = `fa-solid ${scheme.icon} text-2xl text-white`;
        
        // Gérer le champ prix
        const priceWrapper = document.getElementById('price-wrapper');
        const priceInput = document.getElementById('ticket-price');
        
        if(type === 'gratuit') {
            priceWrapper.classList.add('hidden');
            priceInput.value = 0;
            priceInput.required = false;
        } else {
            priceWrapper.classList.remove('hidden');
            priceInput.value = '';
            priceInput.required = true;
        }
        
        // Ouvrir le modal
        modal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    });
});

function closeModal() {
    modal.classList.add('hidden');
    document.body.style.overflow = 'auto';
}

// Fermer avec Escape
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape' && !modal.classList.contains('hidden')) {
        closeModal();
    }
});

// Fermer en cliquant sur le fond
modal.addEventListener('click', function(e) {
    if (e.target === modal) {
        closeModal();
    }
});
</script>
@endsection