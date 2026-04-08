@extends('layouts.admin')

@section('title', 'Modifier Article: ' . $post->title)
@section('page_title', 'Modifier Article')

@section('content')
<div class="bg-white rounded-xl shadow-sm border overflow-hidden">
    <div class="p-6 border-b flex justify-between items-center">
        <h3 class="font-bold text-gray-800">Éditer l'actualité</h3>
        <a href="{{ route('admin.posts') }}" class="text-sm text-gray-500 hover:underline">
            <i class="fa-solid fa-arrow-left mr-1"></i> Retour à la liste
        </a>
    </div>
    
    <div class="p-8">
        <form action="{{ route('admin.posts.update', $post->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Titre de l'article</label>
                    <input type="text" name="title" value="{{ old('title', $post->title) }}" required 
                           class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 outline-none @error('title') border-red-500 @enderror">
                    @error('title') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-400 mb-1">URL (Slug) - <span class="italic text-xs">Lecture seule</span></label>
                    <input type="text" value="{{ $post->slug }}" disabled 
                           class="w-full px-4 py-2 border rounded-lg bg-gray-50 text-gray-400 outline-none cursor-not-allowed">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Catégorie</label>
                    <select name="category_id" required 
                            class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ $post->category_id == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex items-end gap-4">
                    <div class="flex-grow">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Changer l'image</label>
                        <input type="file" name="image" accept="image/*"
                               class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
                    </div>
                    @if($post->image)
                    <div class="relative w-24 h-12 rounded overflow-hidden border">
                        <img src="{{ $post->image }}" class="w-full h-full object-cover">
                    </div>
                    @endif
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Contenu de l'article</label>
                <textarea name="content" rows="12" required 
                          class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 outline-none font-mono text-sm">{{ old('content', $post->content) }}</textarea>
            </div>

            <div class="flex items-center space-x-4">
                <label class="flex items-center cursor-pointer">
                    <input type="hidden" name="status" value="0">
                    <input type="checkbox" name="status" value="1" {{ old('status', $post->status) ? 'checked' : '' }} 
                           class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                    <span class="ml-2 text-sm text-gray-700 font-medium">Publié</span>
                </label>
            </div>

            <div class="pt-6 border-t flex justify-end">
                <button type="submit" class="px-8 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 shadow-lg transition font-bold">
                    <i class="fa-solid fa-save mr-2"></i> Enregistrer les modifications
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
