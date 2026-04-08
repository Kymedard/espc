@extends('layouts.app')

@section('title', 'Notre Équipe - ESPC TOGO')

@section('content')
<!-- Hero Section -->
<section class="relative bg-blue-900 py-24 overflow-hidden">
    <div class="absolute inset-0 z-0 opacity-20">
        <img src="https://images.unsplash.com/photo-1523240795612-9a054b0db644?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80" alt="Background" class="w-full h-full object-cover">
    </div>
    <div class="absolute inset-0 bg-gradient-to-r from-blue-900 via-blue-900/80 to-transparent z-10"></div>
    
    <div class="container mx-auto px-4 relative z-20">
        <div class="max-w-3xl">
            <nav class="flex mb-8 text-blue-200 text-sm font-medium uppercase tracking-wider" aria-label="Breadcrumb">
                <ol class="inline-flex items-center space-x-1 md:space-x-3">
                    <li><a href="{{ route('home') }}" class="hover:text-white transition">Accueil</a></li>
                    <li><span class="mx-2">/</span></li>
                    <li class="text-white">Notre Équipe</li>
                </ol>
            </nav>
            <h1 class="text-5xl md:text-6xl font-black text-white mb-6 leading-tight">
                Notre Équipe Dirigeante
            </h1>
            <p class="text-xl text-blue-100 mb-10 leading-relaxed max-w-2xl">
                Découvrez les professionnels passionnés qui façonnent l'avenir de nos étudiants à l'ESPC TOGO.
            </p>
            <div class="flex flex-wrap gap-4">
                <a href="#team-grid" class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-4 rounded-full font-bold transition shadow-lg shadow-blue-900/20">Découvrir l'équipe</a>
                <a href="{{ route('contact') }}" class="bg-white hover:bg-gray-100 text-blue-900 px-8 py-4 rounded-full font-bold transition">Nous contacter</a>
            </div>
        </div>
    </div>
</section>

<!-- Content Section -->
<section class="py-24 bg-gray-50" id="team-grid">
    <div class="container mx-auto px-4">

        <!-- Team Members Grid -->
        @if($teamMembers->count() > 0)
            <!-- Section Header -->
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">
                    Nos Membres
                </h2>
                <p class="text-lg text-gray-600 max-w-2xl mx-auto">
                    Une équipe d'experts dévoués à l'excellence éducative
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
                @foreach($teamMembers as $member)
                    <div class="bg-white rounded-xl shadow-lg overflow-hidden group hover:shadow-xl transition-all duration-300">
                        <!-- Photo Section -->
                        <div class="relative h-64 overflow-hidden bg-gradient-to-br from-blue-100 to-indigo-100">
                            <img src="{{ $member->photo_url }}" 
                                 alt="{{ $member->name }}" 
                                 class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                            
                            <!-- Status Badge -->
                            @if($member->is_active)
                                <div class="absolute top-4 right-4 bg-green-500 text-white px-3 py-1 rounded-full text-xs font-medium">
                                    Actif
                                </div>
                            @endif
                        </div>

                        <!-- Member Info -->
                        <div class="p-6">
                            <h3 class="text-xl font-bold text-gray-900 mb-2">
                                {{ $member->name }}
                            </h3>
                            <p class="text-blue-600 font-medium mb-4">
                                {{ $member->position }}
                            </p>
                            
                            <!-- Biography Preview -->
                            <div class="text-gray-600 text-sm leading-relaxed mb-6">
                                {{ Str::limit($member->bio, 150) }}
                                @if(strlen($member->bio) > 150)
                                    <span class="text-blue-600 hover:text-blue-800 cursor-pointer">
                                        ...lire plus
                                    </span>
                                @endif
                            </div>

                            <!-- Full Biography (Hidden by default) -->
                            <div id="bio-{{ $loop->index }}" class="hidden text-gray-600 text-sm leading-relaxed mb-6">
                                {{ $member->bio }}
                            </div>

                            <!-- Contact Links -->
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-3">
                                    @if($member->email)
                                        <a href="mailto:{{ $member->email }}" 
                                           class="text-gray-400 hover:text-blue-600 transition-colors" 
                                           title="Envoyer un email">
                                            <i class="fa-solid fa-envelope"></i>
                                        </a>
                                    @endif
                                    
                                    @if($member->linkedin)
                                        <a href="{{ $member->linkedin }}" target="_blank" 
                                           class="text-gray-400 hover:text-blue-700 transition-colors" 
                                           title="Profil LinkedIn">
                                            <i class="fab fa-linkedin-in"></i>
                                        </a>
                                    @endif
                                </div>
                                
                                <!-- Order Badge -->
                                <!-- <div class="text-xs text-gray-500 font-medium">
                                    Ordre {{ $member->order }}
                                </div> -->
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <!-- Empty State -->
            <div class="text-center py-16">
                <div class="inline-flex items-center justify-center w-20 h-20 bg-gray-100 rounded-full mb-6">
                    <i class="fa-solid fa-users text-3xl text-gray-400"></i>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 mb-4">
                    Notre équipe est en construction
                </h3>
                <p class="text-gray-600 max-w-md mx-auto mb-8">
                    Nous sommes en train de constituer notre équipe dirigeante. Revenez bientôt pour découvrir les professionnels qui rejoindront l'ESPC TOGO.
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="{{ route('about') }}" 
                       class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition">
                        <i class="fa-solid fa-info-circle mr-2"></i>
                        En savoir plus
                    </a>
                    <a href="{{ route('contact') }}" 
                       class="bg-gray-600 text-white px-6 py-3 rounded-lg hover:bg-gray-700 transition">
                        <i class="fa-solid fa-envelope mr-2"></i>
                        Nous contacter
                    </a>
                </div>
            </div>
        @endif

        <!-- Call to Action -->
        <div class="mt-16 text-center">
            <div class="bg-gradient-to-r from-blue-600 to-indigo-600 rounded-xl p-8 max-w-4xl mx-auto">
                <h3 class="text-2xl font-bold text-white mb-4">
                    Rejoignez Notre Équipe
                </h3>
                <p class="text-blue-100 mb-8 max-w-2xl mx-auto">
                    Vous êtes un professionnel passionné par l'éducation et souhaitez contribuer à notre mission ?
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="{{ route('contact') }}" 
                       class="bg-white text-blue-600 px-6 py-3 rounded-lg hover:bg-gray-50 transition font-medium">
                        <i class="fa-solid fa-envelope mr-2"></i>
                        Nous Contacter
                    </a>
                    <a href="{{ route('admissions') }}" 
                       class="bg-transparent border-2 border-white text-white px-6 py-3 rounded-lg hover:bg-white hover:text-blue-600 transition font-medium">
                        <i class="fa-solid fa-user-plus mr-2"></i>
                        Carrières
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
function toggleBio(index) {
    const bioElement = document.getElementById(`bio-${index}`);
    if (bioElement) {
        bioElement.classList.toggle('hidden');
    }
}
</script>
@endsection
