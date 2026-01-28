@extends('layouts.app')

@section('title', 'Inscription')

@section('content')
<div class="min-h-screen bg-linear-to-br from-blue-50 via-purple-50 to-pink-50 flex items-center justify-center py-16 px-4">
    <div class="max-w-6xl w-full grid grid-cols-1 lg:grid-cols-2 gap-8 items-center">
        <!-- Section gauche - Message de bienvenue -->
        <div class="hidden lg:block">
            <div class="text-center lg:text-left">  
                
                <h1 class="text-6xl font-extrabold text-transparent bg-clip-text bg-linear-to-r from-primaire-0 to-cta-0 mb-6">
                    Créez votre compte
                </h1>
                
                <p class="text-2xl text-secondaire-0/70 mb-8 leading-relaxed">
                    Démarrez votre aventure EventManager et créez des événements inoubliables
                </p>

                <!-- Avantages -->
                <div class="space-y-4">
                    <div class="flex items-start gap-4 bg-white/80 backdrop-blur-sm rounded-xl p-4 shadow-lg">
                        <div class="w-12 h-12 bg-linear-to-r from-blue-500 to-purple-500 rounded-lg flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-rocket text-white text-xl"></i>
                        </div>
                        <div>
                            <h3 class="font-bold text-primaire-0 mb-1">Gratuit et sans engagement</h3>
                            <p class="text-sm text-secondaire-0/70">Créez un compte en 2 minutes, aucune carte requise</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-4 bg-white/80 backdrop-blur-sm rounded-xl p-4 shadow-lg">
                        <div class="w-12 h-12 bg-linear-to-r from-green-500 to-teal-500 rounded-lg flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-calendar-plus text-white text-xl"></i>
                        </div>
                        <div>
                            <h3 class="font-bold text-primaire-0 mb-1">Créez des événements</h3>
                            <p class="text-sm text-secondaire-0/70">Organisez et gérez vos événements facilement</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-4 bg-white/80 backdrop-blur-sm rounded-xl p-4 shadow-lg">
                        <div class="w-12 h-12 bg-linear-to-r from-purple-500 to-pink-500 rounded-lg flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-users text-white text-xl"></i>
                        </div>
                        <div>
                            <h3 class="font-bold text-primaire-0 mb-1">Rejoignez la communauté</h3>
                            <p class="text-sm text-secondaire-0/70">Plus de 10 000 utilisateurs actifs</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section droite - Formulaire d'inscription -->
        <div>
            <div class="bg-white rounded-3xl shadow-2xl overflow-hidden border border-gray-200">
                <!-- Header du formulaire -->
                <div class="bg-linear-to-r from-primaire-0 to-cta-0 p-8 text-center">
                    <div class="w-20 h-20 bg-white/20 backdrop-blur-sm rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fa-solid fa-user-plus text-4xl text-white"></i>
                    </div>
                    <h2 class="text-3xl font-bold text-white mb-2">
                        Inscription
                    </h2>
                    <p class="text-white/90">
                        Créez votre compte EventManager
                    </p>
                </div>

                <!-- Formulaire -->
                <form method="post" action="{{ route('auth.register') }}" class="p-8 md:p-10">
                    @csrf

                    <!-- Nom -->
                    <div class="mb-6">
                        <label for="name" class="block text-sm font-semibold text-secondaire-0 mb-2">
                            Nom complet
                        </label>
                        <div class="relative">
                            <input 
                                value="{{ old('name') }}" 
                                name="name" 
                                type="text" 
                                id="name" 
                                class="w-full pl-12 pr-4 py-3.5 bg-gray-50 text-secondaire-0 rounded-xl focus:ring-4 focus:ring-primaire-200 focus:border-primaire-0 transition-all duration-300 placeholder:text-secondaire-0/40 @error('name') border-red-500 @enderror" 
                                placeholder="Votre nom complet" 
                                required 
                            />
                            <i class="fa-solid fa-user absolute left-4 top-1/2 -translate-y-1/2 text-primaire-0/60"></i>
                        </div>
                        @error('name')
                            <p class="mt-2 text-sm text-red-600 flex items-center gap-1">
                                <i class="fa-solid fa-circle-exclamation"></i>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- Email -->
                    <div class="mb-6">
                        <label for="email" class="block text-sm font-semibold text-secondaire-0 mb-2">
                            Adresse email
                        </label>
                        <div class="relative">
                            <input 
                                value="{{ old('email') }}" 
                                name="email" 
                                type="email" 
                                id="email" 
                                class="w-full pl-12 pr-4 py-3.5 bg-gray-50 text-secondaire-0 rounded-xl focus:ring-4 focus:ring-primaire-200 focus:border-primaire-0 transition-all duration-300 placeholder:text-secondaire-0/40 @error('email') border-red-500 @enderror" 
                                placeholder="exemple@email.com" 
                                required 
                            />
                            <i class="fa-solid fa-envelope absolute left-4 top-1/2 -translate-y-1/2 text-primaire-0/60"></i>
                        </div>
                        @error('email')
                            <p class="mt-2 text-sm text-red-600 flex items-center gap-1">
                                <i class="fa-solid fa-circle-exclamation"></i>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- Mot de passe -->
                    <div class="mb-6">
                        <label for="password" class="block text-sm font-semibold text-secondaire-0 mb-2">
                            Mot de passe
                        </label>
                        <div class="relative">
                            <input 
                                name="password" 
                                type="password" 
                                id="password" 
                                class="w-full pl-12 pr-12 py-3.5 bg-gray-50 text-secondaire-0 rounded-xl focus:ring-4 focus:ring-primaire-200 focus:border-primaire-0 transition-all duration-300 placeholder:text-secondaire-0/40 @error('password') border-red-500 @enderror" 
                                placeholder="Minimum 8 caractères" 
                                required 
                            />
                            <i class="fa-solid fa-lock absolute left-4 top-1/2 -translate-y-1/2 text-primaire-0/60"></i>
                            <button 
                                type="button" 
                                onclick="togglePasswordVisibility('password', 'toggleIcon1')" 
                                class="absolute right-4 top-1/2 -translate-y-1/2 text-pen-0/60 hover:text-primaire-0 transition-colors">
                                <i id="toggleIcon1" class="fa-solid fa-eye"></i>
                            </button>
                        </div>
                        @error('password')
                            <p class="mt-2 text-sm text-red-600 flex items-center gap-1">
                                <i class="fa-solid fa-circle-exclamation"></i>
                                {{ $message }}
                            </p>
                        @enderror
                        <p class="mt-2 text-xs text-secondaire-0/60 flex items-start gap-2">
                            <i class="fa-solid fa-info-circle mt-0.5"></i>
                            <span>Utilisez au moins 8 caractères avec des lettres et chiffres</span>
                        </p>
                    </div>

                    <!-- Confirmation mot de passe -->
                    <div class="mb-6">
                        <label for="password_confirmation" class="block text-sm font-semibold text-secondaire-0 mb-2">
                            Confirmer le mot de passe
                        </label>
                        <div class="relative">
                            <input 
                                name="password_confirmation" 
                                type="password" 
                                id="password_confirmation" 
                                class="w-full pl-12 pr-12 py-3.5 bg-gray-50 text-secondaire-0 rounded-xl focus:ring-4 focus:ring-primaire-200 focus:border-primaire-0 transition-all duration-300 placeholder:text-secondaire-0/40" 
                                placeholder="Confirmez votre mot de passe" 
                                required 
                            />
                            <i class="fa-solid fa-lock absolute left-4 top-1/2 -translate-y-1/2 text-primaire-0/60"></i>
                            <button 
                                type="button" 
                                onclick="togglePasswordVisibility('password_confirmation', 'toggleIcon2')" 
                                class="absolute right-4 top-1/2 -translate-y-1/2 text-pen-0/60 hover:text-primaire-0 transition-colors">
                                <i id="toggleIcon2" class="fa-solid fa-eye"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Conditions d'utilisation -->
                    <div class="mb-6">
                        <label class="flex items-start gap-3 cursor-pointer">
                            <input type="checkbox" required class="w-5 h-5 text-primaire-0 bg-gray-100 border-gray-300 rounded focus:ring-primaire-500 focus:ring-2 mt-0.5">
                            <span class="text-sm text-secondaire-0/70">
                                J'accepte les <a href="#" class="text-primaire-0 hover:text-cta-0 font-semibold">conditions d'utilisation</a> et la <a href="#" class="text-primaire-0 hover:text-cta-0 font-semibold">politique de confidentialité</a>
                            </span>
                        </label>
                    </div>

                    <!-- Bouton d'inscription -->
                    <button 
                        type="submit" 
                        class="w-full inline-flex items-center justify-center gap-2 px-6 py-4 bg-linear-to-r from-primaire-0 to-cta-0 text-white font-bold rounded-xl hover:shadow-xl hover:scale-105 transition-all duration-300 text-lg">
                        <i class="fa-solid fa-user-plus"></i>
                        Créer mon compte
                    </button>

                    <!-- Divider -->
                    <div class="relative my-8">
                        <div class="absolute inset-0 flex items-center">
                            <div class="w-full border-t border-gray-300"></div>
                        </div>
                        <div class="relative flex justify-center text-sm">
                            <span class="px-4 bg-white text-secondaire-0/60">Ou</span>
                        </div>
                    </div>

                    <!-- Lien connexion -->
                    <div class="text-center">
                        <p class="text-secondaire-0/70 mb-4">
                            Vous avez déjà un compte ?
                        </p>
                        <a href="{{ route('auth.login') }}" 
                           class="inline-flex items-center gap-2 px-6 py-3 border-2 border-primaire-0 text-primaire-0 font-semibold rounded-xl hover:bg-primaire-0 hover:text-white transition-all duration-300">
                            <i class="fa-solid fa-right-to-bracket"></i>
                            Se connecter
                        </a>
                    </div>
                </form>
            </div>

            <!-- Sécurité -->
            
        </div>
    </div>
</div>

<!-- Script pour toggle password visibility -->
<script>
function togglePasswordVisibility(inputId, iconId) {
    const input = document.getElementById(inputId);
    const icon = document.getElementById(iconId);
    
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
}
</script>
@endsection