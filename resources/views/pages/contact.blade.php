@extends('layouts.app')

@section('title', 'Contact - ESPC TOGO')

@section('content')
    <!-- Hero Section -->
    <section class="relative bg-blue-900 py-24 overflow-hidden">
        <div class="absolute inset-0 z-0 opacity-20">
            <img src="https://images.unsplash.com/photo-1423666639041-f56000c27a9a?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80" alt="Background" class="w-full h-full object-cover">
        </div>
        <div class="absolute inset-0 bg-gradient-to-r from-blue-900 via-blue-900/80 to-transparent z-10"></div>
        
        <div class="container mx-auto px-4 relative z-20">
            <div class="max-w-3xl">
                <nav class="flex mb-8 text-blue-200 text-sm font-medium uppercase tracking-wider" aria-label="Breadcrumb">
                    <ol class="inline-flex items-center space-x-1 md:space-x-3">
                        <li><a href="{{ route('home') }}" class="hover:text-white transition">Accueil</a></li>
                        <li><span class="mx-2">/</span></li>
                        <li class="text-white">Contact</li>
                    </ol>
                </nav>
                <h1 class="text-5xl md:text-6xl font-black text-white mb-6 leading-tight">
                    Restons en contact
                </h1>
                <p class="text-xl text-blue-100 mb-10 leading-relaxed max-w-2xl">
                    Une question ? Un projet ? Notre équipe est à votre écoute pour vous accompagner dans vos démarches et répondre à toutes vos interrogations.
                </p>
            </div>
        </div>
    </section>

    <!-- Contact Info Cards -->
    <section class="py-24 bg-white">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 -mt-32 relative z-30">
                <!-- Phone -->
                <div class="bg-white p-10 rounded-[32px] shadow-xl border border-gray-50 group hover:-translate-y-2 transition duration-500">
                    <div class="w-16 h-16 bg-blue-50 rounded-2xl flex items-center justify-center text-blue-600 text-2xl mb-8 group-hover:bg-blue-600 group-hover:text-white transition duration-500">
                        <i class="fa-solid fa-phone-volume"></i>
                    </div>
                    <h3 class="text-2xl font-black text-gray-900 mb-4">Téléphone</h3>
                    <p class="text-gray-500 mb-6">Appelez-nous pour une assistance immédiate.</p>
                    <div class="space-y-2">
                        <a href="tel:+22812345678" class="block text-lg font-bold text-blue-600 hover:text-blue-700 transition">+228 12 34 56 78</a>
                        <a href="tel:+22887654321" class="block text-lg font-bold text-blue-600 hover:text-blue-700 transition">+228 87 65 43 21</a>
                    </div>
                </div>

                <!-- Email -->
                <div class="bg-white p-10 rounded-[32px] shadow-xl border border-gray-50 group hover:-translate-y-2 transition duration-500">
                    <div class="w-16 h-16 bg-green-50 rounded-2xl flex items-center justify-center text-green-600 text-2xl mb-8 group-hover:bg-green-600 group-hover:text-white transition duration-500">
                        <i class="fa-solid fa-envelope-open-text"></i>
                    </div>
                    <h3 class="text-2xl font-black text-gray-900 mb-4">Email</h3>
                    <p class="text-gray-500 mb-6">Envoyez-nous vos questions par courrier électronique.</p>
                    <div class="space-y-2">
                        <a href="mailto:contact@espctogo.com" class="block text-lg font-bold text-green-600 hover:text-green-700 transition">contact@espctogo.com</a>
                        <a href="mailto:admission@espctogo.com" class="block text-lg font-bold text-green-600 hover:text-green-700 transition">admission@espctogo.com</a>
                    </div>
                </div>

                <!-- Address -->
                <div class="bg-white p-10 rounded-[32px] shadow-xl border border-gray-50 group hover:-translate-y-2 transition duration-500">
                    <div class="w-16 h-16 bg-orange-50 rounded-2xl flex items-center justify-center text-orange-600 text-2xl mb-8 group-hover:bg-orange-600 group-hover:text-white transition duration-500">
                        <i class="fa-solid fa-location-dot"></i>
                    </div>
                    <h3 class="text-2xl font-black text-gray-900 mb-4">Localisation</h3>
                    <p class="text-gray-500 mb-6">Venez nous rendre visite sur notre campus.</p>
                    <address class="not-italic text-lg font-bold text-gray-900 leading-relaxed">
                        <strong>École Supérieure des Ponts et Chaussées (ESPC)</strong><br>
                        1555 Boulevard du Sio<br>
                        Hédzranawoé, Lomé<br>
                        Quartier Administratif<br>
                        Lomé, TOGO
                    </address>
                </div>
            </div>

            <!-- Contact Form & Map -->
            <div class="mt-32 grid grid-cols-1 lg:grid-cols-2 gap-20">
                <!-- Form -->
                <div>
                    <span class="inline-block px-4 py-2 bg-blue-100 text-blue-700 rounded-full text-xs font-black uppercase tracking-widest mb-6">Contactez-nous</span>
                    <h2 class="text-4xl font-black text-gray-900 mb-8">Envoyez-nous un message</h2>
                    
                    @if(session('success'))
                    <div class="bg-green-50 border-l-4 border-green-500 p-6 rounded-2xl mb-8">
                        <div class="flex items-center">
                            <i class="fa-solid fa-circle-check text-green-500 text-2xl mr-4"></i>
                            <div>
                                <p class="text-green-800 font-bold">Message envoyé !</p>
                                <p class="text-green-700 text-sm">{{ session('success') }}</p>
                            </div>
                        </div>
                    </div>
                    @endif
                    
                    <form action="{{ route('contact.submit') }}" method="POST" class="space-y-6">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <label class="text-sm font-black text-gray-700 uppercase tracking-wider">Nom Complet</label>
                                <input type="text" name="name" required class="w-full px-6 py-4 bg-gray-50 border border-gray-100 rounded-2xl focus:ring-2 focus:ring-blue-500 focus:bg-white outline-none transition" placeholder="Votre nom">
                            </div>
                            <div class="space-y-2">
                                <label class="text-sm font-black text-gray-700 uppercase tracking-wider">Email</label>
                                <input type="email" name="email" required class="w-full px-6 py-4 bg-gray-50 border border-gray-100 rounded-2xl focus:ring-2 focus:ring-blue-500 focus:bg-white outline-none transition" placeholder="votre@email.com">
                            </div>
                        </div>

                        <div class="space-y-2">
                            <label class="text-sm font-black text-gray-700 uppercase tracking-wider">Sujet</label>
                            <input type="text" name="subject" required class="w-full px-6 py-4 bg-gray-50 border border-gray-100 rounded-2xl focus:ring-2 focus:ring-blue-500 focus:bg-white outline-none transition" placeholder="Comment pouvons-nous vous aider ?">
                        </div>

                        <div class="space-y-2">
                            <label class="text-sm font-black text-gray-700 uppercase tracking-wider">Message</label>
                            <textarea name="message" rows="6" required class="w-full px-6 py-4 bg-gray-50 border border-gray-100 rounded-2xl focus:ring-2 focus:ring-blue-500 focus:bg-white outline-none transition" placeholder="Détaillez votre demande ici..."></textarea>
                        </div>

                        <button type="submit" class="bg-blue-600 text-white px-10 py-5 rounded-2xl font-black text-lg hover:bg-blue-700 shadow-xl shadow-blue-600/20 transition-all transform hover:-translate-y-1 inline-flex items-center">
                            Envoyer le message
                            <i class="fa-solid fa-paper-plane ml-3"></i>
                        </button>
                    </form>
                </div>

                <!-- Map & Socials -->
                <div class="flex flex-col h-full">
                    <div class="flex-grow rounded-[40px] overflow-hidden shadow-2xl border-8 border-white min-h-[400px] relative group">
                        <!-- Placeholder for Map -->
                        <iframe 
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.746654575!2d1.2185!3d6.1319!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x1023e1c0d0000001%3A0x0!2zNsKwMDcnNTQuOCJOIDHCsDEzJzA2LjYiRQ!5e0!3m2!1sfr!2stg!4v1650000000000!5m2!1sfr!2stg" 
                            width="100%" 
                            height="100%" 
                            style="border:0;" 
                            allowfullscreen="" 
                            loading="lazy" 
                            referrerpolicy="no-referrer-when-downgrade"
                            class="absolute inset-0 grayscale group-hover:grayscale-0 transition duration-700"
                        ></iframe>
                    </div>
                    
                    <div class="mt-12">
                        <h4 class="text-xl font-black text-gray-900 mb-6">Suivez-nous sur les réseaux</h4>
                        <div class="flex gap-4">
                            <a href="#" class="w-14 h-14 rounded-2xl bg-blue-600 text-white flex items-center justify-center text-xl hover:scale-110 hover:shadow-lg transition duration-300">
                                <i class="fa-brands fa-facebook-f"></i>
                            </a>
                            <a href="#" class="w-14 h-14 rounded-2xl bg-blue-400 text-white flex items-center justify-center text-xl hover:scale-110 hover:shadow-lg transition duration-300">
                                <i class="fa-brands fa-twitter"></i>
                            </a>
                            <a href="#" class="w-14 h-14 rounded-2xl bg-pink-600 text-white flex items-center justify-center text-xl hover:scale-110 hover:shadow-lg transition duration-300">
                                <i class="fa-brands fa-instagram"></i>
                            </a>
                            <a href="#" class="w-14 h-14 rounded-2xl bg-blue-800 text-white flex items-center justify-center text-xl hover:scale-110 hover:shadow-lg transition duration-300">
                                <i class="fa-brands fa-linkedin-in"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Other Sites -->
    <section class="py-24 bg-white">
        <div class="container mx-auto px-4">
            <div class="max-w-4xl mx-auto">
                <h2 class="text-3xl font-black text-gray-900 mb-12 text-center">Nos autres campus</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <!-- Lomé Campus -->
                    <div class="bg-gradient-to-br from-blue-50 to-blue-100 p-8 rounded-3xl border border-blue-100">
                        <div class="w-16 h-16 bg-blue-600 rounded-2xl flex items-center justify-center text-white text-2xl mb-6">
                            <i class="fa-solid fa-building-columns"></i>
                        </div>
                        <h3 class="text-2xl font-black text-gray-900 mb-4">Campus de Lomé</h3>
                        <p class="text-gray-600 mb-6 leading-relaxed">Siège social et campus principal avec toutes les installations modernes.</p>
                        <div class="space-y-3">
                            <div class="flex items-center text-gray-700">
                                <i class="fa-solid fa-location-dot w-5 text-blue-600 mr-3"></i>
                                <span class="font-medium">1555 Boulevard du Sio, Hédzranawoé</span>
                            </div>
                            <div class="flex items-center text-gray-700">
                                <i class="fa-solid fa-phone w-5 text-blue-600 mr-3"></i>
                                <span class="font-medium">+228 12 34 56 78</span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Agoè-Nyivé Campus -->
                    <div class="bg-gradient-to-br from-green-50 to-green-100 p-8 rounded-3xl border border-green-100">
                        <div class="w-16 h-16 bg-green-600 rounded-2xl flex items-center justify-center text-white text-2xl mb-6">
                            <i class="fa-solid fa-graduation-cap"></i>
                        </div>
                        <h3 class="text-2xl font-black text-gray-900 mb-4">Extension Agoè-Nyivé</h3>
                        <p class="text-gray-600 mb-6 leading-relaxed">Centre de formation spécialisé pour faciliter l'accès aux étudiants du nord.</p>
                        <div class="space-y-3">
                            <div class="flex items-center text-gray-700">
                                <i class="fa-solid fa-location-dot w-5 text-green-600 mr-3"></i>
                                <span class="font-medium">Agoè-Nyivé, Togo</span>
                            </div>
                            <div class="flex items-center text-gray-700">
                                <i class="fa-solid fa-phone w-5 text-green-600 mr-3"></i>
                                <span class="font-medium">+228 90 12 34 56</span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Kara Campus -->
                    <div class="bg-gradient-to-br from-orange-50 to-orange-100 p-8 rounded-3xl border border-orange-100">
                        <div class="w-16 h-16 bg-orange-600 rounded-2xl flex items-center justify-center text-white text-2xl mb-6">
                            <i class="fa-solid fa-school"></i>
                        </div>
                        <h3 class="text-2xl font-black text-gray-900 mb-4">Extension Kara</h3>
                        <p class="text-gray-600 mb-6 leading-relaxed">Antenne régionale pour desservir les étudiants de la région centrale.</p>
                        <div class="space-y-3">
                            <div class="flex items-center text-gray-700">
                                <i class="fa-solid fa-location-dot w-5 text-orange-600 mr-3"></i>
                                <span class="font-medium">Kara, Togo</span>
                            </div>
                            <div class="flex items-center text-gray-700">
                                <i class="fa-solid fa-phone w-5 text-orange-600 mr-3"></i>
                                <span class="font-medium">+228 70 98 76 54</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Preview -->
    <section class="py-24 bg-gray-50">
        <div class="container mx-auto px-4 text-center">
            <h2 class="text-3xl font-black text-gray-900 mb-8">Vous avez d'autres questions ?</h2>
            <p class="text-gray-500 mb-12 max-w-2xl mx-auto text-lg">Consultez notre foire aux questions pour obtenir des réponses rapides aux interrogations les plus fréquentes sur les admissions et la vie étudiante.</p>
            <a href="{{ route('admissions') }}#faq" class="inline-block bg-white text-blue-600 border-2 border-blue-600 px-10 py-5 rounded-2xl font-black text-lg hover:bg-blue-600 hover:text-white transition duration-300">Voir la FAQ</a>
        </div>
    </section>
@endsection
