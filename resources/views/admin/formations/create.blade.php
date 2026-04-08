@extends('layouts.admin')

@section('title', 'Ajouter une Formation')
@section('page_title', 'Ajouter une Formation')

@section('content')
<div class="bg-white rounded-xl shadow-sm border overflow-hidden">
    <div class="p-6 border-b flex justify-between items-center">
        <h3 class="font-bold text-gray-800">Nouvelle Filière</h3>
        <a href="{{ route('admin.formations') }}" class="text-sm text-gray-500 hover:underline">
            <i class="fa-solid fa-arrow-left mr-1"></i> Retour à la liste
        </a>
    </div>
    
    <div class="p-8">
        <form action="{{ route('admin.formations.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nom de la formation</label>
                    <input type="text" name="name" value="{{ old('name') }}" required 
                           class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 outline-none @error('name') border-red-500 @enderror">
                    @error('name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">URL (Slug)</label>
                    <input type="text" name="slug" value="{{ old('slug') }}" required 
                           placeholder="ex: genie-civil"
                           class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 outline-none @error('slug') border-red-500 @enderror">
                    @error('slug') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Diplôme délivré</label>
                    <input type="text" name="degree" value="{{ old('degree') }}" required 
                           placeholder="ex: Licence Professionnelle"
                           class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Durée</label>
                    <input type="text" name="duration" value="{{ old('duration') }}" required 
                           placeholder="ex: 3 ans"
                           class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Image de couverture</label>
                <input type="file" name="image" accept="image/*"
                       class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 outline-none @error('image') border-red-500 @enderror">
                <p class="text-gray-400 text-xs mt-1">Format recommandé : 800x600px. JPG, PNG ou WebP.</p>
                @error('image') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                <textarea name="description" rows="6" required 
                          class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">{{ old('description') }}</textarea>
            </div>

            <div class="pt-6 border-t flex justify-end">
                <button type="submit" class="px-8 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 shadow-lg transition font-bold">
                    <i class="fa-solid fa-plus mr-2"></i> Créer la formation
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
