@extends('layouts.app')

@section('title', $page->title ?? 'Galerie' . ' - ESPC TOGO')

@section('content')
<!-- Hero Section -->
<section class="relative bg-blue-900 py-24 overflow-hidden">
    <div class="absolute inset-0 z-0 opacity-20">
        <img src="https://images.unsplash.com/photo-1492633423870-43d1bcd27565?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80" alt="Background" class="w-full h-full object-cover">
    </div>
    <div class="absolute inset-0 bg-gradient-to-r from-blue-900 via-blue-900/80 to-transparent z-10"></div>
    
    <div class="container mx-auto px-4 relative z-20">
        <div class="max-w-3xl">
            <nav class="flex mb-8 text-blue-200 text-sm font-medium uppercase tracking-wider" aria-label="Breadcrumb">
                <ol class="inline-flex items-center space-x-1 md:space-x-3">
                    <li><a href="{{ route('home') }}" class="hover:text-white transition">Accueil</a></li>
                    <li><span class="mx-2">/</span></li>
                    <li class="text-white">{{ $page->title ?? 'Galerie' }}</li>
                </ol>
            </nav>
            <h1 class="text-5xl md:text-6xl font-black text-white mb-6 leading-tight">
                {{ $page->title ?? 'Galerie Multimédia' }}
            </h1>
            <p class="text-xl text-blue-100 mb-10 leading-relaxed max-w-2xl">
                {{ $page->meta_description ?? 'Revivez les moments forts de la vie à ESPC.' }}
            </p>
        </div>
    </div>
</section>

<!-- Gallery Filter Section -->
<section class="py-12 bg-white sticky top-20 z-40 shadow-sm border-b" x-data="{ activeTab: 'all' }">
    <div class="container mx-auto px-4">
        <!-- Section Header -->
        <div class="text-center mb-8">
            <h2 class="text-2xl font-bold text-gray-900 mb-4">
                Explorer par Catégorie
            </h2>
        </div>
        
        <div class="flex flex-wrap justify-center gap-4">
            <button @click="activeTab = 'all'" :class="activeTab === 'all' ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200'" class="px-6 py-2 rounded-full font-bold transition">Tout</button>
            @foreach($categories as $category)
                <button @click="activeTab = '{{ $category }}'" :class="activeTab === '{{ $category }}' ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200'" class="px-6 py-2 rounded-full font-bold transition">{{ $category }}</button>
            @endforeach
        </div>
    </div>
</section>

<!-- Gallery Grid Section -->
<section class="py-24 bg-gray-50">
    <div class="container mx-auto px-4">
        <!-- Section Header -->
        <div class="text-center mb-16">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">
                Notre Collection
            </h2>
            <p class="text-lg text-gray-600 max-w-2xl mx-auto">
                Découvrez les moments marquants de la vie à l'ESPC
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @forelse($galleryItems as $item)
            <div x-show="activeTab === 'all' || activeTab === '{{ $item->category }}'" 
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 scale-90"
                         x-transition:enter-end="opacity-100 scale-100"
                         class="relative group h-64 overflow-hidden rounded-xl shadow-sm hover:shadow-xl transition duration-500">
                        
                        @if($item->type == 'photo')
                            <img src="{{ $item->media_url }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                        @else
                            <div class="w-full h-full bg-gray-900 flex items-center justify-center">
                                <i class="fa-solid fa-circle-play text-5xl text-white group-hover:scale-110 transition duration-500"></i>
                            </div>
                        @endif

                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition duration-300 flex items-end p-6">
                            <div class="text-white">
                                <h4 class="font-bold">{{ $item->title }}</h4>
                                <p class="text-xs text-gray-300">{{ $item->category }}</p>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="col-span-full text-center text-gray-400 py-12">
                        <i class="fa-solid fa-images text-4xl mb-4"></i>
                        <p>La galerie est vide pour le moment.</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </section>
    </section>
@endsection
