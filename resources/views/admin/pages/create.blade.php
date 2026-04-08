@extends('layouts.admin')

@section('title', 'Créer une Page')
@section('page_title', 'Créer une Page')

@section('content')
<div class="bg-white rounded-xl shadow-sm border overflow-hidden">
    <div class="p-6 border-b flex justify-between items-center">
        <h3 class="font-bold text-gray-800">Nouvelle page statique</h3>
        <a href="{{ route('admin.pages') }}" class="text-sm text-gray-500 hover:underline">
            <i class="fa-solid fa-arrow-left mr-1"></i> Retour à la liste
        </a>
    </div>
    
    <div class="p-8">
        <form action="{{ route('admin.pages.store') }}" method="POST" class="space-y-6">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Titre de la page</label>
                    <input type="text" name="title" value="{{ old('title') }}" required 
                           class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 outline-none @error('title') border-red-500 @enderror">
                    @error('title') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">URL (Slug)</label>
                    <input type="text" name="slug" value="{{ old('slug') }}" required 
                           placeholder="ex: nouvelle-page"
                           class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 outline-none @error('slug') border-red-500 @enderror">
                    @error('slug') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Méta-description (SEO)</label>
                <input type="text" name="meta_description" value="{{ old('meta_description') }}" 
                       class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 outline-none" 
                       placeholder="Brève description pour Google">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Contenu de la page</label>
                <textarea name="content" rows="12" required 
                          class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 outline-none font-mono text-sm">{{ old('content') }}</textarea>
            </div>

            <div class="flex items-center space-x-4">
                <label class="flex items-center cursor-pointer">
                    <input type="hidden" name="status" value="0">
                    <input type="checkbox" name="status" value="1" {{ old('status', 1) ? 'checked' : '' }} 
                           class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                    <span class="ml-2 text-sm text-gray-700 font-medium">Page active</span>
                </label>
            </div>

            <div class="pt-6 border-t flex justify-end">
                <button type="submit" class="px-8 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 shadow-lg transition font-bold">
                    <i class="fa-solid fa-plus mr-2"></i> Créer la page
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
