@extends('layouts.app')

@section('title', ($page->title ?? 'À Propos') . ' - ESPC TOGO')

@section('content')
    <!-- Header Hero Section -->
    <div class="relative bg-blue-900 py-24 overflow-hidden">
        <div class="absolute inset-0 z-0">
            <img src="https://images.unsplash.com/photo-1523240795612-9a054b0db644?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80" alt="Campus" class="w-full h-full object-cover opacity-20">
        </div>
        <div class="container mx-auto px-4 relative z-10 text-center">
            <span class="text-blue-400 font-bold tracking-widest uppercase text-sm mb-4 block">Notre Institution</span>
            <h1 class="text-4xl md:text-6xl font-black text-white mb-6">{{ $page->title ?? 'À Propos de l\'ESPC' }}</h1>
            <p class="text-xl text-blue-100 max-w-2xl mx-auto">{{ $page->meta_description ?? 'Découvrez l\'excellence académique au cœur de l\'Ecole Supérieur des Ponts et chaussées.' }}</p>
        </div>
    </div>

    <!-- Historique & Mission Section -->
    <section class="py-24 bg-white">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-20 items-center">
                <div class="relative">
                    <div class="absolute -top-6 -left-6 w-32 h-32 bg-blue-50 rounded-full -z-10 animate-pulse"></div>
                    <img src="https://images.unsplash.com/photo-1541339907198-e087563f02b1?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" alt="Notre campus" class="rounded-3xl shadow-2xl relative z-10 border-8 border-white">
                    <div class="absolute -bottom-10 -right-10 bg-blue-600 p-8 rounded-3xl shadow-xl text-white hidden md:block z-20">
                        <div class="text-4xl font-black mb-1">15+</div>
                        <div class="text-sm font-bold uppercase tracking-wider">Années d'excellence</div>
                    </div>
                </div>
                <div class="space-y-10">
                    <div>
                        <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-6 flex items-center">
                            <span class="w-12 h-1.5 bg-blue-600 mr-4 rounded-full"></span>
                            Notre Histoire
                        </h2>
                        <div class="text-gray-600 text-lg leading-relaxed space-y-4">
                            {!! $page->content ?? 'Fondée en 2010, l\'Ecole Supérieur des Ponts et chaussées (ESPC) est née d\'une vision simple : offrir une éducation d\'excellence accessible à tous les talents. Depuis plus d\'une décennie, nous formons les leaders de demain dans les domaines les plus porteurs de l\'économie mondiale.' !!}
                        </div>
                    </div>
                    <div>
                        <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-6 flex items-center">
                            <span class="w-12 h-1.5 bg-green-500 mr-4 rounded-full"></span>
                            Notre Mission
                        </h2>
                        <p class="text-gray-600 text-lg leading-relaxed italic border-l-4 border-gray-100 pl-6">
                            "Fournir un environnement d'apprentissage stimulant où l'innovation, la rigueur académique et l'épanouissement personnel se rencontrent pour transformer le potentiel de chaque étudiant en succès concret."
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Vision & Valeurs Section -->
    <section class="py-24 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="text-center mb-20">
                <span class="text-blue-600 font-bold tracking-widest uppercase text-sm">Nos Fondamentaux</span>
                <h2 class="text-4xl font-bold text-gray-900 mt-2 mb-4">Vision & Valeurs</h2>
                <div class="w-24 h-1.5 bg-blue-600 mx-auto rounded-full"></div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
                <!-- Excellence -->
                <div class="bg-white p-10 rounded-3xl shadow-sm hover:shadow-xl transition-all duration-500 group border border-gray-100 text-center">
                    <div class="w-20 h-20 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center mx-auto mb-8 group-hover:bg-blue-600 group-hover:text-white transition-all duration-500 shadow-sm">
                        <i class="fa-solid fa-star text-3xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold mb-4 text-gray-900">Excellence</h3>
                    <p class="text-gray-500 leading-relaxed">Nous visons le plus haut niveau de qualité dans tout ce que nous entreprenons, de la pédagogie à la recherche.</p>
                </div>

                <!-- Innovation -->
                <div class="bg-white p-10 rounded-3xl shadow-sm hover:shadow-xl transition-all duration-500 group border border-gray-100 text-center">
                    <div class="w-20 h-20 bg-green-50 text-green-600 rounded-2xl flex items-center justify-center mx-auto mb-8 group-hover:bg-green-600 group-hover:text-white transition-all duration-500 shadow-sm">
                        <i class="fa-solid fa-lightbulb text-3xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold mb-4 text-gray-900">Innovation</h3>
                    <p class="text-gray-500 leading-relaxed">Nous encourageons la créativité et l'adaptation continue aux changements technologiques et sociétaux.</p>
                </div>

                <!-- Intégrité -->
                <div class="bg-white p-10 rounded-3xl shadow-sm hover:shadow-xl transition-all duration-500 group border border-gray-100 text-center">
                    <div class="w-20 h-20 bg-purple-50 text-purple-600 rounded-2xl flex items-center justify-center mx-auto mb-8 group-hover:bg-purple-600 group-hover:text-white transition-all duration-500 shadow-sm">
                        <i class="fa-solid fa-handshake text-3xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold mb-4 text-gray-900">Intégrité</h3>
                    <p class="text-gray-500 leading-relaxed">Nous agissons avec transparence, respect et une éthique professionnelle irréprochable au quotidien.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Équipe Dirigeante Section -->
    <section class="py-24 bg-white">
        <div class="container mx-auto px-4">
            <!-- Section Header -->
            <div class="text-center mb-20">
                <span class="text-blue-600 font-bold tracking-widest uppercase text-sm">Le Leadership</span>
                <h2 class="text-4xl font-bold text-gray-900 mt-2 mb-4">Notre Équipe Dirigeante</h2>
                <div class="w-24 h-1.5 bg-blue-600 mx-auto rounded-full"></div>
                <p class="text-gray-600 max-w-2xl mx-auto mt-6">
                    Découvrez les professionnels passionnés qui dirigent l'ESPC TOGO vers l'excellence
                </p>
            </div>

            <!-- Team Members Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-12">
                @php
                    $teamMembers = \App\Models\TeamMember::active()->ordered()->get();
                @endphp
                @forelse($teamMembers as $member)
                    <div class="group text-center">
                        <div class="relative w-56 h-56 mx-auto mb-6 overflow-hidden rounded-3xl shadow-lg">
                            <img src="{{ $member->photo_url }}" 
                                 alt="{{ $member->name }}" 
                                 class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                            <div class="absolute inset-0 bg-blue-900/40 opacity-0 group-hover:opacity-100 transition-all flex items-center justify-center space-x-4">
                                @if($member->email)
                                    <a href="mailto:{{ $member->email }}" 
                                       class="text-white hover:text-blue-400 transition" 
                                       title="Envoyer un email">
                                        <i class="fa-solid fa-envelope text-xl"></i>
                                    </a>
                                @endif
                                @if($member->linkedin)
                                    <a href="{{ $member->linkedin }}" target="_blank" 
                                       class="text-white hover:text-blue-400 transition" 
                                       title="Profil LinkedIn">
                                        <i class="fab fa-linkedin-in text-xl"></i>
                                    </a>
                                @endif
                            </div>
                            @if($member->is_active)
                                <div class="absolute top-4 right-4 bg-green-500 text-white px-2 py-1 rounded-full text-xs font-medium">
                                    Actif
                                </div>
                            @endif
                        </div>
                        <h4 class="text-2xl font-bold text-gray-900">{{ $member->name }}</h4>
                        <p class="text-blue-600 font-bold uppercase tracking-wider text-xs mt-1">{{ $member->position }}</p>
                    </div>
                @empty
                    <!-- Placeholder team members when no data -->
                    <div class="group text-center">
                        <div class="relative w-56 h-56 mx-auto mb-6 overflow-hidden rounded-3xl shadow-lg bg-gradient-to-br from-blue-100 to-indigo-100 flex items-center justify-center">
                            <i class="fa-solid fa-user-tie text-6xl text-blue-600"></i>
                        </div>
                        <h4 class="text-2xl font-bold text-gray-900">Directeur Général</h4>
                        <p class="text-blue-600 font-bold uppercase tracking-wider text-xs mt-1">Leadership Académique</p>
                    </div>
                    <div class="group text-center">
                        <div class="relative w-56 h-56 mx-auto mb-6 overflow-hidden rounded-3xl shadow-lg bg-gradient-to-br from-green-100 to-emerald-100 flex items-center justify-center">
                            <i class="fa-solid fa-chalkboard-user text-6xl text-green-600"></i>
                        </div>
                        <h4 class="text-2xl font-bold text-gray-900">Directrice Académique</h4>
                        <p class="text-blue-600 font-bold uppercase tracking-wider text-xs mt-1">Excellence Pédagogique</p>
                    </div>
                    <div class="group text-center">
                        <div class="relative w-56 h-56 mx-auto mb-6 overflow-hidden rounded-3xl shadow-lg bg-gradient-to-br from-purple-100 to-pink-100 flex items-center justify-center">
                            <i class="fa-solid fa-users text-6xl text-purple-600"></i>
                        </div>
                        <h4 class="text-2xl font-bold text-gray-900">Responsable Admissions</h4>
                        <p class="text-blue-600 font-bold uppercase tracking-wider text-xs mt-1">Orientation Étudiante</p>
                    </div>
                    <div class="group text-center">
                        <div class="relative w-56 h-56 mx-auto mb-6 overflow-hidden rounded-3xl shadow-lg bg-gradient-to-br from-orange-100 to-yellow-100 flex items-center justify-center">
                            <i class="fa-solid fa-graduation-cap text-6xl text-orange-600"></i>
                        </div>
                        <h4 class="text-2xl font-bold text-gray-900">Chef de Département</h4>
                        <p class="text-blue-600 font-bold uppercase tracking-wider text-xs mt-1">Formation Technique</p>
                    </div>
                @endforelse
            </div>

            <!-- Call to Action -->
            @if($teamMembers->count() > 0)
                <div class="mt-20 text-center">
                    <div class="bg-gradient-to-r from-blue-600 to-indigo-600 rounded-xl p-8 max-w-4xl mx-auto">
                        <h3 class="text-2xl font-bold text-white mb-4">
                            Rejoignez Notre Équipe
                        </h3>
                        <p class="text-blue-100 mb-8 max-w-2xl mx-auto">
                            Vous êtes un professionnel passionné par l'éducation et souhaitez contribuer à notre mission ?
                        </p>
                        <div class="flex flex-col sm:flex-row gap-4 justify-center">
                            <a href="{{ route('team') }}" 
                               class="bg-white text-blue-600 px-6 py-3 rounded-lg hover:bg-gray-50 transition font-medium">
                                <i class="fa-solid fa-users mr-2"></i>
                                Voir l'équipe complète
                            </a>
                            <a href="{{ route('contact') }}" 
                               class="bg-transparent border-2 border-white text-white px-6 py-3 rounded-lg hover:bg-white hover:text-blue-600 transition font-medium">
                                <i class="fa-solid fa-envelope mr-2"></i>
                                Nous contacter
                            </a>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </section>

    <!-- Partners CTA Section -->
    <section class="py-20 bg-gray-50">
        <div class="container mx-auto px-4 text-center">
            <h2 class="text-3xl font-bold text-gray-900 mb-8">Nous collaborons avec les meilleurs</h2>
            <a href="{{ route('partenaires') }}" class="inline-block bg-blue-600 text-white px-10 py-4 rounded-xl font-black shadow-lg hover:bg-blue-700 transition transform hover:-translate-y-1">
                Découvrir nos partenaires
            </a>
        </div>
    </section>
@endsection
