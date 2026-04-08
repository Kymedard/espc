@extends('layouts.admin')

@section('title', 'Ajouter un média')
@section('page_title', 'Ajouter un média')

@section('content')
<div class="bg-white rounded-xl shadow-sm border overflow-hidden">
    <div class="p-6 border-b flex justify-between items-center">
        <h3 class="font-bold text-gray-800">Nouveau média</h3>
        <a href="{{ route('admin.gallery') }}" class="text-sm text-gray-500 hover:underline">
            <i class="fa-solid fa-arrow-left mr-1"></i> Retour à la galerie
        </a>
    </div>
    
    <div class="p-8">
        <form action="{{ route('admin.gallery.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6" x-data="{ type: 'photo' }">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Titre du média</label>
                    <input type="text" name="title" value="{{ old('title') }}" required 
                           class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Catégorie</label>
                    <select name="category" required 
                            class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
                        <option value="Campus">Campus</option>
                        <option value="Événements">Événements</option>
                        <option value="Académique">Académique</option>
                        <option value="Sport">Sport</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Type de média</label>
                    <select name="type" x-model="type" required 
                            class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
                        <option value="photo">Photo (Télécharger)</option>
                        <option value="video">Vidéo (Lien YouTube/Vimeo)</option>
                    </select>
                </div>
                <div x-show="type === 'photo'">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Télécharger l'image</label>
                    <input type="file" name="image" accept="image/*"
                           class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
                    @error('image') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>
                <div x-show="type === 'video'">
                    <label class="block text-sm font-medium text-gray-700 mb-1">URL de la vidéo</label>
                    <input type="text" name="media_url" value="{{ old('media_url') }}" 
                           placeholder="Lien YouTube ou Vimeo"
                           class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
                </div>
            </div>

            <div class="pt-6 border-t flex justify-end">
                <button type="submit" class="px-8 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 shadow-lg transition font-bold">
                    <i class="fa-solid fa-plus mr-2"></i> Ajouter à la galerie
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
