@extends('layouts.app')

@section('title', 'Modifier l\'événement')

@section('content')
<div class="min-h-screen bg-linear-to-br from-blue-50 via-purple-50 to-pink-50 py-16 px-4">
    <div class="max-w-4xl mx-auto">
        <!-- Breadcrumb -->
        <nav class="flex items-center gap-2 text-sm text-secondaire-0/60 mb-6">
            <a href="{{ route('events.index') }}" class="hover:text-primaire-0 transition-colors">
                Mes événements
            </a>
            <i class="fa-solid fa-chevron-right text-xs"></i>
            <span class="text-primaire-0 font-semibold">Modifier l'événement</span>
        </nav>

        <!-- Header -->
        <div class="text-center mb-12">
            <div class="inline-flex items-center gap-2 bg-linear-to-r from-orange-500 to-red-500 text-white px-6 py-2 rounded-full text-sm font-semibold mb-4 shadow-lg animate-bounce">
                <i class="fa-solid fa-secondaire-to-square"></i>
                <span>Mode édition</span>
            </div>
            <h1 class="text-5xl font-extrabold text-transparent bg-clip-text bg-linear-to-r from-primaire-0 to-cta-0 mb-3">
                Modifier l'événement
            </h1>
            <p class="text-xl text-secondaire-0/70">
                Mettez à jour les informations de votre événement
            </p>
        </div>

        <!-- Formulaire -->
        <div class="bg-white rounded-3xl shadow-2xl overflow-hidden border border-gray-200">
            <!-- Progress Bar -->
            <div class="bg-linear-to-r from-orange-500 to-red-500 h-2"></div>
            
            <form action="{{ route('events.update', $event) }}" method="post" enctype="multipart/form-data" class="p-8 md:p-12">
                @csrf
                @method('PUT')

                <!-- Section 1: Bannière actuelle + Upload -->
                <div class="mb-10">
                    <div class="flex items-center gap-3 mb-6">
                        <div>
                            <h2 class="text-2xl font-bold text-primaire-0">Bannière de l'événement</h2>
                            <p class="text-sm text-secondaire-0/60">Modifiez l'image de votre événement</p>
                        </div>
                    </div>

                    <!-- Aperçu de la bannière actuelle -->
                    @if($event->bannier)
                        <div class="mb-6">
                            <p class="text-sm font-semibold text-secondaire-0/70 mb-3">Bannière actuelle :</p>
                            <div class="relative group">
                                <img src="{{ asset('storage/' . $event->bannier) }}" 
                                     alt="Bannière actuelle" 
                                     class="w-full h-64 object-cover rounded-2xl shadow-lg">
                                <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition-opacity duration-300 rounded-2xl flex items-center justify-center">
                                    <p class="text-white font-semibold">
                                        <i class="fa-solid fa-arrows-rotate mr-2"></i>
                                        Cliquez ci-dessous pour changer
                                    </p>
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Upload nouvelle bannière -->
                    <div class="relative">
                        <label for="bannier" 
                            class="flex flex-col items-center justify-center w-full h-48 border-2 border-dashed border-primaire-200 rounded-2xl cursor-pointer bg-primaire-50/30 hover:bg-primaire-50 transition-all duration-300 group">
                            <div class="flex flex-col items-center justify-center pt-5 pb-6">
                                <i class="fa-solid fa-cloud-arrow-up text-6xl text-primaire-0/40 mb-4 group-hover:scale-110 transition-transform duration-300"></i>
                                <p class="mb-2 text-sm text-primaire-0 font-semibold">
                                    <span>Cliquez pour télécharger une nouvelle image</span> ou glissez-déposez
                                </p>
                                <p class="text-xs text-secondaire-0/60">PNG, JPG, GIF ou SVG (MAX. 800x400px)</p>
                            </div>
                            <input id="bannier" type="file" name="bannier" class="hidden" accept="image/*" onchange="previewNewImage(event)">
                        </label>
                        
                        <!-- Preview de la nouvelle image -->
                        <div id="newImagePreview" class="hidden mt-4">
                            <p class="text-sm font-semibold text-green-600 mb-2">
                                <i class="fa-solid fa-check-circle mr-1"></i>
                                Nouvelle image sélectionnée :
                            </p>
                            <div class="relative">
                                <img id="previewNew" class="w-full h-64 object-cover rounded-2xl shadow-lg" alt="Aperçu nouvelle image">
                                <button type="button" onclick="removeNewImage()" 
                                    class="absolute top-2 right-2 bg-red-500 text-white w-10 h-10 rounded-full flex items-center justify-center hover:bg-red-600 transition-colors shadow-lg">
                                    <i class="fa-solid fa-xmark"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Divider -->
                <div class="border-t border-gray-200 my-10"></div>

                <!-- Section 2: Informations principales -->
                <div class="mb-10">
                    <div class="flex items-center gap-3 mb-6">
                        <div>
                            <h2 class="text-2xl font-bold text-primaire-0">Informations principales</h2>
                            <p class="text-sm text-secondaire-0/60">Modifiez les détails de votre événement</p>
                        </div>
                    </div>

                    <!-- Titre -->
                    <div class="mb-6">
                        <label for="title" class="block text-sm font-semibold text-secondaire-0 mb-2">
                            Titre de l'événement
                        </label>
                        <input type="text" id="title" name="title" required
                            value="{{ old('title', $event->title) }}"
                            class="w-full px-4 py-3.5 bg-gray-50 border-2 border-gray-200 text-secondaire-0 rounded-xl focus:ring-4 focus:ring-primaire-200 focus:border-primaire-0 transition-all duration-300 placeholder:text-secondaire-0/40"
                            placeholder="Ex: Concert de Jazz en plein air">
                    </div>

                    <!-- Description -->
                    <div class="mb-6">
                        <label for="resume" class="block text-sm font-semibold text-secondaire-0 mb-2">
                            Description détaillée
                        </label>
                        <textarea id="resume" name="resume" rows="5" required
                            class="w-full px-4 py-3.5 bg-gray-50 border-2 border-gray-200 text-secondaire-0 rounded-xl focus:ring-4 focus:ring-primaire-200 focus:border-primaire-0 transition-all duration-300 placeholder:text-secondaire-0/40 resize-none"
                            placeholder="Décrivez votre événement en détail : programme, artistes, activités...">{{ old('resume', $event->resume) }}</textarea>
                        <p class="mt-2 text-xs text-secondaire-0/60">
                            <i class="fa-solid fa-lightbulb mr-1"></i>
                            Conseil : Une bonne description attire plus de participants !
                        </p>
                    </div>
                </div>

                <!-- Divider -->
                <div class="border-t border-gray-200 my-10"></div>

                <!-- Section 3: Lieu et Date -->
                <div class="mb-10">
                    <div class="flex items-center gap-3 mb-6">
                        <div>
                            <h2 class="text-2xl font-bold text-primaire-0">Où et quand ?</h2>
                            <p class="text-sm text-secondaire-0/60">Modifiez le lieu et la date</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Lieu -->
                        <div>
                            <label for="location" class="block text-sm font-semibold text-secondaire-0 mb-2">
                                Lieu de l'événement
                            </label>
                            <div class="relative">
                                <input type="text" id="location" name="location" required
                                    value="{{ old('location', $event->location) }}"
                                    class="w-full pl-12 pr-4 py-3.5 bg-gray-50 border-2 border-gray-200 text-secondaire-0 rounded-xl focus:ring-4 focus:ring-orange-200 focus:border-orange-500 transition-all duration-300 placeholder:text-secondaire-0/40"
                                    placeholder="Ex: Stade de l'Amitié, Lomé">
                                <i class="fa-solid fa-map-pin absolute left-4 top-1/2 -translate-y-1/2 text-orange-500"></i>
                            </div>
                        </div>

                        <!-- Date -->
                        <div>
                            <label for="event_date" class="block text-sm font-semibold text-secondaire-0 mb-2">
                                Date de l'événement
                            </label>
                            <div class="relative">
                                <input type="date" id="event_date" name="event_date" required
                                    value="{{ old('event_date', $event->event_date) }}"
                                    min="{{ date('Y-m-d') }}"
                                    class="w-full pl-12 pr-4 py-3.5 bg-gray-50 border-2 border-gray-200 text-secondaire-0 rounded-xl focus:ring-4 focus:ring-red-200 focus:border-red-500 transition-all duration-300">
                                <i class="fa-solid fa-calendar absolute left-4 top-1/2 -translate-y-1/2 text-red-500"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section statut (admin uniquement) -->
                @if ($user->email === 'kavimic@gmail.com')
                    <!-- Divider -->
                    <div class="border-t border-gray-200 my-10"></div>

                    <div class="mb-10">
                        <div class="flex items-center gap-3 mb-6">
                            <div>
                                <h2 class="text-2xl font-bold text-primaire-0">Administration</h2>
                                <p class="text-sm text-secondaire-0/60">Gestion du statut de l'événement</p>
                            </div>
                        </div>

                        <div class="bg-purple-50 border-2 border-purple-200 rounded-xl p-6">
                            <label for="status" class="block text-sm font-semibold text-secondaire-0 mb-3">
                                Statut de l'événement
                            </label>
                            <select id="status" name="status"
                                class="w-full px-4 py-3.5 bg-white border-2 border-purple-200 text-secondaire-0 rounded-xl focus:ring-4 focus:ring-purple-200 focus:border-purple-500 transition-all duration-300">
                                <option value="pending" {{ $event->status === 'pending' ? 'selected' : '' }}>
                                    ⏳ En attente de validation
                                </option>
                                <option value="published" {{ $event->status === 'published' ? 'selected' : '' }}>
                                    ✅ Publié
                                </option>
                                <option value="finished" {{ $event->status === 'finished' ? 'selected' : '' }}>
                                    🏁 Terminé
                                </option>
                            </select>
                        </div>
                    </div>
                @endif

                <!-- Divider -->
                <div class="border-t border-gray-200 my-10"></div>

                <!-- Boutons d'action -->
                <div class="flex flex-col sm:flex-row gap-4 justify-between">
                    <a href="{{ route('events.index') }}" 
                        class="inline-flex items-center justify-center gap-2 px-6 py-3.5 border-2 border-gray-300 text-gray-700 font-semibold rounded-xl hover:bg-gray-50 transition-all duration-300">
                        <i class="fa-solid fa-xmark"></i>
                        Annuler
                    </a>
                    <button type="submit"
                        class="inline-flex items-center justify-center gap-2 px-8 py-3.5 bg-linear-to-r from-orange-500 to-red-500 text-white font-semibold rounded-xl hover:shadow-xl hover:scale-105 transition-all duration-300">
                        <i class="fa-solid fa-check"></i>
                        Enregistrer les modifications
                    </button>
                </div>
            </form>
        </div>

        <!-- Alertes -->
        <div class="mt-8 bg-yellow-50 border-l-4 border-yellow-500 rounded-xl p-6">
            <div class="flex items-start gap-4">
                <i class="fa-solid fa-exclamation-triangle text-3xl text-yellow-500 mt-1"></i>
                <div>
                    <h3 class="text-lg font-bold text-yellow-900 mb-2">Attention</h3>
                    <ul class="space-y-2 text-sm text-yellow-800">
                        <li class="flex items-start gap-2">
                            <i class="fa-solid fa-circle text-xs mt-1.5"></i>
                            <span>Les modifications apportées seront visibles immédiatement pour les utilisateurs</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <i class="fa-solid fa-circle text-xs mt-1.5"></i>
                            <span>Si vous changez la date, pensez à prévenir vos participants</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <i class="fa-solid fa-circle text-xs mt-1.5"></i>
                            <span>La modification de la bannière peut prendre quelques secondes</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Script pour la preview de l'image -->
<script>
function previewNewImage(event) {
    const input = event.target;
    const preview = document.getElementById('previewNew');
    const newImagePreview = document.getElementById('newImagePreview');
    const uploadBox = input.closest('label');

    if (input.files && input.files[0]) {
        const reader = new FileReader();
        
        reader.onload = function(e) {
            preview.src = e.target.result;
            newImagePreview.classList.remove('hidden');
            uploadBox.classList.add('border-green-500', 'bg-green-50');
        }
        
        reader.readAsDataURL(input.files[0]);
    }
}

function removeNewImage() {
    const input = document.getElementById('bannier');
    const newImagePreview = document.getElementById('newImagePreview');
    const uploadBox = input.closest('label');
    
    input.value = '';
    newImagePreview.classList.add('hidden');
    uploadBox.classList.remove('border-green-500', 'bg-green-50');
}
</script>
@endsection