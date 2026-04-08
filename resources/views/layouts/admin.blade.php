<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard') - ESPC TOGO</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    @yield('styles')
</head>
<body class="bg-gray-100 font-sans">
    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar -->
        <aside class="w-64 bg-gray-900 text-white flex-shrink-0 hidden md:block">
            <div class="p-6">
                <span class="text-2xl font-bold">AdminPanel</span>
            </div>
            <nav class="mt-6 px-4 space-y-2">
                <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2 {{ request()->routeIs('admin.dashboard') ? 'bg-blue-600' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }} rounded-lg">
                    <i class="fa-solid fa-gauge mr-3"></i> Dashboard
                </a>
                <a href="{{ route('admin.pages') }}" class="block px-4 py-2 {{ request()->routeIs('admin.pages*') ? 'bg-blue-600' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }} rounded-lg transition">
                    <i class="fa-solid fa-file-lines mr-3"></i> Pages
                </a>
                <a href="{{ route('admin.posts') }}" class="block px-4 py-2 {{ request()->routeIs('admin.posts*') ? 'bg-blue-600' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }} rounded-lg transition">
                    <i class="fa-solid fa-newspaper mr-3"></i> Actualités
                </a>
                <a href="{{ route('admin.categories') }}" class="block px-4 py-2 {{ request()->routeIs('admin.categories*') ? 'bg-blue-600 ml-4' : 'text-gray-400 hover:bg-gray-800 hover:text-white ml-4' }} rounded-lg transition text-sm">
                    <i class="fa-solid fa-tags mr-3"></i> Catégories
                </a>
                <a href="{{ route('admin.partners') }}" class="block px-4 py-2 {{ request()->routeIs('admin.partners*') ? 'bg-blue-600' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }} rounded-lg transition">
                    <i class="fa-solid fa-handshake mr-3"></i> Partenaires
                </a>
                <a href="{{ route('admin.formations') }}" class="block px-4 py-2 {{ request()->routeIs('admin.formations*') ? 'bg-blue-600' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }} rounded-lg transition">
                    <i class="fa-solid fa-graduation-cap mr-3"></i> Formations
                </a>
                <a href="{{ route('admin.admissions') }}" class="block px-4 py-2 {{ request()->routeIs('admin.admissions*') ? 'bg-blue-600' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }} rounded-lg transition">
                    <i class="fa-solid fa-user-plus mr-3"></i> Admissions
                </a>
                <a href="{{ route('admin.gallery') }}" class="block px-4 py-2 {{ request()->routeIs('admin.gallery*') ? 'bg-blue-600' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }} rounded-lg transition">
                    <i class="fa-solid fa-images mr-3"></i> Galerie
                </a>
                <a href="{{ route('admin.team') }}" class="block px-4 py-2 {{ request()->routeIs('admin.team*') ? 'bg-blue-600' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }} rounded-lg transition">
                    <i class="fa-solid fa-users mr-3"></i> Équipe
                </a>
                <a href="{{ route('admin.logs') }}" class="block px-4 py-2 {{ request()->routeIs('admin.logs*') ? 'bg-blue-600' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }} rounded-lg transition">
                    <i class="fa-solid fa-clipboard-list mr-3"></i> Logs
                </a>
            </nav>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <!-- Header -->
            <header class="bg-white shadow h-16 flex items-center justify-between px-8">
                <h2 class="text-xl font-semibold text-gray-800">@yield('page_title', 'Tableau de bord')</h2>
                <div class="flex items-center space-x-4">
                    <a href="{{ route('home') }}" target="_blank" class="text-sm text-blue-600 hover:underline">
                        <i class="fa-solid fa-arrow-up-right-from-square mr-1"></i> Voir le site
                    </a>
                    <div class="w-10 h-10 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center">
                        <i class="fa-solid fa-user"></i>
                    </div>
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="text-gray-500 hover:text-red-600 transition" title="Déconnexion">
                            <i class="fa-solid fa-right-from-bracket text-xl"></i>
                        </button>
                    </form>
                </div>
            </header>

            <!-- Content -->
            <main class="flex-1 overflow-y-auto p-8">
                @if(session('success'))
                    <div class="mb-4 p-4 bg-green-100 text-green-700 rounded-lg">
                        {{ session('success') }}
                    </div>
                @endif
                @yield('content')
            </main>
        </div>
    </div>
    @yield('scripts')
</body>
</html>
