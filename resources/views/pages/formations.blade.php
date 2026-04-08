@extends('layouts.app')

@section('title', $page->title ?? 'Nos Formations - ESPC TOGO')

@section('content')
    <!-- Hero Section -->
    <section class="relative bg-blue-900 py-24 overflow-hidden">
        <div class="absolute inset-0 z-0 opacity-20">
            <img src="https://images.unsplash.com/photo-1523050853064-85572275ad28?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80" alt="Background" class="w-full h-full object-cover">
        </div>
        <div class="absolute inset-0 bg-gradient-to-r from-blue-900 via-blue-900/80 to-transparent z-10"></div>
        
        <div class="container mx-auto px-4 relative z-20">
            <div class="max-w-3xl">
                <nav class="flex mb-8 text-blue-200 text-sm font-medium uppercase tracking-wider" aria-label="Breadcrumb">
                    <ol class="inline-flex items-center space-x-1 md:space-x-3">
                        <li><a href="{{ route('home') }}" class="hover:text-white transition">Accueil</a></li>
                        <li><span class="mx-2">/</span></li>
                        <li class="text-white">Formations</li>
                    </ol>
                </nav>
                <h1 class="text-5xl md:text-6xl font-black text-white mb-6 leading-tight">
                    {{ $page->title ?? 'Nos Filières & Formations' }}
                </h1>
                <p class="text-xl text-blue-100 mb-10 leading-relaxed max-w-2xl">
                    {{ $page->meta_description ?? 'Découvrez nos programmes d\'excellence conçus pour former les leaders de demain dans le domaine du génie civil et des infrastructures.' }}
                </p>
                <div class="flex flex-wrap gap-4">
                    <a href="#formations-list" class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-4 rounded-full font-bold transition shadow-lg shadow-blue-900/20">Explorer les programmes</a>
                    <a href="{{ route('admissions') }}" class="bg-white hover:bg-gray-100 text-blue-900 px-8 py-4 rounded-full font-bold transition">S'inscrire maintenant</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Key Stats/Features -->
    <div class="bg-white py-12 border-b border-gray-100">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
                <div class="text-center">
                    <div class="text-3xl font-black text-blue-600 mb-1">100%</div>
                    <div class="text-sm font-bold text-gray-500 uppercase tracking-widest">Taux d'insertion</div>
                </div>
                <div class="text-center">
                    <div class="text-3xl font-black text-blue-600 mb-1">State-of-art</div>
                    <div class="text-sm font-bold text-gray-500 uppercase tracking-widest">Laboratoires</div>
                </div>
                <div class="text-center">
                    <div class="text-3xl font-black text-blue-600 mb-1">Experts</div>
                    <div class="text-sm font-bold text-gray-500 uppercase tracking-widest">Intervenants</div>
                </div>
                <div class="text-center">
                    <div class="text-3xl font-black text-blue-600 mb-1">Reconnu</div>
                    <div class="text-sm font-bold text-gray-500 uppercase tracking-widest">Diplômes d'État</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Formations Grid -->
    <section id="formations-list" class="py-24 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="flex flex-col md:flex-row justify-between items-end mb-16 gap-6">
                <div class="max-w-2xl">
                    <span class="inline-block px-4 py-2 bg-blue-100 text-blue-700 rounded-full text-xs font-black uppercase tracking-widest mb-4">Programmes Académiques</span>
                    <h2 class="text-4xl font-black text-gray-900">Trouvez la formation qui vous correspond</h2>
                </div>
                <div class="flex gap-2">
                    <!-- This could be filters in the future -->
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
                @forelse($formations as $formation)
                <div class="group bg-white rounded-3xl overflow-hidden shadow-xl hover:shadow-2xl transition duration-500 flex flex-col h-full border border-gray-100">
                    <div class="relative h-64 overflow-hidden">
                        <img src="{{ $formation->image ?? 'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80' }}" alt="{{ $formation->title }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-700">
                        <div class="absolute top-6 right-6">
                            <span class="bg-white/90 backdrop-blur px-4 py-2 rounded-full text-xs font-black text-blue-900 uppercase tracking-wider shadow-sm">{{ $formation->level }}</span>
                        </div>
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-0 group-hover:opacity-100 transition duration-500 flex items-end p-8">
                            <p class="text-white text-sm font-medium leading-relaxed">{{ Str::limit($formation->description, 100) }}</p>
                        </div>
                    </div>
                    <div class="p-8 flex-grow flex flex-col">
                        <h3 class="text-2xl font-black text-gray-900 mb-4 group-hover:text-blue-600 transition">{{ $formation->title }}</h3>
                        <p class="text-gray-500 mb-8 flex-grow leading-relaxed">{{ Str::limit($formation->description, 120) }}</p>
                        
                        <div class="grid grid-cols-2 gap-4 mb-8 pt-6 border-t border-gray-50">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-xl bg-blue-50 flex items-center justify-center text-blue-600">
                                    <i class="fa-solid fa-calendar-days"></i>
                                </div>
                                <div>
                                    <div class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Durée</div>
                                    <div class="text-sm font-bold text-gray-900">{{ $formation->duration }}</div>
                                </div>
                            </div>
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-xl bg-green-50 flex items-center justify-center text-green-600">
                                    <i class="fa-solid fa-graduation-cap"></i>
                                </div>
                                <div>
                                    <div class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Niveau</div>
                                    <div class="text-sm font-bold text-gray-900">{{ $formation->degree }}</div>
                                </div>
                            </div>
                        </div>

                        <a href="{{ route('admissions') }}" class="group/btn relative inline-flex items-center justify-center px-8 py-4 font-black text-white transition-all duration-200 bg-blue-600 rounded-2xl hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-600">
                            <span>S'inscrire au programme</span>
                            <i class="fa-solid fa-arrow-right ml-3 group-hover/btn:translate-x-2 transition-transform"></i>
                        </a>
                    </div>
                </div>
                @empty
                <div class="col-span-full text-center py-24 bg-white rounded-3xl border-2 border-dashed border-gray-200">
                    <div class="w-24 h-24 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-6 text-gray-300">
                        <i class="fa-solid fa-book-open text-4xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-2">Aucune formation trouvée</h3>
                    <p class="text-gray-500">Nous mettons actuellement à jour nos programmes académiques.</p>
                </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Why Choose ESPC Section -->
    <section class="py-24 bg-white overflow-hidden">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-20 items-center">
                <div class="relative">
                    <div class="absolute -top-10 -left-10 w-40 h-40 bg-blue-100 rounded-full mix-blend-multiply filter blur-3xl opacity-70 animate-blob"></div>
                    <div class="absolute -bottom-10 -right-10 w-40 h-40 bg-green-100 rounded-full mix-blend-multiply filter blur-3xl opacity-70 animate-blob animation-delay-2000"></div>
                    
                    <div class="relative z-10 rounded-3xl overflow-hidden shadow-2xl">
                        <img src="https://images.unsplash.com/photo-1581092160562-40aa08e78837?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Student Life" class="w-full h-full object-cover">
                    </div>
                    
                    <div class="absolute -bottom-6 -left-6 bg-white p-6 rounded-2xl shadow-xl z-20 hidden md:block border border-gray-100">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-full bg-blue-600 flex items-center justify-center text-white">
                                <i class="fa-solid fa-quote-left"></i>
                            </div>
                            <div>
                                <div class="text-sm font-black text-gray-900">Excellence Académique</div>
                                <div class="text-xs text-gray-500">Accrédité par l'État</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div>
                    <span class="inline-block px-4 py-2 bg-blue-100 text-blue-700 rounded-full text-xs font-black uppercase tracking-widest mb-6">Pourquoi nous choisir ?</span>
                    <h2 class="text-4xl md:text-5xl font-black text-gray-900 mb-8 leading-tight">Une pédagogie centrée sur l'employabilité</h2>
                    
                    <div class="space-y-8">
                        <div class="flex gap-6">
                            <div class="flex-shrink-0 w-14 h-14 rounded-2xl bg-blue-50 flex items-center justify-center text-blue-600 text-xl">
                                <i class="fa-solid fa-briefcase"></i>
                            </div>
                            <div>
                                <h4 class="text-xl font-bold text-gray-900 mb-2">Immersion Professionnelle</h4>
                                <p class="text-gray-500 leading-relaxed">Des stages obligatoires chaque année et des projets tutorés en collaboration avec nos entreprises partenaires.</p>
                            </div>
                        </div>
                        <div class="flex gap-6">
                            <div class="flex-shrink-0 w-14 h-14 rounded-2xl bg-green-50 flex items-center justify-center text-green-600 text-xl">
                                <i class="fa-solid fa-microscope"></i>
                            </div>
                            <div>
                                <h4 class="text-xl font-bold text-gray-900 mb-2">Recherche & Innovation</h4>
                                <p class="text-gray-500 leading-relaxed">Accès à des laboratoires de pointe et participation à des projets de recherche appliquée en génie civil.</p>
                            </div>
                        </div>
                        <div class="flex gap-6">
                            <div class="flex-shrink-0 w-14 h-14 rounded-2xl bg-orange-50 flex items-center justify-center text-orange-600 text-xl">
                                <i class="fa-solid fa-earth-africa"></i>
                            </div>
                            <div>
                                <h4 class="text-xl font-bold text-gray-900 mb-2">Réseau International</h4>
                                <p class="text-gray-500 leading-relaxed">Possibilités d'échanges et de doubles diplômes avec des universités prestigieuses en Afrique et en Europe.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section class="py-24">
        <div class="container mx-auto px-4">
            <div class="bg-blue-600 rounded-[40px] p-12 md:p-20 text-center relative overflow-hidden">
                <div class="absolute top-0 right-0 w-64 h-64 bg-white/10 rounded-full -mr-32 -mt-32"></div>
                <div class="absolute bottom-0 left-0 w-64 h-64 bg-white/10 rounded-full -ml-32 -mb-32"></div>
                
                <div class="relative z-10 max-w-3xl mx-auto">
                    <h2 class="text-4xl md:text-5xl font-black text-white mb-8">Prêt à construire votre avenir avec nous ?</h2>
                    <p class="text-xl text-blue-100 mb-12">Rejoignez l'ESPC TOGO et devenez un expert reconnu dans le domaine des Ponts et Chaussées.</p>
                    <div class="flex flex-col sm:flex-row gap-4 justify-center">
                        <a href="{{ route('admissions') }}" class="bg-white text-blue-600 px-10 py-5 rounded-2xl font-black text-lg hover:bg-gray-100 transition shadow-xl">Déposer ma candidature</a>
                        <a href="{{ route('contact') }}" class="bg-blue-700 text-white px-10 py-5 rounded-2xl font-black text-lg hover:bg-blue-800 transition border border-blue-500">Contacter un conseiller</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
