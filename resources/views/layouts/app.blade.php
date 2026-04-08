<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Mon Site Scolaire')</title>
    
    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Alpine JS -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="antialiased bg-gray-50 flex flex-col min-h-screen">

    <!-- Navbar -->
    <header x-data="{ open: false }" class="bg-white shadow-md sticky top-0 z-50">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20 items-center">
                <!-- Logo -->
                <div class="flex-shrink-0 flex items-center">
                    <a href="{{ route('home') }}" class="text-2xl font-bold text-blue-800">
                        <img src="../storage\app\public\logo:téléchargement.png" alt="logo">
                    </a>
                </div>
 
                <!-- Desktop Menu -->
                <nav class="hidden md:flex space-x-6">
                    <a href="{{ route('home') }}" class="text-gray-700 hover:text-blue-600 font-medium transition">Accueil</a>
                    <a href="{{ route('about') }}" class="text-gray-700 hover:text-blue-600 font-medium transition">À propos</a>
                    <a href="{{ route('formations') }}" class="text-gray-700 hover:text-blue-600 font-medium transition">Formations</a>
                    <a href="{{ route('admissions') }}" class="text-gray-700 hover:text-blue-600 font-medium transition">Admissions</a>
                    <a href="{{ route('vie-academique') }}" class="text-gray-700 hover:text-blue-600 font-medium transition">Vie Académique</a>
                    <a href="{{ route('partenaires') }}" class="text-gray-700 hover:text-blue-600 font-medium transition">Partenaires</a>
                    <a href="{{ route('team') }}" class="text-gray-700 hover:text-blue-600 font-medium transition">Notre Équipe</a>
                    <a href="{{ route('blog') }}" class="text-gray-700 hover:text-blue-600 font-medium transition">Actualités</a>
                    <a href="{{ route('contact') }}" class="text-gray-700 hover:text-blue-600 font-medium transition">Contact</a>
                </nav>

                <!-- Social Links & Mobile Menu -->
                <div class="flex items-center space-x-4">
                    <!-- Social Links -->
                    <div class="hidden lg:flex items-center space-x-3">
                        <a href="https://facebook.com/espc-togo" target="_blank" class="text-gray-600 hover:text-blue-600 transition-colors" title="Facebook">
                            <i class="fab fa-facebook-f text-lg"></i>
                        </a>
                        <a href="https://linkedin.com/company/espc-togo" target="_blank" class="text-gray-600 hover:text-blue-700 transition-colors" title="LinkedIn">
                            <i class="fab fa-linkedin-in text-lg"></i>
                        </a>
                        <a href="https://instagram.com/espc-togo" target="_blank" class="text-gray-600 hover:text-pink-600 transition-colors" title="Instagram">
                            <i class="fab fa-instagram text-lg"></i>
                        </a>
                        <a href="https://tiktok.com/@espc-togo" target="_blank" class="text-gray-600 hover:text-black transition-colors" title="TikTok">
                            <i class="fab fa-tiktok text-lg"></i>
                        </a>
                    </div>
                    
                    <!-- Mobile menu button -->
                    <div class="md:hidden">
                        <button @click="open = !open" class="text-gray-700 focus:outline-none">
                            <i class="fa-solid fa-bars text-2xl" x-show="!open"></i>
                            <i class="fa-solid fa-xmark text-2xl" x-show="open"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div x-show="open" 
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 -translate-y-4"
             x-transition:enter-end="opacity-100 translate-y-0"
             class="md:hidden bg-white border-t">
            <div class="px-4 py-3 space-y-1">
                <a href="{{ route('home') }}" class="block px-3 py-2 text-gray-700 hover:bg-blue-50 hover:text-blue-600 rounded-md">Accueil</a>
                <a href="{{ route('about') }}" class="block px-3 py-2 text-gray-700 hover:bg-blue-50 hover:text-blue-600 rounded-md">À propos</a>
                <a href="{{ route('formations') }}" class="block px-3 py-2 text-gray-700 hover:bg-blue-50 hover:text-blue-600 rounded-md">Formations</a>
                <a href="{{ route('admissions') }}" class="block px-3 py-2 text-gray-700 hover:bg-blue-50 hover:text-blue-600 rounded-md">Admissions</a>
                <a href="{{ route('vie-academique') }}" class="block px-3 py-2 text-gray-700 hover:bg-blue-50 hover:text-blue-600 rounded-md">Vie Académique</a>
                <a href="{{ route('partenaires') }}" class="block px-3 py-2 text-gray-700 hover:bg-blue-50 hover:text-blue-600 rounded-md">Partenaires</a>
                <a href="{{ route('team') }}" class="block px-3 py-2 text-gray-700 hover:bg-blue-50 hover:text-blue-600 rounded-md">Notre Équipe</a>
                <a href="{{ route('blog') }}" class="block px-3 py-2 text-gray-700 hover:bg-blue-50 hover:text-blue-600 rounded-md">Actualités</a>
                <a href="{{ route('contact') }}" class="block px-3 py-2 text-gray-700 hover:bg-blue-50 hover:text-blue-600 rounded-md">Contact</a>
                
                <!-- Mobile Social Links -->
                <div class="pt-4 border-t border-gray-200">
                    <p class="text-sm text-gray-600 mb-3">Suivez-nous sur les réseaux sociaux</p>
                    <div class="flex space-x-4">
                        <a href="https://facebook.com/espc-togo" target="_blank" class="text-gray-600 hover:text-blue-600 transition-colors" title="Facebook">
                            <i class="fab fa-facebook-f text-xl"></i>
                        </a>
                        <a href="https://linkedin.com/company/espc-togo" target="_blank" class="text-gray-600 hover:text-blue-700 transition-colors" title="LinkedIn">
                            <i class="fab fa-linkedin-in text-xl"></i>
                        </a>
                        <a href="https://instagram.com/espc-togo" target="_blank" class="text-gray-600 hover:text-pink-600 transition-colors" title="Instagram">
                            <i class="fab fa-instagram text-xl"></i>
                        </a>
                        <a href="https://tiktok.com/@espc-togo" target="_blank" class="text-gray-600 hover:text-black transition-colors" title="TikTok">
                            <i class="fab fa-tiktok text-xl"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white pt-16 pb-8">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <!-- About -->
                <div class="space-y-4">
                    <h3 class="text-2xl font-bold text-blue-400">ESPC TOGO</h3>
                    <p class="text-gray-400 text-sm">
                        L’École Supérieure des Ponts et Chaussées du Togo (ESPC TOGO) est un établissement d’enseignement supérieur dédié à la formation de professionnels qualifiés dans les domaines techniques, scientifiques et de gestion.
                    </p>
                    <div class="space-y-3">
                        <p class="text-sm text-gray-300 font-semibold">Suivez-nous</p>
                        <div class="flex space-x-3">
                            <a href="https://facebook.com/espc-togo" target="_blank" class="w-10 h-10 bg-gray-800 hover:bg-blue-600 rounded-lg flex items-center justify-center text-gray-400 hover:text-white transition-all" title="Facebook">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                            <a href="https://linkedin.com/company/espc-togo" target="_blank" class="w-10 h-10 bg-gray-800 hover:bg-blue-700 rounded-lg flex items-center justify-center text-gray-400 hover:text-white transition-all" title="LinkedIn">
                                <i class="fab fa-linkedin-in"></i>
                            </a>
                            <a href="https://instagram.com/espc-togo" target="_blank" class="w-10 h-10 bg-gray-800 hover:bg-pink-600 rounded-lg flex items-center justify-center text-gray-400 hover:text-white transition-all" title="Instagram">
                                <i class="fab fa-instagram"></i>
                            </a>
                            <a href="https://tiktok.com/@espc-togo" target="_blank" class="w-10 h-10 bg-gray-800 hover:bg-black rounded-lg flex items-center justify-center text-gray-400 hover:text-white transition-all" title="TikTok">
                                <i class="fab fa-tiktok"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Links -->
                <div>
                    <h4 class="text-lg font-semibold mb-4">Liens Rapides</h4>
                    <ul class="space-y-2 text-sm text-gray-400">
                        <li><a href="{{ route('home') }}" class="hover:text-blue-400 transition-colors">Accueil</a></li>
                        <li><a href="{{ route('about') }}" class="hover:text-blue-400 transition-colors">À propos</a></li>
                        <li><a href="{{ route('formations') }}" class="hover:text-blue-400 transition-colors">Formations</a></li>
                        <li><a href="{{ route('admissions') }}" class="hover:text-blue-400 transition-colors">Admissions</a></li>
                        <li><a href="{{ route('vie-academique') }}" class="hover:text-blue-400 transition-colors">Vie Académique</a></li>
                        <li><a href="{{ route('partenaires') }}" class="hover:text-blue-400 transition-colors">Partenaires</a></li>
                        <li><a href="{{ route('blog') }}" class="hover:text-blue-400 transition-colors">Actualités</a></li>
                        <li><a href="{{ route('contact') }}" class="hover:text-blue-400 transition-colors">Contact</a></li>
                    </ul>
                </div>

                <!-- Contact Info -->
                <div>
                    <h4 class="text-lg font-semibold mb-4">Contact</h4>
                    <ul class="space-y-3 text-sm text-gray-400">
                        <li class="flex items-start space-x-3">
                            <i class="fa-solid fa-location-dot mt-1 text-blue-400"></i>
                            <div>
                                <p>1555 Boulevard du Sio, Hédzranawoé</p>
                                <p>Lomé, Togo</p>
                            </div>
                        </li>
                        <li class="flex items-center space-x-3">
                            <i class="fa-solid fa-phone text-blue-400"></i>
                            <a href="tel:+22812345678" class="hover:text-blue-400 transition-colors">+228 12 34 56 78</a>
                        </li>
                        <li class="flex items-center space-x-3">
                            <i class="fa-solid fa-envelope text-blue-400"></i>
                            <a href="mailto:contact@espctogo.com" class="hover:text-blue-400 transition-colors">contact@espctogo.com</a>
                        </li>
                        <li class="flex items-center space-x-3">
                            <i class="fa-solid fa-clock text-blue-400"></i>
                            <div>
                                <p>Lun - Ven: 8h - 18h</p>
                                <p>Sam: 9h - 13h</p>
                            </div>
                        </li>
                    </ul>
                </div>

                <!-- Newsletter -->
                <div>
                    <h4 class="text-lg font-semibold mb-4">Newsletter</h4>
                    <p class="text-sm text-gray-400 mb-4">Restez informé de nos dernières actualités et formations.</p>
                    <form class="space-y-3">
                        <input type="email" placeholder="Votre email" class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-3 text-white placeholder-gray-400 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                        <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 px-4 py-3 rounded-lg font-medium transition-colors flex items-center justify-center">
                            <i class="fa-solid fa-paper-plane mr-2"></i>
                            S'abonner
                        </button>
                    </form>
                    <p class="text-xs text-gray-500 mt-3">Nous respectons votre vie privée. Désabonnement à tout moment.</p>
                </div>
            </div>
            
            <div class="border-t border-gray-800 mt-12 pt-8">
                <div class="flex flex-col md:flex-row justify-between items-center">
                    <p class="text-sm text-gray-500">
                        &copy; {{ date('Y') }} ESPC TOGO. Tous droits réservés.
                    </p>
                    <div class="flex space-x-6 mt-4 md:mt-0">
                        <a href="#" class="text-sm text-gray-400 hover:text-blue-400 transition-colors">Mentions légales</a>
                        <a href="#" class="text-sm text-gray-400 hover:text-blue-400 transition-colors">Politique de confidentialité</a>
                        <a href="#" class="text-sm text-gray-400 hover:text-blue-400 transition-colors">CGU</a>
                        <a href="#" class="text-sm text-gray-400 hover:text-blue-400 transition-colors">Plan du site</a>
                    </div>
                </div>
            </div>
        </div>
    </footer>

</body>
</html>
