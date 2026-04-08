@extends('layouts.app')

@section('title', $page->title ?? 'Actualités' . ' - ESPC TOGO')

@section('content')
    <!-- Header -->
    <div class="bg-blue-800 py-16 text-white text-center">
        <h1 class="text-4xl font-bold mb-4">{{ $page->title ?? 'Actualités & Blog' }}</h1>
        <p class="text-xl text-blue-100">{{ $page->meta_description ?? 'Restez informé des dernières actualités de notre école.' }}</p>
    </div>

    <!-- Blog Posts -->
    <section class="py-20 bg-white">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
                <!-- Posts List -->
                <div class="lg:col-span-2 space-y-12">
                    @forelse($posts as $post)
                    <!-- Post Item -->
                    <article class="flex flex-col md:flex-row bg-white rounded-2xl overflow-hidden shadow-sm border hover:shadow-md transition group">
                        <div class="md:w-1/2 relative h-64 md:h-auto overflow-hidden">
                            <img src="{{ $post->image ?? 'https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80' }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                        </div>
                        <div class="md:w-1/2 p-8">
                            <div class="flex items-center text-sm text-gray-500 mb-4">
                                <span class="bg-blue-100 text-blue-600 px-3 py-1 rounded-full font-bold mr-4">{{ $post->category->name ?? 'Général' }}</span>
                                <span>{{ $post->created_at->format('d M Y') }}</span>
                            </div>
                            <h2 class="text-2xl font-bold text-gray-900 mb-4 group-hover:text-blue-600 transition">{{ $post->title }}</h2>
                            <p class="text-gray-600 mb-6 line-clamp-3">{{ $post->excerpt ?? Str::limit(strip_tags($post->content), 150) }}</p>
                            <a href="{{ route('blog.show', $post->id) }}" class="inline-block text-blue-600 font-bold hover:underline">Lire la suite →</a>
                        </div>
                    </article>
                    @empty
                    <div class="text-center text-gray-400 py-12">
                        <i class="fa-solid fa-newspaper text-4xl mb-4"></i>
                        <p>Aucune actualité publiée pour le moment.</p>
                    </div>
                    @endforelse

                    <!-- Pagination -->
                    <div class="mt-12">
                        {{ $posts->links() }}
                    </div>
                </div>

                <!-- Sidebar -->
                <aside class="space-y-12">
                    <!-- Search -->
                    <div class="bg-gray-50 p-8 rounded-2xl border">
                        <h4 class="text-lg font-bold mb-6">Rechercher</h4>
                        <div class="relative">
                            <input type="text" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 outline-none" placeholder="Mot-clé...">
                            <button class="absolute right-3 top-2.5 text-gray-400 hover:text-blue-600 transition"><i class="fa-solid fa-magnifying-glass"></i></button>
                        </div>
                    </div>

                    <!-- Categories -->
                    <div class="bg-gray-50 p-8 rounded-2xl border">
                        <h4 class="text-lg font-bold mb-6">Catégories</h4>
                        <ul class="space-y-4">
                            <li><a href="#" class="flex justify-between items-center text-gray-600 hover:text-blue-600 transition"><span>Événements</span> <span class="bg-white px-2 py-0.5 rounded border text-xs"></span></a></li>
                            <li><a href="#" class="flex justify-between items-center text-gray-600 hover:text-blue-600 transition"><span>Académique</span> <span class="bg-white px-2 py-0.5 rounded border text-xs"></span></a></li>
                            <li><a href="#" class="flex justify-between items-center text-gray-600 hover:text-blue-600 transition"><span>Vie Étudiante</span> <span class="bg-white px-2 py-0.5 rounded border text-xs"></span></a></li>
                            <li><a href="#" class="flex justify-between items-center text-gray-600 hover:text-blue-600 transition"><span>Partenariats</span> <span class="bg-white px-2 py-0.5 rounded border text-xs"></span></a></li>
                        </ul>
                    </div>

                    <!-- Tags -->
                    <div class="bg-gray-50 p-8 rounded-2xl border">
                        <h4 class="text-lg font-bold mb-6">Tags Populaires</h4>
                        <div class="flex flex-wrap gap-2">
                            <a href="#" class="px-3 py-1 bg-white border rounded-full text-xs text-gray-600 hover:bg-blue-600 hover:text-white transition">#Diplôme</a>
                            <a href="#" class="px-3 py-1 bg-white border rounded-full text-xs text-gray-600 hover:bg-blue-600 hover:text-white transition">#Innovation</a>
                            <a href="#" class="px-3 py-1 bg-white border rounded-full text-xs text-gray-600 hover:bg-blue-600 hover:text-white transition">#Stage</a>
                            <a href="#" class="px-3 py-1 bg-white border rounded-full text-xs text-gray-600 hover:bg-blue-600 hover:text-white transition">#Coding</a>
                            <a href="#" class="px-3 py-1 bg-white border rounded-full text-xs text-gray-600 hover:bg-blue-600 hover:text-white transition">#Management</a>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </section>
@endsection
