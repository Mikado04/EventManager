@extends('layouts.app')

@section('title', 'Créer un Événement')

@section('content')
<div class="min-h-screen bg-linear-to-br from-blue-50 via-purple-50 to-pink-50 py-16 px-4">
    <div class="max-w-4xl mx-auto">
        <!-- Header -->
        <div class="text-center mb-12 ">
            <div class="inline-flex items-center gap-2 bg-linear-to-r from-primaire-0 to-cta-0 text-white px-6 py-2 rounded-full text-sm font-semibold mb-4 shadow-lg animate-bounce">
                <i class="fa-solid fa-sparkles"></i>
                <span>Nouveau</span>
            </div>
            <h1 class="text-5xl font-extrabold text-transparent bg-clip-text bg-linear-to-r from-primaire-0 to-cta-0 mb-3">
                Créer un Événement
            </h1>
            <p class="text-xl text-secondaire-0/70">
                Remplissez les informations pour créer votre événement en quelques clics
            </p>
        </div>

        <!-- Formulaire -->
        <div class="bg-white rounded-3xl shadow-2xl overflow-hidden border border-gray-200">
            <!-- Progress Bar -->
            <div class="bg-linear-to-r from-primaire-0 to-cta-0 h-2"></div>
            
            <form action="{{ route('events.store') }}" method="post" enctype="multipart/form-data" class="p-8 md:p-12">
                @csrf

                <!-- Section 1: Bannière -->
                <div class="mb-10">
                    <div class="flex items-center gap-3 mb-6">
                        
                        <div>
                            <h2 class="text-2xl font-bold text-primaire-0">Bannière de l'événement</h2>
                            <p class="text-sm text-secondaire-0/60">Une image qui représente votre événement</p>
                        </div>
                    </div>

                    <div class="relative">
                        <label for="bannier" 
                            class="flex flex-col items-center justify-center w-full h-64 border-2 border-dashed border-primaire-200 rounded-2xl cursor-pointer bg-primaire-50/30 hover:bg-primaire-50 transition-all duration-300 group">
                            <div class="flex flex-col items-center justify-center pt-5 pb-6">
                                <i class="fa-solid fa-cloud-arrow-up text-6xl text-primaire-0/40 mb-4 group-hover:scale-110 transition-transform duration-300"></i>
                                <p class="mb-2 text-sm text-primaire-0 font-semibold">
                                    <span>Cliquez pour télécharger</span> ou glissez-déposez
                                </p>
                                <p class="text-xs text-secondaire-0/60">PNG, JPG, GIF ou SVG (MAX. 800x400px)</p>
                            </div>
                            <input id="bannier" type="file" name="bannier" class="hidden" accept="image/*" onchange="previewImage(event)">
                        </label>
                        
                        <!-- Preview de l'image -->
                        <div id="imagePreview" class="hidden mt-4">
                            <img id="preview" class="w-full h-64 object-cover rounded-2xl shadow-lg" alt="Aperçu">
                            <button type="button" onclick="removeImage()" 
                                class="absolute top-2 right-2 bg-red-500 text-white w-10 h-10 rounded-full flex items-center justify-center hover:bg-red-600 transition-colors shadow-lg">
                                <i class="fa-solid fa-xmark"></i>
                            </button>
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
                            <p class="text-sm text-secondaire-0/60">Décrivez votre événement</p>
                        </div>
                    </div>

                    <!-- Titre -->
                    <div class="mb-6">
                        <label for="title" class="block text-sm font-semibold text-secondaire-0 mb-2">
                            Titre de l'événement
                        </label>
                        <input type="text" id="title" name="title" required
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
                            placeholder="Décrivez votre événement en détail : programme, artistes, activités..."></textarea>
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
                            <p class="text-sm text-secondaire-0/60">Lieu et date de l'événement</p>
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
                                    min="{{ date('Y-m-d') }}"
                                    class="w-full pl-12 pr-4 py-3.5 bg-gray-50 border-2 border-gray-200 text-secondaire-0 rounded-xl focus:ring-4 focus:ring-red-200 focus:border-red-500 transition-all duration-300">
                                <i class="fa-solid fa-calendar absolute left-4 top-1/2 -translate-y-1/2 text-red-500"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Status (caché) -->
                <input type="hidden" name="status" value="pending">

                <!-- Divider -->
                <div class="border-t border-gray-200 my-10"></div>

                <!-- Boutons d'action -->
                <div class="flex flex-col sm:flex-row gap-4 justify-end">
                    <a href="{{ route('events.index') }}" 
                        class="inline-flex items-center justify-center gap-2 px-6 py-3.5 border-2 border-gray-300 text-gray-700 font-semibold rounded-xl hover:bg-gray-50 transition-all duration-300">
                        <i class="fa-solid fa-xmark"></i>
                        Annuler
                    </a>
                    <button type="submit"
                        class="inline-flex items-center justify-center gap-2 px-8 py-3.5 bg-linear-to-r from-primaire-0 to-cta-0 text-white font-semibold rounded-xl hover:shadow-xl hover:scale-105 transition-all duration-300">
                        Créer l'événement
                        <i class="fa-solid fa-arrow-right"></i>
                    </button>
                </div>
            </form>
        </div>

        <!-- Conseils -->
        <div class="mt-8 bg-blue-50 border-l-4 border-blue-500 rounded-xl p-6">
            <div class="flex items-start gap-4">
                <i class="fa-solid fa-lightbulb text-3xl text-blue-500 mt-1"></i>
                <div>
                    <h3 class="text-lg font-bold text-blue-900 mb-2">Conseils pour un événement réussi</h3>
                    <ul class="space-y-2 text-sm text-blue-800">
                        <li class="flex items-start gap-2">
                            <i class="fa-solid fa-check text-green-600 mt-1"></i>
                            <span>Utilisez une image de haute qualité pour attirer l'attention</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <i class="fa-solid fa-check text-green-600 mt-1"></i>
                            <span>Rédigez une description claire et engageante</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <i class="fa-solid fa-check text-green-600 mt-1"></i>
                            <span>Indiquez précisément le lieu pour faciliter l'accès</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <i class="fa-solid fa-check text-green-600 mt-1"></i>
                            <span>Après création, vous pourrez ajouter vos tickets</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Script pour la preview de l'image -->
<script>
function previewImage(event) {
    const input = event.target;
    const preview = document.getElementById('preview');
    const imagePreview = document.getElementById('imagePreview');
    const uploadBox = input.closest('label');

    if (input.files && input.files[0]) {
        const reader = new FileReader();
        
        reader.onload = function(e) {
            preview.src = e.target.result;
            imagePreview.classList.remove('hidden');
            uploadBox.classList.add('hidden');
        }
        
        reader.readAsDataURL(input.files[0]);
    }
}

function removeImage() {
    const input = document.getElementById('bannier');
    const imagePreview = document.getElementById('imagePreview');
    const uploadBox = input.closest('label');
    
    input.value = '';
    imagePreview.classList.add('hidden');
    uploadBox.classList.remove('hidden');
}
</script>
@endsection