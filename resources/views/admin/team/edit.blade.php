@extends('layouts.admin')

@section('title', 'Modifier un Membre - Admin ESPC')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Modifier un Membre de l'Équipe</h1>
        <a href="{{ route('admin.team') }}" class="text-blue-600 hover:text-blue-800 transition">
            <i class="fa-solid fa-arrow-left mr-2"></i>
            Retour à l'équipe
        </a>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="p-8">
            <form action="{{ route('admin.team.update', $teamMember->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    <!-- Left Column -->
                    <div class="space-y-6">
                        <!-- Name -->
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                                Nom Complet <span class="text-red-500">*</span>
                            </label>
                            <input type="text" id="name" name="name" required
                                   value="{{ old('name', $teamMember->name) }}"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition"
                                   placeholder="Entrez le nom complet">
                            @error('name')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Position -->
                        <div>
                            <label for="position" class="block text-sm font-medium text-gray-700 mb-2">
                                Position <span class="text-red-500">*</span>
                            </label>
                            <input type="text" id="position" name="position" required
                                   value="{{ old('position', $teamMember->position) }}"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition"
                                   placeholder="Ex: Directeur Général">
                            @error('position')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Email -->
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                                Email Professionnel
                            </label>
                            <input type="email" id="email" name="email"
                                   value="{{ old('email', $teamMember->email) }}"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition"
                                   placeholder="email@exemple.com">
                            @error('email')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- LinkedIn -->
                        <div>
                            <label for="linkedin" class="block text-sm font-medium text-gray-700 mb-2">
                                Profil LinkedIn
                            </label>
                            <input type="url" id="linkedin" name="linkedin"
                                   value="{{ old('linkedin', $teamMember->linkedin) }}"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition"
                                   placeholder="https://linkedin.com/in/profil">
                            @error('linkedin')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Right Column -->
                    <div class="space-y-6">
                        <!-- Photo -->
                        <div>
                            <label for="photo" class="block text-sm font-medium text-gray-700 mb-2">
                                Photo Professionnelle
                            </label>
                            <div class="flex items-center space-x-6">
                                <div class="flex-shrink-0">
                                    <img id="photoPreview" 
                                         src="{{ $teamMember->photo_url }}" 
                                         alt="{{ $teamMember->name }}" 
                                         class="w-24 h-24 rounded-full object-cover border-4 border-gray-200">
                                </div>
                                <div class="flex-1">
                                    <input type="file" id="photo" name="photo" accept="image/*"
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition"
                                           onchange="previewPhoto(event)">
                                    <p class="mt-2 text-sm text-gray-500">
                                        Formats acceptés: JPG, PNG, GIF. Taille max: 2MB
                                    </p>
                                    @error('photo')
                                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Order -->
                        <div>
                            <label for="order" class="block text-sm font-medium text-gray-700 mb-2">
                                Ordre d'affichage
                            </label>
                            <input type="number" id="order" name="order" min="0"
                                   value="{{ old('order', $teamMember->order) }}"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition"
                                   placeholder="0 (premier)">
                            @error('order')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Status -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Statut
                            </label>
                            <div class="flex items-center space-x-4">
                                <label class="flex items-center cursor-pointer">
                                    <input type="checkbox" name="is_active" value="1" 
                                           @if(old('is_active', $teamMember->is_active)) checked @endif
                                           class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                                    <span class="ml-2 text-sm text-gray-700">Actif</span>
                                </label>
                            </div>
                            <p class="mt-2 text-sm text-gray-500">
                                Les membres actifs seront affichés sur le site public
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Biography -->
                <div class="mt-8">
                    <label for="bio" class="block text-sm font-medium text-gray-700 mb-2">
                        Biographie <span class="text-red-500">*</span>
                    </label>
                    <textarea id="bio" name="bio" rows="6" required
                              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition resize-none">{{ old('bio', $teamMember->bio) }}</textarea>
                    @error('bio')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Actions -->
                <div class="mt-8 flex items-center justify-between">
                    <a href="{{ route('admin.team') }}" 
                       class="px-6 py-3 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition">
                        Annuler
                    </a>
                    <div class="flex items-center space-x-4">
                        <button type="submit" 
                                class="bg-blue-600 text-white px-8 py-3 rounded-lg hover:bg-blue-700 transition flex items-center">
                            <i class="fa-solid fa-save mr-2"></i>
                            Enregistrer
                        </button>
                        <button type="submit" name="save_and_continue" 
                                class="bg-green-600 text-white px-8 py-3 rounded-lg hover:bg-green-700 transition flex items-center">
                            <i class="fa-solid fa-plus mr-2"></i>
                            Enregistrer et continuer
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function previewPhoto(event) {
    const file = event.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('photoPreview').src = e.target.result;
        };
        reader.readAsDataURL(file);
    }
}
</script>
@endsection
