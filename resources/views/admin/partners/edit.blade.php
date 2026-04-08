@extends('layouts.admin')

@section('title', 'Modifier un Partenaire - Admin ESPC')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Modifier un Partenaire</h1>
        <a href="{{ route('admin.partners') }}" class="text-gray-600 hover:text-gray-900 transition">
            <i class="fa-solid fa-arrow-left mr-2"></i>
            Retour à la liste
        </a>
    </div>

    @if($errors->any())
        <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-6 rounded-lg">
            <div class="text-red-800">
                <ul class="list-disc list-inside space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-8">
        <form action="{{ route('admin.partners.update', $partner->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-2">
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nom du partenaire *</label>
                    <input type="text" id="name" name="name" required 
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition" 
                           value="{{ old('name', $partner->name) }}"
                           placeholder="Nom de l'entreprise ou organisation">
                </div>
                
                <div class="space-y-2">
                    <label for="link" class="block text-sm font-medium text-gray-700 mb-1">Site web</label>
                    <input type="url" id="link" name="link" 
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition" 
                           value="{{ old('link', $partner->link) }}"
                           placeholder="https://exemple.com">
                </div>
            </div>

            <div class="space-y-2">
                <label for="logo" class="block text-sm font-medium text-gray-700 mb-1">Logo</label>
                <div class="flex items-center space-x-4">
                    <input type="file" id="logo" name="logo" accept="image/*" 
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                    <div class="flex-shrink-0">
                        @if($partner->logo)
                            <img src="{{ $partner->logo_url }}" alt="{{ $partner->name }}" class="w-20 h-20 object-cover rounded-lg border-2 border-gray-200">
                        @endif
                    </div>
                </div>
                <div class="text-sm text-gray-500 mt-2">
                    <p>Formats acceptés : JPEG, PNG, GIF, SVG</p>
                    <p>Taille maximale : 2MB</p>
                    <p>Laissez vide pour conserver l'actuel</p>
                </div>
            </div>

            <div class="flex justify-end space-x-4 pt-6 border-t">
                <a href="{{ route('admin.partners') }}" class="px-6 py-3 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition">
                    Annuler
                </a>
                <button type="submit" class="px-8 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition flex items-center">
                    <i class="fa-solid fa-save mr-2"></i>
                    Mettre à jour le partenaire
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
