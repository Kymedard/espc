@extends('layouts.app')

@section('title', 'Vie Académique - ESPC TOGO')

@section('content')
    <!-- Hero Section -->
    <section class="relative bg-blue-900 py-24 overflow-hidden">
        <div class="absolute inset-0 z-0 opacity-20">
            <img src="https://images.unsplash.com/photo-1541339907198-e08756ebafe3?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80" alt="Background" class="w-full h-full object-cover">
        </div>
        <div class="absolute inset-0 bg-gradient-to-r from-blue-900 via-blue-900/80 to-transparent z-10"></div>
        
        <div class="container mx-auto px-4 relative z-20">
            <div class="max-w-3xl">
                <nav class="flex mb-8 text-blue-200 text-sm font-medium uppercase tracking-wider" aria-label="Breadcrumb">
                    <ol class="inline-flex items-center space-x-1 md:space-x-3">
                        <li><a href="{{ route('home') }}" class="hover:text-white transition">Accueil</a></li>
                        <li><span class="mx-2">/</span></li>
                        <li class="text-white">Vie Académique</li>
                    </ol>
                </nav>
                <h1 class="text-5xl md:text-6xl font-black text-white mb-6 leading-tight">
                    Plus qu'une école,<br>un cadre de vie
                </h1>
                <p class="text-xl text-blue-100 mb-10 leading-relaxed max-w-2xl">
                    Épanouissez-vous dans un environnement stimulant qui allie rigueur académique, innovation technologique et vie étudiante dynamique.
                </p>
            </div>
        </div>
    </section>

    <!-- Campus Facilities -->
    <section class="py-24 bg-white">
        <div class="container mx-auto px-4">
            <div class="text-center max-w-3xl mx-auto mb-20">
                <span class="inline-block px-4 py-2 bg-blue-100 text-blue-700 rounded-full text-xs font-black uppercase tracking-widest mb-4">Notre Campus</span>
                <h2 class="text-4xl font-black text-gray-900 mb-6">Des infrastructures de pointe</h2>
                <p class="text-gray-500 text-lg">Nous mettons à la disposition de nos étudiants des équipements modernes pour favoriser l'apprentissage pratique.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
                <!-- Facility 1 -->
                <div class="group">
                    <div class="relative h-64 rounded-[32px] overflow-hidden mb-8 shadow-xl">
                        <img src="https://images.unsplash.com/photo-1581092918056-0c4c3acd3789?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Laboratoires" class="w-full h-full object-cover group-hover:scale-110 transition duration-700">
                        <div class="absolute inset-0 bg-blue-900/20 group-hover:bg-blue-900/10 transition duration-500"></div>
                    </div>
                    <h3 class="text-2xl font-black text-gray-900 mb-4">Laboratoires de Génie Civil</h3>
                    <p class="text-gray-500 leading-relaxed">Des salles de TP équipées des dernières technologies pour les essais sur matériaux, la géotechnique et l'hydraulique.</p>
                </div>

                <!-- Facility 2 -->
                <div class="group">
                    <div class="relative h-64 rounded-[32px] overflow-hidden mb-8 shadow-xl">
                        <img src="https://images.unsplash.com/photo-1497366216548-37526070297c?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Bibliothèque" class="w-full h-full object-cover group-hover:scale-110 transition duration-700">
                        <div class="absolute inset-0 bg-blue-900/20 group-hover:bg-blue-900/10 transition duration-500"></div>
                    </div>
                    <h3 class="text-2xl font-black text-gray-900 mb-4">Centre de Documentation</h3>
                    <p class="text-gray-500 leading-relaxed">Une bibliothèque riche en ouvrages spécialisés et une médiathèque numérique accessible 24h/24.</p>
                </div>

                <!-- Facility 3 -->
                <div class="group">
                    <div class="relative h-64 rounded-[32px] overflow-hidden mb-8 shadow-xl">
                        <img src="https://images.unsplash.com/photo-1525921429573-05bbaa8ba2d6?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Salles de cours" class="w-full h-full object-cover group-hover:scale-110 transition duration-700">
                        <div class="absolute inset-0 bg-blue-900/20 group-hover:bg-blue-900/10 transition duration-500"></div>
                    </div>
                    <h3 class="text-2xl font-black text-gray-900 mb-4">Espaces de Co-working</h3>
                    <p class="text-gray-500 leading-relaxed">Des salles de cours climatisées et des espaces collaboratifs pour stimuler le travail en équipe et la créativité.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Student Life -->
    <section class="py-24 bg-gray-50 overflow-hidden">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-20 items-center">
                <div class="order-2 lg:order-1">
                    <span class="inline-block px-4 py-2 bg-blue-100 text-blue-700 rounded-full text-xs font-black uppercase tracking-widest mb-6">Engagement Étudiant</span>
                    <h2 class="text-4xl md:text-5xl font-black text-gray-900 mb-8 leading-tight">Une vie associative riche et diversifiée</h2>
                    <p class="text-gray-500 text-lg mb-10 leading-relaxed">
                        L'ESPC TOGO encourage ses étudiants à s'investir dans des activités extra-académiques pour développer leurs "soft skills" et leur sens des responsabilités.
                    </p>
                    
                    <div class="space-y-6">
                        <div class="bg-white p-6 rounded-3xl shadow-sm border border-gray-100 flex gap-6 hover:shadow-md transition">
                            <div class="w-14 h-14 rounded-2xl bg-blue-50 flex items-center justify-center text-blue-600 text-xl flex-shrink-0">
                                <i class="fa-solid fa-users-gear"></i>
                            </div>
                            <div>
                                <h4 class="text-xl font-bold text-gray-900 mb-1">Bureau des Étudiants (BDE)</h4>
                                <p class="text-gray-500 text-sm">Organise les événements phares de l'année : gala, journées culturelles et sorties pédagogiques.</p>
                            </div>
                        </div>
                        <div class="bg-white p-6 rounded-3xl shadow-sm border border-gray-100 flex gap-6 hover:shadow-md transition">
                            <div class="w-14 h-14 rounded-2xl bg-green-50 flex items-center justify-center text-green-600 text-xl flex-shrink-0">
                                <i class="fa-solid fa-futbol"></i>
                            </div>
                            <div>
                                <h4 class="text-xl font-bold text-gray-900 mb-1">Club de Sport</h4>
                                <p class="text-gray-500 text-sm">Tournois inter-universitaires de football, basketball et athlétisme pour cultiver l'esprit d'équipe.</p>
                            </div>
                        </div>
                        <div class="bg-white p-6 rounded-3xl shadow-sm border border-gray-100 flex gap-6 hover:shadow-md transition">
                            <div class="w-14 h-14 rounded-2xl bg-orange-50 flex items-center justify-center text-orange-600 text-xl flex-shrink-0">
                                <i class="fa-solid fa-lightbulb"></i>
                            </div>
                            <div>
                                <h4 class="text-xl font-bold text-gray-900 mb-1">Junior Entreprise</h4>
                                <p class="text-gray-500 text-sm">Une immersion dans le monde professionnel à travers la réalisation de micro-projets pour des entreprises.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="order-1 lg:order-2 relative">
                    <div class="absolute -top-10 -right-10 w-40 h-40 bg-blue-100 rounded-full mix-blend-multiply filter blur-3xl opacity-70 animate-blob"></div>
                    <div class="relative z-10 rounded-[40px] overflow-hidden shadow-2xl rotate-3 hover:rotate-0 transition duration-500">
                        <img src="https://images.unsplash.com/photo-1523580494863-6f3031224c94?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Student Life" class="w-full h-full object-cover">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Academic Calendar Preview -->
    <section class="py-24 bg-white">
        <div class="container mx-auto px-4">
            <div class="bg-blue-600 rounded-[40px] p-12 md:p-20 text-white flex flex-col lg:flex-row items-center justify-between gap-12 relative overflow-hidden">
                <div class="absolute top-0 right-0 w-64 h-64 bg-white/10 rounded-full -mr-32 -mt-32"></div>
                
                <div class="max-w-2xl relative z-10">
                    <h2 class="text-4xl font-black mb-6">Calendrier Académique</h2>
                    <p class="text-blue-100 text-lg mb-8">Consultez les dates clés de l'année universitaire : rentrée, examens, vacances et événements institutionnels.</p>
                    <div class="flex flex-wrap gap-4">
                        <a href="#" class="bg-white text-blue-600 px-8 py-4 rounded-2xl font-black hover:bg-gray-100 transition shadow-lg">Télécharger le calendrier (PDF)</a>
                    </div>
                </div>
                
                <div class="w-full lg:w-auto relative z-10">
                    <div class="bg-white/10 backdrop-blur-md p-8 rounded-3xl border border-white/20">
                        <div class="space-y-6">
                            <div class="flex items-center gap-6">
                                <div class="w-16 h-16 bg-white rounded-2xl flex flex-col items-center justify-center text-blue-600">
                                    <span class="text-xs font-black uppercase">Sept</span>
                                    <span class="text-2xl font-black">15</span>
                                </div>
                                <div>
                                    <h4 class="font-bold text-lg">Rentrée Solennelle</h4>
                                    <p class="text-blue-200 text-sm">Accueil des nouveaux étudiants</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-6">
                                <div class="w-16 h-16 bg-white/20 rounded-2xl flex flex-col items-center justify-center text-white">
                                    <span class="text-xs font-black uppercase">Janv</span>
                                    <span class="text-2xl font-black">08</span>
                                </div>
                                <div>
                                    <h4 class="font-bold text-lg">Examens Semestre 1</h4>
                                    <p class="text-blue-200 text-sm">Début des épreuves écrites</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-6">
                                <div class="w-16 h-16 bg-white/20 rounded-2xl flex flex-col items-center justify-center text-white">
                                    <span class="text-xs font-black uppercase">Mai</span>
                                    <span class="text-2xl font-black">20</span>
                                </div>
                                <div>
                                    <h4 class="font-bold text-lg">Journée Portes Ouvertes</h4>
                                    <p class="text-blue-200 text-sm">Découverte du campus</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Gallery CTA -->
    <section class="py-24 bg-gray-50">
        <div class="container mx-auto px-4 text-center">
            <h2 class="text-3xl font-black text-gray-900 mb-8">Découvrez le campus en images</h2>
            <p class="text-gray-500 mb-12 max-w-2xl mx-auto text-lg">Plongez au cœur de l'ambiance ESPC TOGO à travers notre galerie photos.</p>
            <a href="{{ route('galerie') }}" class="group relative inline-flex items-center justify-center px-10 py-5 font-black text-white transition-all duration-200 bg-blue-600 rounded-2xl hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-600">
                <span>Accéder à la galerie</span>
                <i class="fa-solid fa-images ml-3 group-hover:scale-110 transition-transform"></i>
            </a>
        </div>
    </section>
@endsection
