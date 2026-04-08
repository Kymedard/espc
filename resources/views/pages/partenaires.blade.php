@extends('layouts.app')

@section('title', 'Nos Partenaires - ESPC TOGO')

@section('content')
    <!-- Hero Section -->
    <section class="relative bg-blue-900 py-24 overflow-hidden">
        <div class="absolute inset-0 z-0 opacity-20">
            <img src="https://images.unsplash.com/photo-1521737711867-e3b97375f902?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80" alt="Background" class="w-full h-full object-cover">
        </div>
        <div class="absolute inset-0 bg-gradient-to-r from-blue-900 via-blue-900/80 to-transparent z-10"></div>
        
        <div class="container mx-auto px-4 relative z-20">
            <div class="max-w-3xl">
                <nav class="flex mb-8 text-blue-200 text-sm font-medium uppercase tracking-wider" aria-label="Breadcrumb">
                    <ol class="inline-flex items-center space-x-1 md:space-x-3">
                        <li><a href="{{ route('home') }}" class="hover:text-white transition">Accueil</a></li>
                        <li><span class="mx-2">/</span></li>
                        <li class="text-white">Partenaires</li>
                    </ol>
                </nav>
                <h1 class="text-5xl md:text-6xl font-black text-white mb-6 leading-tight">
                    Un réseau solide au service de votre réussite
                </h1>
                <p class="text-xl text-blue-100 mb-10 leading-relaxed max-w-2xl">
                    Nous collaborons avec les leaders du secteur des infrastructures et du génie civil pour garantir une formation en phase avec les réalités du marché.
                </p>
            </div>
        </div>
    </section>

    <!-- Partners Stats -->
    <div class="bg-white py-12 border-b border-gray-100">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
                <div class="text-center">
                    <div class="text-3xl font-black text-blue-600 mb-1">20+</div>
                    <div class="text-sm font-bold text-gray-500 uppercase tracking-widest">Entreprises Partenaires</div>
                </div>
                <div class="text-center">
                    <div class="text-3xl font-black text-blue-600 mb-1">10+</div>
                    <div class="text-sm font-bold text-gray-500 uppercase tracking-widest">Universités Alliées</div>
                </div>
                <div class="text-center">
                    <div class="text-3xl font-black text-blue-600 mb-1">200+</div>
                    <div class="text-sm font-bold text-gray-500 uppercase tracking-widest">Offres de Stages / an</div>
                </div>
                <div class="text-center">
                    <div class="text-3xl font-black text-blue-600 mb-1">15</div>
                    <div class="text-sm font-bold text-gray-500 uppercase tracking-widest">Pays Représentés</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Corporate Partners Grid -->
    <section class="py-24 bg-white">
        <div class="container mx-auto px-4">
            <div class="text-center max-w-3xl mx-auto mb-20">
                <span class="inline-block px-4 py-2 bg-blue-100 text-blue-700 rounded-full text-xs font-black uppercase tracking-widest mb-4">Réseau Professionnel</span>
                <h2 class="text-4xl font-black text-gray-900 mb-6">Ils nous font confiance</h2>
                <p class="text-gray-500 text-lg">Nos partenaires interviennent dans la conception des programmes, l'accueil des stagiaires et le recrutement de nos diplômés.</p>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-8 items-center">
                @forelse($partners as $partner)
                <div class="bg-gray-50 rounded-2xl p-8 grayscale hover:grayscale-0 hover:bg-white hover:shadow-xl transition duration-500 flex items-center justify-center border border-transparent hover:border-blue-100 group">
                    @if($partner->logo)
                        <img src="{{ $partner->logo_url }}" alt="{{ $partner->name }}" 
                             class="max-w-full h-auto group-hover:scale-110 transition duration-500">
                    @else
                        <div class="text-gray-400">
                            <i class="fa-solid fa-building text-3xl"></i>
                        </div>
                    @endif
                </div>
                @empty
                <div class="col-span-full text-center py-16">
                    <div class="space-y-6">
                        <i class="fa-solid fa-handshake text-4xl mb-4 text-gray-300"></i>
                        <h3 class="text-2xl font-bold text-gray-900 mb-4">Aucun partenaire disponible pour le moment</h3>
                        <p class="text-gray-600 max-w-2xl mx-auto">
                            Nous sommes en train de développer notre réseau de partenariats. 
                            Revenez bientôt pour découvrir nos futurs collaborateurs.
                        </p>
                    </div>
                </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Partner Benefits Section -->
    <section class="py-24 bg-gray-50 overflow-hidden">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-20 items-center">
                <div class="relative">
                    <div class="absolute -bottom-10 -left-10 w-40 h-40 bg-blue-100 rounded-full mix-blend-multiply filter blur-3xl opacity-70 animate-blob"></div>
                    <div class="relative z-10 rounded-[40px] overflow-hidden shadow-2xl border-8 border-white">
                        <img src="https://images.unsplash.com/photo-1517048676732-d65bc937f952?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Partnership" class="w-full h-full object-cover">
                    </div>
                </div>

                <div>
                    <span class="inline-block px-4 py-2 bg-blue-100 text-blue-700 rounded-full text-xs font-black uppercase tracking-widest mb-6">Devenir Partenaire</span>
                    <h2 class="text-4xl md:text-5xl font-black text-gray-900 mb-8 leading-tight">Construisons ensemble l'avenir du secteur</h2>
                    
                    <div class="space-y-8">
                        <div class="flex gap-6">
                            <div class="flex-shrink-0 w-14 h-14 rounded-2xl bg-white shadow-sm flex items-center justify-center text-blue-600 text-xl">
                                <i class="fa-solid fa-user-graduate"></i>
                            </div>
                            <div>
                                <h4 class="text-xl font-bold text-gray-900 mb-2">Recrutement Privilégié</h4>
                                <p class="text-gray-500 leading-relaxed">Accédez en priorité à nos meilleurs profils et participez à nos forums de recrutement annuels.</p>
                            </div>
                        </div>
                        <div class="flex gap-6">
                            <div class="flex-shrink-0 w-14 h-14 rounded-2xl bg-white shadow-sm flex items-center justify-center text-green-600 text-xl">
                                <i class="fa-solid fa-handshake-angle"></i>
                            </div>
                            <div>
                                <h4 class="text-xl font-bold text-gray-900 mb-2">Formation Continue</h4>
                                <p class="text-gray-500 leading-relaxed">Bénéficiez de modules de formation sur-mesure pour vos collaborateurs au sein de notre école.</p>
                            </div>
                        </div>
                        <div class="flex gap-6">
                            <div class="flex-shrink-0 w-14 h-14 rounded-2xl bg-white shadow-sm flex items-center justify-center text-orange-600 text-xl">
                                <i class="fa-solid fa-chart-line"></i>
                            </div>
                            <div>
                                <h4 class="text-xl font-bold text-gray-900 mb-2">Image de Marque</h4>
                                <p class="text-gray-500 leading-relaxed">Associez votre image à un établissement d'excellence et renforcez votre présence auprès des futurs talents.</p>
                            </div>
                        </div>
                    </div>

                    <div class="mt-12">
                        <a href="{{ route('contact') }}" class="inline-flex items-center gap-3 bg-blue-600 text-white px-10 py-5 rounded-2xl font-black text-lg hover:bg-blue-700 shadow-xl transition transform hover:-translate-y-1">
                            Nous contacter pour un partenariat
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Academic Partners -->
    <section class="py-24 bg-white">
        <div class="container mx-auto px-4">
            <div class="text-center max-w-3xl mx-auto mb-20">
                <span class="inline-block px-4 py-2 bg-green-100 text-green-700 rounded-full text-xs font-black uppercase tracking-widest mb-4">Alliances Académiques</span>
                <h2 class="text-4xl font-black text-gray-900 mb-6">Coopération Internationale</h2>
                <p class="text-gray-500 text-lg">L'ESPC TOGO collabore avec des institutions prestigieuses à travers le monde pour favoriser la mobilité étudiante et la recherche.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
                <!-- Academic Partner 1 -->
                <div class="bg-gray-50 p-10 rounded-[32px] border border-gray-100 text-center hover:bg-white hover:shadow-2xl transition duration-500 group">
                    <div class="w-20 h-20 bg-white rounded-2xl flex items-center justify-center mx-auto mb-8 shadow-sm group-hover:scale-110 transition">
                        <i class="fa-solid fa-university text-3xl text-blue-600"></i>
                    </div>
                    <h3 class="text-xl font-black text-gray-900 mb-4">Universités Européennes</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">Programmes d'échanges ERASMUS+ et doubles diplômes avec des écoles d'ingénieurs en France et en Belgique.</p>
                </div>

                <!-- Academic Partner 2 -->
                <div class="bg-gray-50 p-10 rounded-[32px] border border-gray-100 text-center hover:bg-white hover:shadow-2xl transition duration-500 group">
                    <div class="w-20 h-20 bg-white rounded-2xl flex items-center justify-center mx-auto mb-8 shadow-sm group-hover:scale-110 transition">
                        <i class="fa-solid fa-earth-africa text-3xl text-green-600"></i>
                    </div>
                    <h3 class="text-xl font-black text-gray-900 mb-4">Réseau Africain</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">Partenariats stratégiques avec les grandes écoles de la sous-région pour une intégration académique africaine.</p>
                </div>

                <!-- Academic Partner 3 -->
                <div class="bg-gray-50 p-10 rounded-[32px] border border-gray-100 text-center hover:bg-white hover:shadow-2xl transition duration-500 group">
                    <div class="w-20 h-20 bg-white rounded-2xl flex items-center justify-center mx-auto mb-8 shadow-sm group-hover:scale-110 transition">
                        <i class="fa-solid fa-microscope text-3xl text-orange-600"></i>
                    </div>
                    <h3 class="text-xl font-black text-gray-900 mb-4">Centres de Recherche</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">Collaboration étroite avec des laboratoires de recherche pour l'innovation technologique en BTP.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section class="py-24">
        <div class="container mx-auto px-4">
            <div class="bg-blue-600 rounded-[40px] p-12 md:p-20 text-center relative overflow-hidden">
                <div class="absolute top-0 right-0 w-64 h-64 bg-white/10 rounded-full -mr-32 -mt-32"></div>
                
                <div class="relative z-10 max-w-3xl mx-auto text-white">
                    <h2 class="text-4xl md:text-5xl font-black mb-8">Vous souhaitez collaborer avec nous ?</h2>
                    <p class="text-xl text-blue-100 mb-12">Rejoignez notre réseau et participez à la formation de la prochaine génération d'experts en infrastructures.</p>
                    <a href="{{ route('contact') }}" class="inline-block bg-white text-blue-600 px-10 py-5 rounded-2xl font-black text-lg hover:bg-gray-100 transition shadow-xl">Prendre rendez-vous</a>
                </div>
            </div>
        </div>
    </section>
@endsection
