@extends('layouts.app')

@section('title', 'Accueil - EventManager')

@section('content')

@auth
    <!-- Page d'accueil pour utilisateurs connectés -->
    <div class="min-h-screen bg-linear-to-br from-blue-50 via-purple-50 to-pink-50">
        <!-- Hero Section Connecté -->
        <section class="relative overflow-hidden py-20 px-4">
            <div class="max-w-7xl mx-auto">
                <div class="text-center mb-12">
                    <div class="inline-flex items-center gap-2 bg-linear-to-r from-green-500 to-teal-500 text-white px-6 py-2 rounded-full text-sm font-semibold mb-6 shadow-lg animate-bounce">
                        <span>Bienvenue {{ Auth::user()->name }} !</span>
                    </div>
                    <h1 class="text-6xl font-extrabold text-transparent bg-clip-text bg-linear-to-r from-primaire-0 to-cta-0 mb-6">
                        Tableau de Bord
                    </h1>
                    <p class="text-2xl text-secondaire-0/70 max-w-3xl mx-auto">
                        Gérez vos événements et découvrez de nouvelles opportunités
                    </p>
                </div>

                <!-- Actions rapides -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-16">
                    <!-- Créer un événement -->
                    <a href="{{ route('events.create') }}" 
                       class="group bg-white rounded-2xl shadow-xl hover:shadow-2xl transition-all duration-300 overflow-hidden border border-primaire-200 transform hover:-translate-y-2">
                        <div class="bg-linear-to-r from-primaire-0 to-cta-0 p-6">
                            <div class="w-16 h-16 bg-white/20 backdrop-blur-sm rounded-xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform duration-300">
                                <i class="fa-solid fa-plus-circle text-4xl text-white"></i>
                            </div>
                            <h3 class="text-2xl font-bold text-white mb-2">Créer un événement</h3>
                            <p class="text-white/90">Lancez votre prochain événement en quelques clics</p>
                        </div>
                        <div class="p-6 bg-primaire-50">
                            <p class="text-primaire-0 font-semibold flex items-center gap-2">
                                Commencer maintenant
                                <i class="fa-solid fa-arrow-right group-hover:translate-x-2 transition-transform duration-300"></i>
                            </p>
                        </div>
                    </a>

                    <!-- Mes événements -->
                    <a href="{{ route('events.index') }}" 
                       class="group bg-white rounded-2xl shadow-xl hover:shadow-2xl transition-all duration-300 overflow-hidden border border-blue-200 transform hover:-translate-y-2">
                        <div class="bg-linear-to-r from-blue-500 to-purple-500 p-6">
                            <div class="w-16 h-16 bg-white/20 backdrop-blur-sm rounded-xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform duration-300">
                                <i class="fa-solid fa-calendar-days text-4xl text-white"></i>
                            </div>
                            <h3 class="text-2xl font-bold text-white mb-2">Mes événements</h3>
                            <p class="text-white/90">Gérez et suivez vos événements en cours</p>
                        </div>
                        <div class="p-6 bg-blue-50">
                            <p class="text-blue-600 font-semibold flex items-center gap-2">
                                Voir mes événements
                                <i class="fa-solid fa-arrow-right group-hover:translate-x-2 transition-transform duration-300"></i>
                            </p>
                        </div>
                    </a>

                    <!-- Mes tickets -->
                    <a href="{{ route('myTicket') }}" 
                       class="group bg-white rounded-2xl shadow-xl hover:shadow-2xl transition-all duration-300 overflow-hidden border border-purple-200 transform hover:-translate-y-2">
                        <div class="bg-linear-to-r from-purple-500 to-pink-500 p-6">
                            <div class="w-16 h-16 bg-white/20 backdrop-blur-sm rounded-xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform duration-300">
                                <i class="fa-solid fa-ticket text-4xl text-white"></i>
                            </div>
                            <h3 class="text-2xl font-bold text-white mb-2">Mes tickets</h3>
                            <p class="text-white/90">Consultez vos billets et réservations</p>
                        </div>
                        <div class="p-6 bg-purple-50">
                            <p class="text-purple-600 font-semibold flex items-center gap-2">
                                Voir mes tickets
                                <i class="fa-solid fa-arrow-right group-hover:translate-x-2 transition-transform duration-300"></i>
                            </p>
                        </div>
                    </a>
                </div>

                <!-- Événements à venir -->
                <div class="text-center mb-8">
                    <h2 class="text-4xl font-extrabold text-primaire-0 mb-4">
                        Événements à découvrir
                    </h2>
                    <p class="text-xl text-secondaire-0/70">
                        Ne manquez pas ces événements populaires
                    </p>
                </div>

                <div class="text-center">
                    <a href="{{ route('events.published') }}" 
                       class="inline-flex items-center gap-2 px-8 py-4 bg-linear-to-r from-primaire-0 to-cta-0 text-white font-semibold rounded-xl hover:shadow-xl hover:scale-105 transition-all duration-300 text-lg">
                        Découvrir tous les événements
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </section>
    </div>

@else
    <!-- Page d'accueil pour visiteurs non connectés -->
    <div class="min-h-screen bg-linear-to-br from-blue-50 via-purple-50 to-pink-50">
        <!-- Hero Section -->
        <section class="relative overflow-hidden pt-32 pb-20 px-4">
            <!-- Éléments décoratifs -->
            <div class="absolute top-20 left-10 w-72 h-72 bg-primaire-200 rounded-full mix-blend-multiply filter blur-xl opacity-70 animate-blob"></div>
            <div class="absolute top-40 right-10 w-72 h-72 bg-cta-200 rounded-full mix-blend-multiply filter blur-xl opacity-70 animate-blob animation-delay-2000"></div>
            <div class="absolute bottom-20 left-1/2 w-72 h-72 bg-purple-200 rounded-full mix-blend-multiply filter blur-xl opacity-70 animate-blob animation-delay-4000"></div>

            <div class="max-w-7xl mx-auto relative z-10">
                <div class="text-center">
                    <div class="inline-flex items-center gap-2 bg-white/80 backdrop-blur-sm text-primaire-0 px-6 py-3 rounded-full text-sm font-semibold mb-8 shadow-lg">
                        <i class="fa-solid fa-sparkles"></i>
                        <span>Plateforme de gestion d'événements </span>
                    </div>

                    <h1 class="text-7xl md:text-8xl font-extrabold mb-8">
                        <span class="text-transparent bg-clip-text bg-linear-to-r from-primaire-0 to-cta-0">
                            Organisez.
                        </span>
                        <br>
                        <span class="text-transparent bg-clip-text bg-linear-to-r from-cta-0 to-primaire-0">
                            Participez.
                        </span>
                        <br>
                        <span class="text-transparent bg-clip-text bg-linear-to-r from-primaire-0 to-purple-600">
                            Vivez l'instant.
                        </span>
                    </h1>

                    <p class="text-2xl md:text-3xl text-secondaire-0/70 mb-12 max-w-3xl mx-auto leading-relaxed">
                        La plateforme tout-en-un pour créer, gérer et découvrir les meilleurs événements
                    </p>

                    <!-- CTA Buttons -->
                    <div class="flex flex-col sm:flex-row gap-6 justify-center items-center mb-16">
                        <a href="{{ route('auth.register') }}" 
                           class="group inline-flex items-center gap-3 px-10 py-5 bg-linear-to-r from-primaire-0 to-cta-0 text-white font-bold rounded-2xl hover:shadow-2xl hover:scale-110 transition-all duration-300 text-xl">
                            
                            Commencer gratuitement
                            <i class="fa-solid fa-arrow-right group-hover:translate-x-2 transition-transform"></i>
                        </a>

                        <a href="{{ route('events.published') }}" 
                           class="inline-flex items-center gap-3 px-10 py-5 bg-white border-2 border-primaire-0 text-primaire-0 font-bold rounded-2xl hover:bg-primaire-0 hover:text-white transition-all duration-300 text-xl shadow-lg">
                            
                            Découvrir les événements
                        </a>
                    </div>

                    <!-- Stats -->
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-8 max-w-4xl mx-auto">
                        <div class="bg-white/80 backdrop-blur-sm rounded-2xl p-6 shadow-lg">
                            <p class="text-4xl font-bold text-primaire-0 mb-2">500+</p>
                            <p class="text-secondaire-0/70 font-medium">Événements créés</p>
                        </div>
                        <div class="bg-white/80 backdrop-blur-sm rounded-2xl p-6 shadow-lg">
                            <p class="text-4xl font-bold text-cta-0 mb-2">10K+</p>
                            <p class="text-secondaire-0/70 font-medium">Participants</p>
                        </div>
                        <div class="bg-white/80 backdrop-blur-sm rounded-2xl p-6 shadow-lg">
                            <p class="text-4xl font-bold text-purple-600 mb-2">50+</p>
                            <p class="text-secondaire-0/70 font-medium">Organisateurs</p>
                        </div>
                        <div class="bg-white/80 backdrop-blur-sm rounded-2xl p-6 shadow-lg">
                            <p class="text-4xl font-bold text-green-600 mb-2">4.9/5</p>
                            <p class="text-secondaire-0/70 font-medium">Satisfaction</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Section Fonctionnalités -->
        <section class="py-20 px-4 bg-white">
            <div class="max-w-7xl mx-auto">
                <div class="text-center mb-16">
                    <h2 class="text-5xl font-extrabold text-primaire-0 mb-4">
                        Pourquoi choisir EventManager ?
                    </h2>
                    <p class="text-xl text-secondaire-0/70">
                        Tout ce dont vous avez besoin pour réussir vos événements
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <!-- Feature 1 -->
                    <div class="group bg-linear-to-br from-blue-50 to-purple-50 rounded-2xl p-8 hover:shadow-2xl transition-all duration-300 border border-blue-200">
                        <div class="w-20 h-20 bg-linear-to-r from-blue-500 to-purple-500 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300">
                            <i class="fa-solid fa-bolt text-4xl text-white"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-primaire-0 mb-4">Création rapide</h3>
                        <p class="text-secondaire-0/70 leading-relaxed">
                            Créez votre événement en moins de 5 minutes avec notre interface intuitive
                        </p>
                    </div>

                    <!-- Feature 2 -->
                    <div class="group bg-linear-to-br from-green-50 to-teal-50 rounded-2xl p-8 hover:shadow-2xl transition-all duration-300 border border-green-200">
                        <div class="w-20 h-20 bg-linear-to-r from-green-500 to-teal-500 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300">
                            <i class="fa-solid fa-credit-card text-4xl text-white"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-primaire-0 mb-4">Paiement sécurisé</h3>
                        <p class="text-secondaire-0/70 leading-relaxed">
                            Système de paiement mobile intégré avec KKiaPay pour une expérience fluide
                        </p>
                    </div>

                    <!-- Feature 3 -->
                    <div class="group bg-linear-to-br from-purple-50 to-pink-50 rounded-2xl p-8 hover:shadow-2xl transition-all duration-300 border border-purple-200">
                        <div class="w-20 h-20 bg-linear-to-r from-purple-500 to-pink-500 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300">
                            <i class="fa-solid fa-qrcode text-4xl text-white"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-primaire-0 mb-4">Tickets digitaux</h3>
                        <p class="text-secondaire-0/70 leading-relaxed">
                            QR codes uniques pour chaque participant avec scan en temps réel
                        </p>
                    </div>

                    <!-- Feature 4 -->
                    <div class="group bg-linear-to-br from-orange-50 to-red-50 rounded-2xl p-8 hover:shadow-2xl transition-all duration-300 border border-orange-200">
                        <div class="w-20 h-20 bg-linear-to-r from-orange-500 to-red-500 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300">
                            <i class="fa-solid fa-chart-line text-4xl text-white"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-primaire-0 mb-4">Statistiques en direct</h3>
                        <p class="text-secondaire-0/70 leading-relaxed">
                            Suivez les ventes, participants et revenus en temps réel
                        </p>
                    </div>

                    <!-- Feature 5 -->
                    <div class="group bg-linear-to-br from-yellow-50 to-orange-50 rounded-2xl p-8 hover:shadow-2xl transition-all duration-300 border border-yellow-200">
                        <div class="w-20 h-20 bg-linear-to-r from-yellow-500 to-orange-500 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300">
                            <i class="fa-solid fa-ticket text-4xl text-white"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-primaire-0 mb-4">Multi-catégories</h3>
                        <p class="text-secondaire-0/70 leading-relaxed">
                            Gratuit, Standard, VIP, Gold - adaptez vos tickets à votre public
                        </p>
                    </div>

                    <!-- Feature 6 -->
                    <div class="group bg-linear-to-br from-indigo-50 to-blue-50 rounded-2xl p-8 hover:shadow-2xl transition-all duration-300 border border-indigo-200">
                        <div class="w-20 h-20 bg-linear-to-r from-indigo-500 to-blue-500 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300">
                            <i class="fa-solid fa-headset text-4xl text-white"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-primaire-0 mb-4">Support 24/7</h3>
                        <p class="text-secondaire-0/70 leading-relaxed">
                            Notre équipe est toujours disponible pour vous accompagner
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Section CTA Final -->
        <section class="py-20 px-4 bg-linear-to-r from-primaire-0 to-cta-0">
            <div class="max-w-4xl mx-auto text-center">
                <h2 class="text-4xl font-extrabold text-white mb-6">
                    Prêt à créer votre premier événement ?
                </h2>
                <p class="text-2xl text-white/90 mb-10">
                    Rejoignez des centaines d'organisateurs qui font confiance à EventManager
                </p>
                <div class="flex flex-col sm:flex-row gap-6 justify-center">
                    <a href="{{ route('auth.register') }}" 
                       class="inline-flex items-center gap-3 px-10 py-5 bg-white text-primaire-0 font-bold rounded-2xl hover:shadow-2xl hover:scale-110 transition-all duration-300 text-xl">
                        <i class="fa-solid fa-user-plus"></i>
                        S'inscrire gratuitement
                    </a>
                    <a href="{{ route('auth.login') }}" 
                       class="inline-flex items-center gap-3 px-10 py-5 bg-transparent border-2 border-white text-white font-bold rounded-2xl hover:bg-white hover:text-primaire-0 transition-all duration-300 text-xl">
                        <i class="fa-solid fa-right-to-bracket"></i>
                        Se connecter
                    </a>
                </div>
            </div>
        </section>
    </div>

    <!-- Animations CSS -->
    <style>
        @keyframes blob {
            0%, 100% { transform: translate(0, 0) scale(1); }
            25% { transform: translate(20px, -50px) scale(1.1); }
            50% { transform: translate(-20px, 20px) scale(0.9); }
            75% { transform: translate(50px, 50px) scale(1.05); }
        }

        .animate-blob {
            animation: blob 7s infinite;
        }

        .animation-delay-2000 {
            animation-delay: 2s;
        }

        .animation-delay-4000 {
            animation-delay: 4s;
        }
    </style>
@endauth

@endsection