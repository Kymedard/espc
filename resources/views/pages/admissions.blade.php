@extends('layouts.app')

@section('title', 'Admissions - ESPC TOGO')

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
                        <li class="text-white">Admissions</li>
                    </ol>
                </nav>
                <h1 class="text-5xl md:text-6xl font-black text-white mb-6 leading-tight">
                    Votre avenir commence ici
                </h1>
                <p class="text-xl text-blue-100 mb-10 leading-relaxed max-w-2xl">
                    Rejoignez une communauté d'excellence. Notre processus d'admission est conçu pour identifier les talents de demain et vous accompagner dans votre réussite.
                </p>
                <div class="flex flex-wrap gap-4">
                    <a href="#admission-form" class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-4 rounded-full font-bold transition shadow-lg shadow-blue-900/20">Postuler en ligne</a>
                    <a href="#processus" class="bg-white/10 hover:bg-white/20 backdrop-blur text-white border border-white/30 px-8 py-4 rounded-full font-bold transition">Découvrir le processus</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Admission Process -->
    <section id="processus" class="py-24 bg-white overflow-hidden">
        <div class="container mx-auto px-4">
            <div class="text-center max-w-3xl mx-auto mb-20">
                <span class="inline-block px-4 py-2 bg-blue-100 text-blue-700 rounded-full text-xs font-black uppercase tracking-widest mb-4">Parcours d'admission</span>
                <h2 class="text-4xl font-black text-gray-900 mb-6">Un processus simple et transparent</h2>
                <p class="text-gray-500 text-lg">Suivez ces 4 étapes pour intégrer l'Ecole Supérieure des Ponts et Chaussées.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 relative">
                <!-- Connector Line (Desktop) -->
                <div class="hidden md:block absolute top-12 left-0 w-full h-0.5 bg-gray-100 -z-0"></div>

                <!-- Step 1 -->
                <div class="relative group">
                    <div class="w-24 h-24 bg-white border-4 border-blue-600 rounded-3xl flex items-center justify-center mx-auto mb-8 text-3xl font-black text-blue-600 shadow-xl group-hover:bg-blue-600 group-hover:text-white transition duration-500 z-10 relative">1</div>
                    <div class="text-center">
                        <h3 class="text-xl font-black text-gray-900 mb-4">Candidature</h3>
                        <p class="text-gray-500 text-sm leading-relaxed">Remplissez le formulaire en ligne et téléchargez vos documents justificatifs.</p>
                    </div>
                </div>

                <!-- Step 2 -->
                <div class="relative group">
                    <div class="w-24 h-24 bg-white border-4 border-blue-600 rounded-3xl flex items-center justify-center mx-auto mb-8 text-3xl font-black text-blue-600 shadow-xl group-hover:bg-blue-600 group-hover:text-white transition duration-500 z-10 relative">2</div>
                    <div class="text-center">
                        <h3 class="text-xl font-black text-gray-900 mb-4">Étude de Dossier</h3>
                        <p class="text-gray-500 text-sm leading-relaxed">Notre commission académique examine votre parcours et vos motivations.</p>
                    </div>
                </div>

                <!-- Step 3 -->
                <div class="relative group">
                    <div class="w-24 h-24 bg-white border-4 border-blue-600 rounded-3xl flex items-center justify-center mx-auto mb-8 text-3xl font-black text-blue-600 shadow-xl group-hover:bg-blue-600 group-hover:text-white transition duration-500 z-10 relative">3</div>
                    <div class="text-center">
                        <h3 class="text-xl font-black text-gray-900 mb-4">Entretien</h3>
                        <p class="text-gray-500 text-sm leading-relaxed">Un échange personnalisé pour valider votre projet professionnel.</p>
                    </div>
                </div>

                <!-- Step 4 -->
                <div class="relative group">
                    <div class="w-24 h-24 bg-blue-600 border-4 border-blue-600 rounded-3xl flex items-center justify-center mx-auto mb-8 text-3xl font-black text-white shadow-xl z-10 relative">
                        <i class="fa-solid fa-check"></i>
                    </div>
                    <div class="text-center">
                        <h3 class="text-xl font-black text-gray-900 mb-4">Admission</h3>
                        <p class="text-gray-500 text-sm leading-relaxed">Recevez votre lettre d'admission et finalisez votre inscription.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Content Section (Split Form & Info) -->
    <section id="admission-form" class="py-24 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="max-w-6xl mx-auto bg-white rounded-[40px] shadow-2xl overflow-hidden border border-gray-100">
                <div class="grid grid-cols-1 lg:grid-cols-5">
                    <!-- Sidebar Info -->
                    <div class="lg:col-span-2 bg-blue-700 p-12 md:p-16 text-white relative overflow-hidden">
                        <div class="absolute top-0 right-0 w-64 h-64 bg-white/10 rounded-full -mr-32 -mt-32"></div>
                        
                        <div class="relative z-10">
                            <h2 class="text-4xl font-black mb-8 leading-tight">Prêt à nous rejoindre ?</h2>
                            <p class="text-blue-100 text-lg mb-12">Remplissez ce formulaire pour initier votre demande d'admission. Un conseiller vous contactera sous 48h.</p>
                            
                            <div class="space-y-8">
                                <div class="flex items-start gap-5">
                                    <div class="w-12 h-12 rounded-2xl bg-white/10 flex items-center justify-center flex-shrink-0">
                                        <i class="fa-solid fa-file-shield text-xl"></i>
                                    </div>
                                    <div>
                                        <h4 class="font-bold text-lg mb-1">Dossier sécurisé</h4>
                                        <p class="text-blue-200 text-sm">Vos données sont protégées et traitées avec confidentialité.</p>
                                    </div>
                                </div>
                                <div class="flex items-start gap-5">
                                    <div class="w-12 h-12 rounded-2xl bg-white/10 flex items-center justify-center flex-shrink-0">
                                        <i class="fa-solid fa-bolt text-xl"></i>
                                    </div>
                                    <div>
                                        <h4 class="font-bold text-lg mb-1">Réponse rapide</h4>
                                        <p class="text-blue-200 text-sm">Une première réponse sous 2 jours ouvrés après soumission.</p>
                                    </div>
                                </div>
                                <div class="flex items-start gap-5">
                                    <div class="w-12 h-12 rounded-2xl bg-white/10 flex items-center justify-center flex-shrink-0">
                                        <i class="fa-solid fa-headset text-xl"></i>
                                    </div>
                                    <div>
                                        <h4 class="font-bold text-lg mb-1">Accompagnement</h4>
                                        <p class="text-blue-200 text-sm">Une équipe dédiée pour vous aider dans vos démarches.</p>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-16 pt-8 border-t border-white/20">
                                <div class="text-sm font-bold uppercase tracking-widest text-blue-300 mb-4">Documents requis :</div>
                                <ul class="space-y-3 text-sm">
                                    <li class="flex items-center gap-3"><i class="fa-solid fa-circle-check text-blue-400"></i> Copie de la CNI / Passeport</li>
                                    <li class="flex items-center gap-3"><i class="fa-solid fa-circle-check text-blue-400"></i> Dernier diplôme obtenu</li>
                                    <li class="flex items-center gap-3"><i class="fa-solid fa-circle-check text-blue-400"></i> Relevés de notes</li>
                                    <li class="flex items-center gap-3"><i class="fa-solid fa-circle-check text-blue-400"></i> Photo d'identité</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- Form -->
                    <div class="lg:col-span-3 p-12 md:p-16">
                        @if(session('success'))
                        <div class="bg-green-50 border-l-4 border-green-500 p-6 rounded-2xl mb-8">
                            <div class="flex items-center">
                                <i class="fa-solid fa-circle-check text-green-500 text-2xl mr-4"></i>
                                <div>
                                    <p class="text-green-800 font-bold">Candidature envoyée !</p>
                                    <p class="text-green-700 text-sm">Merci pour votre intérêt. Nous reviendrons vers vous très prochainement.</p>
                                </div>
                            </div>
                        </div>
                        @endif

                        <form action="{{ route('admissions.submit') }}" method="POST" class="space-y-8">
                            @csrf
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                                <div class="space-y-2">
                                    <label class="text-sm font-black text-gray-700 uppercase tracking-wider">Nom Complet</label>
                                    <input type="text" name="full_name" required class="w-full px-6 py-4 bg-gray-50 border border-gray-100 rounded-2xl focus:ring-2 focus:ring-blue-500 focus:bg-white outline-none transition" placeholder="Ex: Jean Dupont">
                                </div>
                                <div class="space-y-2">
                                    <label class="text-sm font-black text-gray-700 uppercase tracking-wider">Adresse Email</label>
                                    <input type="email" name="email" required class="w-full px-6 py-4 bg-gray-50 border border-gray-100 rounded-2xl focus:ring-2 focus:ring-blue-500 focus:bg-white outline-none transition" placeholder="jean@exemple.com">
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                                <div class="space-y-2">
                                    <label class="text-sm font-black text-gray-700 uppercase tracking-wider">Téléphone</label>
                                    <input type="tel" name="phone" required class="w-full px-6 py-4 bg-gray-50 border border-gray-100 rounded-2xl focus:ring-2 focus:ring-blue-500 focus:bg-white outline-none transition" placeholder="+228 00 00 00 00">
                                </div>
                                <div class="space-y-2">
                                    <label class="text-sm font-black text-gray-700 uppercase tracking-wider">Niveau actuel</label>
                                    <select name="current_level" required class="w-full px-6 py-4 bg-gray-50 border border-gray-100 rounded-2xl focus:ring-2 focus:ring-blue-500 focus:bg-white outline-none transition appearance-none">
                                        <option value="">Sélectionnez votre niveau</option>
                                        <option value="bac">Baccalauréat</option>
                                        <option value="licence1">Licence 1</option>
                                        <option value="licence2">Licence 2</option>
                                        <option value="licence3">Licence 3 / Bachelor</option>
                                        <option value="master">Master</option>
                                    </select>
                                </div>
                            </div>

                            <div class="space-y-2">
                                <label class="text-sm font-black text-gray-700 uppercase tracking-wider">Filière souhaitée</label>
                                <select name="target_formation" required class="w-full px-6 py-4 bg-gray-50 border border-gray-100 rounded-2xl focus:ring-2 focus:ring-blue-500 focus:bg-white outline-none transition appearance-none">
                                    <option value="">Choisissez un programme</option>
                                    <option value="GC">Génie Civil</option>
                                    <option value="GEO">Géomètre Topographe</option>
                                    <option value="ARCH">Architecture</option>
                                    <option value="MINE">Mines et Géologie</option>
                                </select>
                            </div>

                            <div class="space-y-2">
                                <label class="text-sm font-black text-gray-700 uppercase tracking-wider">Message ou Motivation (Optionnel)</label>
                                <textarea name="message" rows="4" class="w-full px-6 py-4 bg-gray-50 border border-gray-100 rounded-2xl focus:ring-2 focus:ring-blue-500 focus:bg-white outline-none transition" placeholder="Dites-nous en plus sur votre projet..."></textarea>
                            </div>

                            <div class="pt-4">
                                <button type="submit" class="w-full bg-blue-600 text-white py-5 rounded-2xl font-black text-lg hover:bg-blue-700 shadow-xl shadow-blue-600/20 transition-all transform hover:-translate-y-1">
                                    Envoyer ma Candidature
                                    <i class="fa-solid fa-paper-plane ml-3"></i>
                                </button>
                                <p class="text-center text-gray-400 text-xs mt-6">
                                    En soumettant ce formulaire, vous acceptez d'être recontacté par nos services.
                                </p>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="py-24 bg-white">
        <div class="container mx-auto px-4 max-w-4xl">
            <div class="text-center mb-16">
                <span class="inline-block px-4 py-2 bg-blue-100 text-blue-700 rounded-full text-xs font-black uppercase tracking-widest mb-4">Aide & Support</span>
                <h2 class="text-4xl font-black text-gray-900 mb-6">Questions Fréquentes</h2>
            </div>

            <div class="space-y-4" x-data="{ selected: null }">
                <!-- Q1 -->
                <div class="border border-gray-100 rounded-3xl overflow-hidden transition-all duration-300" :class="selected === 1 ? 'shadow-xl ring-1 ring-blue-500' : 'bg-gray-50'">
                    <button @click="selected !== 1 ? selected = 1 : selected = null" class="flex justify-between items-center w-full p-8 text-left">
                        <span class="font-bold text-lg text-gray-900">Quels sont les frais de dossier ?</span>
                        <div class="w-10 h-10 rounded-full bg-white flex items-center justify-center shadow-sm text-blue-600 transition-transform" :class="selected === 1 ? 'rotate-180' : ''">
                            <i class="fa-solid fa-chevron-down"></i>
                        </div>
                    </button>
                    <div x-show="selected === 1" x-collapse x-cloak>
                        <div class="px-8 pb-8 text-gray-500 leading-relaxed">
                            L'étude de dossier est entièrement gratuite à l'ESPC TOGO. Des frais d'inscription administrative ne sont dus qu'en cas d'admission définitive et lors de la finalisation de votre inscription sur le campus.
                        </div>
                    </div>
                </div>

                <!-- Q2 -->
                <div class="border border-gray-100 rounded-3xl overflow-hidden transition-all duration-300" :class="selected === 2 ? 'shadow-xl ring-1 ring-blue-500' : 'bg-gray-50'">
                    <button @click="selected !== 2 ? selected = 2 : selected = null" class="flex justify-between items-center w-full p-8 text-left">
                        <span class="font-bold text-lg text-gray-900">Puis-je m'inscrire en cours d'année ?</span>
                        <div class="w-10 h-10 rounded-full bg-white flex items-center justify-center shadow-sm text-blue-600 transition-transform" :class="selected === 2 ? 'rotate-180' : ''">
                            <i class="fa-solid fa-chevron-down"></i>
                        </div>
                    </button>
                    <div x-show="selected === 2" x-collapse x-cloak>
                        <div class="px-8 pb-8 text-gray-500 leading-relaxed">
                            Nous avons deux rentrées principales : Septembre et Janvier. Cependant, pour certaines filières spécifiques ou des formations continues, des admissions exceptionnelles peuvent être étudiées au cas par cas.
                        </div>
                    </div>
                </div>

                <!-- Q3 -->
                <div class="border border-gray-100 rounded-3xl overflow-hidden transition-all duration-300" :class="selected === 3 ? 'shadow-xl ring-1 ring-blue-500' : 'bg-gray-50'">
                    <button @click="selected !== 3 ? selected = 3 : selected = null" class="flex justify-between items-center w-full p-8 text-left">
                        <span class="font-bold text-lg text-gray-900">Quelles sont les modalités de paiement ?</span>
                        <div class="w-10 h-10 rounded-full bg-white flex items-center justify-center shadow-sm text-blue-600 transition-transform" :class="selected === 3 ? 'rotate-180' : ''">
                            <i class="fa-solid fa-chevron-down"></i>
                        </div>
                    </button>
                    <div x-show="selected === 3" x-collapse x-cloak>
                        <div class="px-8 pb-8 text-gray-500 leading-relaxed">
                            L'école propose des facilités de paiement avec un échelonnement possible sur l'année académique. Nous acceptons les virements bancaires, les chèques et les paiements mobiles (T-Money / Flooz).
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section class="py-24">
        <div class="container mx-auto px-4">
            <div class="bg-gray-900 rounded-[40px] p-12 md:p-20 text-center relative overflow-hidden">
                <div class="absolute top-0 right-0 w-64 h-64 bg-blue-600/20 rounded-full -mr-32 -mt-32"></div>
                
                <div class="relative z-10 max-w-3xl mx-auto">
                    <h2 class="text-4xl md:text-5xl font-black text-white mb-8">Besoin d'aide pour votre dossier ?</h2>
                    <p class="text-xl text-gray-400 mb-12">Nos conseillers d'orientation sont là pour répondre à toutes vos questions et vous guider.</p>
                    <div class="flex flex-col sm:flex-row gap-4 justify-center">
                        <a href="tel:+22800000000" class="bg-white text-gray-900 px-10 py-5 rounded-2xl font-black text-lg hover:bg-gray-100 transition shadow-xl">Appeler le service admission</a>
                        <a href="{{ route('contact') }}" class="bg-white/10 text-white border border-white/20 px-10 py-5 rounded-2xl font-black text-lg hover:bg-white/20 transition">Nous écrire</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
