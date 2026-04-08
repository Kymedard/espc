@extends('layouts.admin')

@section('title', 'Modifier Page: ' . $page->title)
@section('page_title', 'Modifier Page: ' . $page->title)

@section('content')
<div class="bg-white rounded-xl shadow-sm border overflow-hidden">
    <div class="p-6 border-b flex justify-between items-center">
        <h3 class="font-bold text-gray-800">Éditer le contenu</h3>
        <a href="{{ route('admin.pages') }}" class="text-sm text-gray-500 hover:underline">
            <i class="fa-solid fa-arrow-left mr-1"></i> Retour à la liste
        </a>
    </div>
    
    <div class="p-8">
        <form action="{{ route('admin.pages.update', $page->id) }}" method="POST" class="space-y-8">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Titre de la page -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Titre de la page</label>
                    <input type="text" name="title" value="{{ old('title', $page->title) }}" 
                           class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 outline-none transition @error('title') border-red-500 @enderror" 
                           placeholder="Titre affiché">
                    @error('title') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                </div>

                <!-- Slug (Non modifiable pour la sécurité des routes) -->
                <div>
                    <label class="block text-sm font-medium text-gray-400 mb-2">URL (Slug) - <span class="italic text-xs">Lecture seule</span></label>
                    <input type="text" value="{{ $page->slug }}" disabled 
                           class="w-full px-4 py-2 border rounded-lg bg-gray-50 text-gray-400 outline-none cursor-not-allowed">
                </div>
            </div>

            <!-- Meta Description -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Méta-description (SEO)</label>
                <input type="text" name="meta_description" value="{{ old('meta_description', $page->meta_description) }}" 
                       class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 outline-none transition @error('meta_description') border-red-500 @enderror" 
                       placeholder="Brève description pour Google">
                @error('meta_description') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
            </div>

            <!-- Contenu Principal -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Contenu Principal (HTML ou Texte)</label>
                <textarea name="content" rows="12" 
                          class="w-full px-4 py-2 border rounded-lg font-mono text-sm focus:ring-2 focus:ring-blue-500 outline-none transition @error('content') border-red-500 @enderror" 
                          placeholder="Saisissez le contenu de votre page ici...">{{ old('content', $page->content) }}</textarea>
                @error('content') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                <p class="text-gray-400 text-xs mt-2 italic"><i class="fa-solid fa-circle-info mr-1"></i> Vous pouvez utiliser des balises HTML pour la mise en forme.</p>
            </div>

            <!-- Status -->
            <div class="flex items-center space-x-4">
                <label class="flex items-center cursor-pointer">
                    <input type="hidden" name="status" value="0">
                    <input type="checkbox" name="status" value="1" {{ old('status', $page->status) ? 'checked' : '' }} 
                           class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                    <span class="ml-2 text-sm text-gray-700 font-medium">Page active (visible sur le site)</span>
                </label>
            </div>

            <!-- Boutons -->
            <div class="pt-6 border-t flex justify-end space-x-4">
                <a href="{{ route('admin.pages') }}" class="px-6 py-2 text-gray-700 hover:bg-gray-100 rounded-lg transition font-medium">Annuler</a>
                <button type="submit" class="px-8 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 shadow-lg transition font-bold">
                    <i class="fa-solid fa-save mr-2"></i> Enregistrer les modifications
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
