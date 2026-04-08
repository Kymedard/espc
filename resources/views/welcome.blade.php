@extends('layouts.app')

@section('title', $page->title ?? 'Accueil' . ' - ESPC TOGO')

@section('content')
    <!-- Hero Slider Section -->
    <div x-data="{ 
        activeSlide: 1, 
        slides: [
            { id: 1, title: 'Construisez votre avenir avec l\'ESPC TOGO', subtitle: 'L\'excellence académique au service de votre réussite professionnelle.', image: 'https://images.unsplash.com/photo-1523050335397-584a7a52959a?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80' },
            { id: 2, title: 'Infrastructures Modernes', subtitle: 'Apprenez dans un environnement à la pointe de la technologie.', image: 'https://images.unsplash.com/photo-1562774053-701939374585?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80' },
            { id: 3, title: 'Partenariats Internationaux', subtitle: 'Ouvrez-vous les portes du monde avec nos programmes certifiés.', image: 'https://images.unsplash.com/photo-1523240795612-9a054b0db644?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80' }
        ],
        next() { this.activeSlide = this.activeSlide === this.slides.length ? 1 : this.activeSlide + 1 },
        prev() { this.activeSlide = this.activeSlide === 1 ? this.slides.length : this.activeSlide - 1 },
        init() { setInterval(() => this.next(), 6000) }
    }" class="relative bg-blue-900 h-[650px] overflow-hidden">
        
        <!-- Slides -->
        <template x-for="slide in slides" :key="slide.id">
            <div x-show="activeSlide === slide.id" 
                 x-transition:enter="transition ease-out duration-1000"
                 x-transition:enter-start="opacity-0 transform scale-105"
                 x-transition:enter-end="opacity-100 transform scale-100"
                 class="absolute inset-0">
                <img :src="slide.image" class="w-full h-full object-cover opacity-40" :alt="'slider-' + slide.id" loading="lazy">
                <div class="absolute inset-0 flex items-center">
                    <div class="container mx-auto px-4 text-white">
                        <div class="max-w-3xl">
                            <h1 class="text-5xl md:text-6xl font-extrabold mb-6 leading-tight" x-text="slide.title"></h1>
                            <p class="text-xl md:text-2xl mb-10 text-gray-200" x-text="slide.subtitle"></p>
                            <div class="flex flex-wrap gap-4">
                                <a href="{{ route('formations') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-4 rounded-xl font-bold transition duration-300 shadow-lg flex items-center">
                                    Découvrir nos filières <i class="fa-solid fa-arrow-right ml-2"></i>
                                </a>
                                <a href="{{ route('admissions') }}" class="bg-white hover:bg-gray-100 text-blue-900 px-8 py-4 rounded-xl font-bold transition duration-300 shadow-lg">
                                    S'inscrire en ligne
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </template>

        <!-- Slider Controls -->
        <button @click="prev()" class="absolute left-4 top-1/2 -translate-y-1/2 w-12 h-12 rounded-full bg-white/10 hover:bg-white/20 text-white backdrop-blur-md transition flex items-center justify-center z-20">
            <i class="fa-solid fa-chevron-left"></i>
        </button>
        <button @click="next()" class="absolute right-4 top-1/2 -translate-y-1/2 w-12 h-12 rounded-full bg-white/10 hover:bg-white/20 text-white backdrop-blur-md transition flex items-center justify-center z-20">
            <i class="fa-solid fa-chevron-right"></i>
        </button>

        <!-- Slider Indicators -->
        <div class="absolute bottom-8 left-1/2 -translate-x-1/2 flex space-x-3 z-20">
            <template x-for="slide in slides" :key="slide.id">
                <button @click="activeSlide = slide.id" 
                        :class="activeSlide === slide.id ? 'bg-blue-500 w-8' : 'bg-white/50 w-2'" 
                        class="h-2 rounded-full transition-all duration-300"></button>
            </template>
        </div>
    </div>

    <!-- Chiffres Clés (Modernisés) -->
    <section class="relative -mt-16 z-30 container mx-auto px-4">
        <div class="bg-white rounded-3xl shadow-2xl p-8 md:p-12">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 md:gap-12 text-center divide-x divide-gray-100">
                @php
                    $stats = [
                        ['label' => 'Années d\'expérience', 'value' => '10+'],
                        ['label' => 'Diplômés', 'value' => '2000+'],
                        ['label' => 'Partenaires', 'value' => '20+'],
                        ['label' => 'Taux d\'insertion', 'value' => '95%'],
                    ];
                    
                    if (isset($page->sections['stats'])) {
                        $stats = $page->sections['stats'];
                    }
                @endphp
                @foreach($stats as $stat)
                <div class="px-4">
                    <div class="text-4xl md:text-5xl font-black text-blue-600 mb-2">{{ $stat['value'] }}</div>
                    <div class="text-gray-500 font-semibold uppercase tracking-wider text-xs md:text-sm">{{ $stat['label'] }}</div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Pourquoi nous choisir ? -->
    <section class="py-24 bg-white">
        <div class="container mx-auto px-4">
            <div class="flex flex-col md:flex-row items-center gap-16">
                <div class="md:w-1/2 relative">
                    <div class="absolute -top-4 -left-4 w-24 h-24 bg-blue-100 rounded-3xl -z-10"></div>
                    <div class="absolute -bottom-4 -right-4 w-24 h-24 bg-green-100 rounded-3xl -z-10"></div>
                    <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" class="rounded-3xl shadow-xl" alt="ESPC TOGO" loading="lazy">
                </div>
                <div class="md:w-1/2">
                    <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-6 leading-tight">Pourquoi choisir l'ESPC TOGO pour votre formation ?</h2>
                    <p class="text-gray-600 mb-8 text-lg">Nous offrons bien plus qu'un simple diplôme. Notre approche pédagogique est centrée sur l'acquisition de compétences pratiques et l'épanouissement professionnel.</p>
                    
                    <ul class="space-y-6">
                        <li class="flex items-start">
                            <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center mr-4 flex-shrink-0 shadow-sm"><i class="fa-solid fa-chalkboard-user"></i></div>
                            <div>
                                <h4 class="font-bold text-xl mb-1 text-gray-800">Corps Enseignant Qualifié</h4>
                                <p class="text-gray-500">Des experts du secteur et des académiciens de haut niveau pour vous guider.</p>
                            </div>
                        </li>
                        <li class="flex items-start">
                            <div class="w-12 h-12 bg-green-50 text-green-600 rounded-xl flex items-center justify-center mr-4 flex-shrink-0 shadow-sm"><i class="fa-solid fa-microscope"></i></div>
                            <div>
                                <h4 class="font-bold text-xl mb-1 text-gray-800">Laboratoires de Pointe</h4>
                                <p class="text-gray-500">Des équipements modernes pour mettre en pratique vos connaissances théoriques.</p>
                            </div>
                        </li>
                        <li class="flex items-start">
                            <div class="w-12 h-12 bg-purple-50 text-purple-600 rounded-xl flex items-center justify-center mr-4 flex-shrink-0 shadow-sm"><i class="fa-solid fa-handshake-angle"></i></div>
                            <div>
                                <h4 class="font-bold text-xl mb-1 text-gray-800">Accompagnement de Carrière</h4>
                                <p class="text-gray-500">Un service dédié pour vous aider à trouver vos stages et votre premier emploi.</p>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Nos Filières (Dynamique) -->
    <section class="py-24 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16">
                <span class="text-blue-600 font-bold tracking-widest uppercase text-sm">Découvrez nos programmes</span>
                <h2 class="text-4xl font-bold text-gray-900 mt-2 mb-4">Nos Domaines d'Expertise</h2>
                <div class="w-24 h-1.5 bg-blue-600 mx-auto rounded-full"></div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @foreach($formations as $formation)
                <div class="bg-white rounded-3xl shadow-sm overflow-hidden hover:shadow-xl transition-all duration-500 group border border-gray-100">
                    <div class="h-56 relative overflow-hidden">
                        <img src="{{ $formation->image ?? 'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80' }}" 
                             class="w-full h-full object-cover group-hover:scale-110 transition duration-700">
                        <div class="absolute top-4 left-4">
                            <span class="bg-blue-600 text-white text-xs font-bold px-3 py-1.5 rounded-full uppercase tracking-wider">{{ $formation->level }}</span>
                        </div>
                    </div>
                    <div class="p-8">
                        <h3 class="text-2xl font-bold mb-4 text-gray-900 group-hover:text-blue-600 transition">{{ $formation->title }}</h3>
                        <p class="text-gray-600 mb-6 line-clamp-2">{{ $formation->description }}</p>
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-gray-400 font-medium"><i class="fa-solid fa-clock mr-1 text-blue-500"></i> {{ $formation->duration }}</span>
                            <a href="{{ route('formations') }}" class="text-blue-600 font-bold hover:underline inline-flex items-center">
                                En savoir plus <i class="fa-solid fa-arrow-right-long ml-2"></i>
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            <div class="mt-16 text-center">
                <a href="{{ route('formations') }}" class="inline-block border-2 border-blue-600 text-blue-600 hover:bg-blue-600 hover:text-white px-10 py-4 rounded-xl font-bold transition duration-300">
                    Voir toutes les formations
                </a>
            </div>
        </div>
    </section>

    <!-- CTA Section (Gradient) -->
    <section class="py-24 bg-gradient-to-r from-blue-800 to-blue-600 relative overflow-hidden">
        <div class="absolute inset-0 opacity-10">
            <svg class="w-full h-full" viewBox="0 0 100 100" preserveAspectRatio="none">
                <path d="M0 100 C 20 0 50 0 100 100 Z" fill="white"></path>
            </svg>
        </div>
        <div class="container mx-auto px-4 text-center relative z-10">
            <h2 class="text-4xl md:text-5xl font-bold text-white mb-8">Prêt à rejoindre notre communauté ?</h2>
            <p class="text-blue-100 mb-12 max-w-3xl mx-auto text-lg md:text-xl leading-relaxed">Les inscriptions pour l'année académique {{ date('Y') }}-{{ date('Y')+1 }} sont ouvertes. Prenez votre envol vers l'excellence académique.</p>
            <div class="flex flex-wrap justify-center gap-6">
                <a href="{{ route('admissions') }}" class="bg-white text-blue-700 hover:bg-blue-50 px-12 py-5 rounded-2xl font-black text-lg shadow-2xl transition-all transform hover:-translate-y-1">
                    Postuler en ligne maintenant
                </a>
                <a href="{{ route('contact') }}" class="bg-blue-900/30 border border-white/30 text-white hover:bg-blue-900/50 px-12 py-5 rounded-2xl font-black text-lg backdrop-blur-md transition-all transform hover:-translate-y-1">
                    Nous contacter
                </a>
            </div>
        </div>
    </section>

    <!-- Latest News (Dynamique) -->
    <section class="py-24 bg-white">
        <div class="container mx-auto px-4">
            <div class="flex flex-col md:flex-row justify-between items-end mb-16 gap-6">
                <div>
                    <span class="text-blue-600 font-bold tracking-widest uppercase text-sm">Actualités</span>
                    <h2 class="text-4xl font-bold text-gray-900 mt-2">Dernières Nouvelles</h2>
                </div>
                <a href="{{ route('blog') }}" class="text-blue-600 font-bold hover:text-blue-800 transition flex items-center border-b-2 border-blue-100 hover:border-blue-600 pb-1">
                    Voir tout le blog <i class="fa-solid fa-arrow-right ml-2"></i>
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
                @foreach($recentPosts as $post)
                <div class="group cursor-pointer">
                    <div class="relative h-72 overflow-hidden rounded-3xl mb-6 shadow-sm">
                        <img src="{{ $post->image ?? 'https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80' }}" 
                             class="w-full h-full object-cover group-hover:scale-110 transition duration-700">
                        <div class="absolute bottom-4 left-4">
                            <span class="bg-white/90 backdrop-blur-md text-blue-600 text-xs font-black px-4 py-2 rounded-full shadow-lg">{{ $post->category->name ?? 'Actu' }}</span>
                        </div>
                    </div>
                    <div class="text-sm text-gray-400 font-bold mb-3 flex items-center">
                        <i class="fa-regular fa-calendar-alt mr-2 text-blue-500"></i> {{ $post->created_at->format('d M Y') }}
                    </div>
                    <h3 class="text-2xl font-bold mb-4 group-hover:text-blue-600 transition leading-tight">{{ $post->title }}</h3>
                    <p class="text-gray-500 leading-relaxed mb-6">{{ Str::limit($post->excerpt ?? strip_tags($post->content), 120) }}</p>
                    <a href="#" class="text-blue-600 font-black text-sm uppercase tracking-wider group-hover:underline inline-flex items-center">
                        Lire l'article <i class="fa-solid fa-plus-circle ml-2 opacity-0 group-hover:opacity-100 transition"></i>
                    </a>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Partners (Marquee effect simulation) -->
    <section class="py-16 border-t border-gray-100 bg-gray-50/50 overflow-hidden">
        <div class="container mx-auto px-4 mb-10 text-center">
            <p class="text-gray-400 font-bold uppercase tracking-[0.2em] text-xs">Ils nous font confiance</p>
        </div>
        <div class="flex space-x-12 animate-pulse">
            <!-- Simulated Partners -->
            @for ($i = 0; $i < 2; $i++)
            <div class="flex space-x-16 items-center justify-around w-full opacity-30 grayscale">
                <i class="fa-brands fa-google text-4xl"></i>
                <i class="fa-brands fa-microsoft text-4xl"></i>
                <i class="fa-brands fa-apple text-4xl"></i>
                <i class="fa-brands fa-amazon text-4xl"></i>
                <i class="fa-brands fa-salesforce text-4xl"></i>
                <i class="fa-brands fa-slack text-4xl"></i>
            </div>
            @endfor
        </div>
    </section>
@endsection
