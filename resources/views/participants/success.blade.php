@extends('layouts.app')

@section('title', 'Mon Ticket')

@section('content')
<div class="min-h-screen bg-linear-to-br from-blue-50 via-purple-50 to-pink-50 py-16 px-4">
    <div class="max-w-2xl mx-auto">
        <!-- Header -->
        <div class="text-center mb-12">
            <div class="inline-flex items-center gap-2 bg-linear-to-r from-green-500 to-teal-500 text-white px-6 py-2 rounded-full text-sm font-semibold mb-4 shadow-lg animate-pulse">
                <i class="fa-solid fa-circle-check"></i>
                <span>Ticket Confirmé</span>
            </div>
            <h1 class="text-5xl font-extrabold text-transparent bg-clip-text bg-linear-to-r from-primaire-0 to-cta-0 mb-3">
                Votre Ticket
            </h1>
            <p class="text-xl text-secondaire-0/70">
                Présentez ce QR code à l'entrée de l'événement
            </p>
        </div>

        <!-- Carte du ticket -->
        <div class="bg-white rounded-3xl shadow-2xl overflow-hidden border border-gray-200 transform hover:scale-105 transition-all duration-300">
            <!-- Header de la carte -->
            <div class="bg-linear-to-r from-primaire-0 to-cta-0 p-8 text-center">
                <div class="w-20 h-20 bg-white/20 backdrop-blur-sm rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fa-solid fa-ticket text-4xl text-white"></i>
                </div>
                <h2 class="text-2xl font-bold text-white mb-2">
                    E-Ticket
                </h2>
                <p class="text-white/90 text-sm">
                    Code d'accès unique
                </p>
            </div>
            <!-- QR Code -->
            <div class="p-12 text-center">
                <div class="inline-block p-6 bg-white rounded-2xl shadow-lg border-4 border-primaire-100">
                    {!! $qr_code !!}
                </div>
                
                <div class="mt-8 p-4 bg-yellow-50 border-l-4 border-yellow-500 rounded-lg">
                    <div class="flex items-start gap-3">
                        <i class="fa-solid fa-exclamation-triangle text-2xl text-yellow-600 mt-1"></i>
                        <div class="text-left">
                            <p class="font-bold text-yellow-800 mb-1">Important !</p>
                            <p class="text-sm text-yellow-700">
                                Ce QR code est <span class="font-bold">unique et personnel</span>. Ne le partagez pas. Il ne peut être scanné qu'une seule fois.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Footer de la carte avec instructions -->
            <div class="bg-gray-50 px-8 py-6 border-t border-gray-200">
                <h3 class="text-lg font-bold text-primaire-0 mb-4 flex items-center gap-2">
                    <i class="fa-solid fa-info-circle"></i>
                    Instructions
                </h3>
                <div class="space-y-3 text-sm text-secondaire-0/70">
                    <div class="flex items-start gap-3">
                        <div class="w-8 h-8 bg-primaire-100 rounded-lg flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-1 text-primaire-0"></i>
                        </div>
                        <p>Présentez ce QR code à l'entrée de l'événement</p>
                    </div>
                    <div class="flex items-start gap-3">
                        <div class="w-8 h-8 bg-primaire-100 rounded-lg flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-2 text-primaire-0"></i>
                        </div>
                        <p>Le personnel scannera votre code pour valider votre accès</p>
                    </div>
                    <div class="flex items-start gap-3">
                        <div class="w-8 h-8 bg-primaire-100 rounded-lg flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-3 text-primaire-0"></i>
                        </div>
                        <p>Prenez une capture d'écran par sécurité</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Boutons d'action -->
        <div class="mt-8 grid grid-cols-1 md:grid-cols-2 gap-4">
            <button onclick="window.print()" 
                class="inline-flex items-center justify-center gap-2 px-6 py-3.5 bg-white border-2 border-primaire-0 text-primaire-0 font-semibold rounded-xl hover:bg-primaire-0 hover:text-white transition-all duration-300 shadow-lg">
                <i class="fa-solid fa-print"></i>
                Imprimer le ticket
            </button>
            
            <a href="{{ route('myTicket') }}" 
                class="inline-flex items-center justify-center gap-2 px-6 py-3.5 bg-linear-to-r from-primaire-0 to-cta-0 text-white font-semibold rounded-xl hover:shadow-xl hover:scale-105 transition-all duration-300">
                <i class="fa-solid fa-list"></i>
                Voir tous mes tickets
            </a>
        </div>

        <!-- Conseils supplémentaires -->
        <div class="mt-8 bg-linear-to-r from-blue-50 to-purple-50 border-l-4 border-blue-500 rounded-xl p-6">
            <div class="flex items-start gap-4">
                <div>
                    <h3 class="text-lg font-bold text-blue-900 mb-3"> Conseils pour le jour J</h3>
                    <div class="grid md:grid-cols-2 gap-3 text-sm text-blue-800">
                        <div class="flex items-start gap-2">
                            <i class="fa-solid fa-check text-green-600 mt-1"></i>
                            <span>Arrivez 15-30 minutes avant le début</span>
                        </div>
                        <div class="flex items-start gap-2">
                            <i class="fa-solid fa-check text-green-600 mt-1"></i>
                            <span>Vérifiez la batterie de votre téléphone</span>
                        </div>
                        <div class="flex items-start gap-2">
                            <i class="fa-solid fa-check text-green-600 mt-1"></i>
                            <span>Ayez une pièce d'identité sur vous</span>
                        </div>
                        <div class="flex items-start gap-2">
                            <i class="fa-solid fa-check text-green-600 mt-1"></i>
                            <span>Augmentez la luminosité de l'écran pour faciliter le scan</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Styles pour l'impression -->
<style>
    @media print {
        body * {
            visibility: hidden;
        }
        .bg-white.rounded-3xl, .bg-white.rounded-3xl * {
            visibility: visible;
        }
        .bg-white.rounded-3xl {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
            box-shadow: none;
        }
        button, .bg-linear-to-r.from-blue-50 {
            display: none !important;
        }
    }
</style>
@endsection