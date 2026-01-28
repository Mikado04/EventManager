@extends('layouts.app')
@section('title', 'Mon Profil')

@section('content')
<div class="min-h-screen bg-linear-to-br from-blue-50 via-purple-50 to-pink-50 py-16 px-4">
    <div class="max-w-5xl mx-auto">
        <!-- Breadcrumb -->
        <nav class="flex items-center gap-2 text-sm text-secondaire-0/60 mb-6">
            <a href="{{ route('home') }}" class="hover:text-primaire-0 transition-colors">
                Accueil
            </a>
            <i class="fa-solid fa-chevron-right text-xs"></i>
            <span class="text-primaire-0 font-semibold">Mon profil</span>
        </nav>

        <!-- Header -->
        <div class="text-center mb-12">
            <div class="inline-flex items-center gap-2 bg-linear-to-r from-blue-500 to-purple-500 text-white px-6 py-2 rounded-full text-sm font-semibold mb-4 shadow-lg animate-bounce">
                <i class="fa-solid fa-user-circle"></i>
                <span>Espace personnel</span>
            </div>
            <h1 class="text-5xl font-extrabold text-transparent bg-clip-text bg-linear-to-r from-primaire-0 to-cta-0 mb-3">
                Mon Profil
            </h1>
            <p class="text-xl text-secondaire-0/70">
                Gérez vos informations personnelles et la sécurité de votre compte
            </p>
        </div>

        <!-- Section 1: Informations du profil -->
        <div class="bg-white rounded-3xl shadow-2xl overflow-hidden border border-gray-200 mb-8">
            <!-- Header -->
            <div class="bg-linear-to-r from-green-500 to-teal-500 px-8 py-6">
                <div class="flex items-center gap-4">
                    <div class="w-16 h-16 bg-white/20 backdrop-blur-sm rounded-full flex items-center justify-center">
                        <i class="fa-solid fa-user text-3xl text-white"></i>
                    </div>
                    <div>
                        <h2 class="text-2xl font-bold text-white">Informations personnelles</h2>
                        <p class="text-white/90">Mise à jour des informations sur l'utilisateur</p>
                    </div>
                </div>
            </div>

            <!-- Formulaire -->
            <form action="{{ route('auth.profile.update') }}" method="post" class="p-8">
                @csrf
                @method('PUT')

                <div class="space-y-6">
                    <!-- Nom -->
                    <div>
                        <label for="name" class="block text-sm font-semibold text-secondaire-0 mb-2">
                            Nom
                        </label>
                        <div class="relative">
                            <input 
                                type="text" 
                                id="name" 
                                name="name"
                                value="{{ old('name', $user->name) }}"
                                class="w-full pl-12 pr-4 py-3.5 bg-gray-50 border-2 border-gray-200 text-secondaire-0 rounded-xl focus:ring-4 focus:ring-green-200 focus:border-green-500 transition-all duration-300 placeholder:text-secondaire-0/40"
                                placeholder="Votre nom complet"
                            />
                            <i class="fa-solid fa-user absolute left-4 top-1/2 -translate-y-1/2 text-green-500/60"></i>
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
                            Email
                        </label>
                        <div class="relative">
                            <input 
                                type="email" 
                                id="email" 
                                name="email"
                                value="{{ old('email', $user->email) }}"
                                class="w-full pl-12 pr-4 py-3.5 bg-gray-50 border-2 border-gray-200 text-secondaire-0 rounded-xl focus:ring-4 focus:ring-green-200 focus:border-green-500 transition-all duration-300 placeholder:text-secondaire-0/40"
                                placeholder="votre@email.com"
                            />
                            <i class="fa-solid fa-envelope absolute left-4 top-1/2 -translate-y-1/2 text-green-500/60"></i>
                        </div>
                        @error('email')
                            <p class="mt-2 text-sm text-red-600 flex items-center gap-1">
                                <i class="fa-solid fa-circle-exclamation"></i>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>
                </div>

                <!-- Bouton -->
                <div class="mt-8 flex justify-end">
                    <button 
                        type="submit" 
                        class="inline-flex items-center gap-2 px-8 py-3.5 bg-linear-to-r from-green-500 to-teal-500 text-white font-semibold rounded-xl hover:shadow-xl hover:scale-105 transition-all duration-300">
                        <i class="fa-solid fa-check"></i>
                        Sauvegarder
                    </button>
                </div>
            </form>
        </div>

        <!-- Section 2: Mise à jour du mot de passe -->
        <div class="bg-white rounded-3xl shadow-2xl overflow-hidden border border-gray-200 mb-8">
            <!-- Header -->
            <div class="bg-linear-to-r from-orange-500 to-red-500 px-8 py-6">
                <div class="flex items-center gap-4">
                    <div class="w-16 h-16 bg-white/20 backdrop-blur-sm rounded-full flex items-center justify-center">
                        <i class="fa-solid fa-lock text-3xl text-white"></i>
                    </div>
                    <div>
                        <h2 class="text-2xl font-bold text-white">Mise à jour Mot de Passe</h2>
                        <p class="text-white/90">Assurez-vous d'un bon long mot de passe pour la sécurité de votre compte</p>
                    </div>
                </div>
            </div>

            <!-- Formulaire -->
            <form action="{{ route('auth.password.update') }}" method="post" class="p-8">
                @csrf
                @method('PUT')

                <div class="space-y-6">
                    <!-- Ancien mot de passe -->
                    <div>
                        <label for="password_ini" class="block text-sm font-semibold text-secondaire-0 mb-2">
                            Ancien Mot de Passe
                        </label>
                        <div class="relative">
                            <input 
                                type="password" 
                                id="password_ini" 
                                name="password_ini"
                                class="w-full pl-12 pr-12 py-3.5 bg-gray-50 border-2 border-gray-200 text-secondaire-0 rounded-xl focus:ring-4 focus:ring-orange-200 focus:border-orange-500 transition-all duration-300 placeholder:text-secondaire-0/40"
                                placeholder="••••••••"
                            />
                            <i class="fa-solid fa-lock absolute left-4 top-1/2 -translate-y-1/2 text-orange-500/60"></i>
                            <button 
                                type="button" 
                                onclick="togglePasswordVisibility('password_ini', 'toggleIcon1')" 
                                class="absolute right-4 top-1/2 -translate-y-1/2 text-secondaire-0/60 hover:text-orange-500 transition-colors">
                                <i id="toggleIcon1" class="fa-solid fa-eye"></i>
                            </button>
                        </div>
                        @error('password_ini')
                            <p class="mt-2 text-sm text-red-600 flex items-center gap-1">
                                <i class="fa-solid fa-circle-exclamation"></i>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- Nouveau mot de passe -->
                    <div>
                        <label for="password" class="block text-sm font-semibold text-secondaire-0 mb-2">
                            Nouveau Mot de Passe
                        </label>
                        <div class="relative">
                            <input 
                                type="password" 
                                id="password" 
                                name="password"
                                class="w-full pl-12 pr-12 py-3.5 bg-gray-50 border-2 border-gray-200 text-secondaire-0 rounded-xl focus:ring-4 focus:ring-orange-200 focus:border-orange-500 transition-all duration-300 placeholder:text-secondaire-0/40"
                                placeholder="••••••••"
                            />
                            <i class="fa-solid fa-lock absolute left-4 top-1/2 -translate-y-1/2 text-orange-500/60"></i>
                            <button 
                                type="button" 
                                onclick="togglePasswordVisibility('password', 'toggleIcon2')" 
                                class="absolute right-4 top-1/2 -translate-y-1/2 text-secondaire-0/60 hover:text-orange-500 transition-colors">
                                <i id="toggleIcon2" class="fa-solid fa-eye"></i>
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
                            <span>Utilisez au moins 8 caractères avec des lettres, chiffres et symboles</span>
                        </p>
                    </div>

                    <!-- Confirmation mot de passe -->
                    <div>
                        <label for="password_confirmation" class="block text-sm font-semibold text-secondaire-0 mb-2">
                            Confirmer Mot de Passe
                        </label>
                        <div class="relative">
                            <input 
                                type="password" 
                                id="password_confirmation" 
                                name="password_confirmation"
                                class="w-full pl-12 pr-12 py-3.5 bg-gray-50 border-2 border-gray-200 text-secondaire-0 rounded-xl focus:ring-4 focus:ring-orange-200 focus:border-orange-500 transition-all duration-300 placeholder:text-secondaire-0/40"
                                placeholder="••••••••"
                            />
                            <i class="fa-solid fa-lock absolute left-4 top-1/2 -translate-y-1/2 text-orange-500/60"></i>
                            <button 
                                type="button" 
                                onclick="togglePasswordVisibility('password_confirmation', 'toggleIcon3')" 
                                class="absolute right-4 top-1/2 -translate-y-1/2 text-secondaire-0/60 hover:text-orange-500 transition-colors">
                                <i id="toggleIcon3" class="fa-solid fa-eye"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Alerte sécurité -->
                <div class="mt-6 p-4 bg-blue-50 border-l-4 border-blue-500 rounded-lg">
                    <div class="flex items-start gap-3">
                        <i class="fa-solid fa-shield-halved text-xl text-blue-600 mt-1"></i>
                        <div class="text-sm text-blue-800">
                            <p class="font-bold mb-1">Conseil de sécurité</p>
                            <p>Assurez-vous d'utiliser un mot de passe fort et unique pour protéger votre compte.</p>
                        </div>
                    </div>
                </div>

                <!-- Bouton -->
                <div class="mt-8 flex justify-end">
                    <button 
                        type="submit" 
                        class="inline-flex items-center gap-2 px-8 py-3.5 bg-linear-to-r from-orange-500 to-red-500 text-white font-semibold rounded-xl hover:shadow-xl hover:scale-105 transition-all duration-300">
                        <i class="fa-solid fa-key"></i>
                        Sauvegarder
                    </button>
                </div>
            </form>
        </div>

        <!-- Section 3: Zone dangereuse - Suppression du compte -->
        <div class="bg-white rounded-3xl shadow-2xl overflow-hidden border-2 border-red-300">
            <!-- Header -->
            <div class="bg-linear-to-r from-red-500 to-pink-500 px-8 py-6">
                <div class="flex items-center gap-4">
                    <div class="w-16 h-16 bg-white/20 backdrop-blur-sm rounded-full flex items-center justify-center">
                        <i class="fa-solid fa-exclamation-triangle text-3xl text-white"></i>
                    </div>
                    <div>
                        <h2 class="text-2xl font-bold text-white">Supprimer Votre Compte</h2>
                        <p class="text-white/90">Actions irréversibles sur votre compte</p>
                    </div>
                </div>
            </div>

            <div class="p-8">
                <!-- Alerte -->
                <div class="bg-red-50 border-2 border-red-500 rounded-xl p-6 mb-6">
                    <div class="flex items-start gap-4">
                        <i class="fa-solid fa-triangle-exclamation text-4xl text-red-600 mt-1"></i>
                        <div>
                            <h3 class="text-lg font-bold text-red-900 mb-3">Attention : Action irréversible</h3>
                            <div class="space-y-2 text-sm text-red-800">
                                <p class="flex items-start gap-2">
                                    <i class="fa-solid fa-circle text-xs mt-1.5"></i>
                                    <span>Sachez qu'une fois ce bouton appuyé, toutes les informations ayant rapport avec votre compte vont totalement disparaître.</span>
                                </p>
                                <p class="flex items-start gap-2">
                                    <i class="fa-solid fa-circle text-xs mt-1.5"></i>
                                    <span>Donc soyez sûr de bien vouloir effectuer l'opération avant.</span>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Formulaire de suppression -->
                <form action="" method="post">
                    @csrf
                    @method('DELETE')
                    
                    <div class="flex flex-col sm:flex-row items-center justify-between gap-4 bg-gray-50 rounded-xl p-6">
                        <div>
                            <p class="font-bold text-secondaire-0 mb-1">Supprimer définitivement mon compte</p>
                            <p class="text-sm text-secondaire-0/70">Une fois supprimé, il n'y a aucun retour en arrière possible</p>
                        </div>
                        <button 
                            type="submit" 
                            onclick="return confirm('Voulez vous vraiment faire cette action ?');"
                            class="shrink-0 inline-flex items-center gap-2 px-6 py-3 bg-red-600 hover:bg-red-700 text-white font-bold rounded-xl transition-all duration-300 shadow-lg hover:shadow-xl">
                            <i class="fa-solid fa-trash-can"></i>
                            Supprimer le compte
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Informations supplémentaires -->
        <div class="mt-8 bg-linear-to-r from-blue-50 to-purple-50 border-l-4 border-blue-500 rounded-xl p-6">
            <div class="flex items-start gap-4">
                <i class="fa-solid fa-info-circle text-3xl text-blue-500 mt-1"></i>
                <div>
                    <h3 class="text-lg font-bold text-blue-900 mb-3">Besoin d'aide ?</h3>
                    <div class="space-y-2 text-sm text-blue-800">
                        <p>Si vous rencontrez des problèmes avec votre compte ou avez des questions :</p>
                        <div class="flex flex-wrap gap-4 mt-3">
                            <a href="mailto:support@eventmanager.com" class="inline-flex items-center gap-2 text-blue-600 hover:text-blue-800 font-semibold">
                                <i class="fa-solid fa-envelope"></i>
                               amichee98@gmail.com.com
                            </a>
                            <a href="tel:+2290158508560" class="inline-flex items-center gap-2 text-blue-600 hover:text-blue-800 font-semibold">
                                <i class="fa-solid fa-phone"></i>
                                +229 01 58 50 85 60
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Scripts -->
<script>
// Toggle password visibility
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