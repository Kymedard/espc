@extends('layouts.admin')

@section('title', 'Gestion des Partenaires - Admin ESPC')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Gestion des Partenaires</h1>
        <div class="flex items-center space-x-4">
            <a href="{{ route('admin.partners.create') }}" class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition flex items-center">
                <i class="fa-solid fa-plus mr-2"></i>
                Ajouter un partenaire
            </a>
            <!-- Search -->
            <div class="relative">
                <input type="text" id="search" placeholder="Rechercher un partenaire..." 
                       class="pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition"
                       onkeyup="filterTable()">
                <i class="fa-solid fa-search absolute right-3 top-3 text-gray-400"></i>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="bg-green-50 border-l-4 border-green-500 p-4 mb-6 rounded-lg">
            <div class="flex items-center">
                <i class="fa-solid fa-circle-check text-green-500 text-xl mr-3"></i>
                <p class="text-green-800 font-medium">{{ session('success') }}</p>
            </div>
        </div>
    @endif

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
            <div class="flex items-center">
                <div class="w-12 h-12 bg-blue-100 text-blue-600 rounded-lg flex items-center justify-center">
                    <i class="fa-solid fa-handshake text-xl"></i>
                </div>
            </div>
            <div class="mt-4">
                <div class="text-2xl font-bold text-gray-900">{{ App\Models\Partner::count() }}</div>
                <div class="text-sm text-gray-500">Total Partenaires</div>
            </div>
        </div>
        
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
            <div class="flex items-center">
                <div class="w-12 h-12 bg-green-100 text-green-600 rounded-lg flex items-center justify-center">
                    <i class="fa-solid fa-link text-xl"></i>
                </div>
            </div>
            <div class="mt-4">
                <div class="text-2xl font-bold text-gray-900">{{ App\Models\Partner::whereNotNull('link')->count() }}</div>
                <div class="text-sm text-gray-500">Avec Site Web</div>
            </div>
        </div>
        
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
            <div class="flex items-center">
                <div class="w-12 h-12 bg-purple-100 text-purple-600 rounded-lg flex items-center justify-center">
                    <i class="fa-solid fa-image text-xl"></i>
                </div>
            </div>
            <div class="mt-4">
                <div class="text-2xl font-bold text-gray-900">{{ App\Models\Partner::whereNotNull('logo')->count() }}</div>
                <div class="text-sm text-gray-500">Avec Logo</div>
            </div>
        </div>
    </div>

    <!-- Partners Table -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="p-6 border-b flex justify-between items-center">
            <h3 class="font-bold text-gray-800">Liste des Partenaires</h3>
            <div class="flex items-center space-x-4">
                <span class="text-sm text-gray-500">
                    Affichage de {{ $partners->count() }} sur {{ $partners->total() }} partenaire(s)
                </span>
                <!-- Export -->
                <div class="relative">
                    <button onclick="exportTable()" class="text-blue-600 hover:text-blue-800 transition text-sm">
                        <i class="fa-solid fa-download mr-2"></i>
                        Exporter
                    </button>
                </div>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full" id="partnersTable">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            <input type="checkbox" id="selectAll" onchange="toggleSelectAll()" class="mr-2">
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Logo</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nom</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Site Web</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date d'ajout</th>
                        <th class="px-6 py-4 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($partners as $partner)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4">
                            <input type="checkbox" name="partners[]" value="{{ $partner->id }}" class="rounded border-gray-300">
                        </td>
                        <td class="px-6 py-4">
                            @if($partner->logo)
                                <img src="{{ $partner->logo_url }}" alt="{{ $partner->name }}" 
                                     class="w-16 h-16 object-cover rounded-lg border-2 border-gray-200 shadow-sm">
                            @else
                                <div class="w-16 h-16 bg-gray-100 rounded-lg flex items-center justify-center">
                                    <i class="fa-solid fa-building text-gray-400 text-2xl"></i>
                                </div>
                            @endif
                        </td>
                        <td class="px-6 py-4 font-medium text-gray-900">
                            <a href="{{ route('admin.partners.edit', $partner->id) }}" class="text-blue-600 hover:text-blue-800 transition">
                                {{ $partner->name }}
                            </a>
                        </td>
                        <td class="px-6 py-4">
                            @if($partner->link)
                                <a href="{{ $partner->link }}" target="_blank" 
                                   class="text-blue-600 hover:text-blue-800 transition inline-flex items-center">
                                    <i class="fa-solid fa-external-link-alt mr-2"></i>
                                    {{ Str::limit($partner->link ?? '', 30) }}
                                </a>
                            @else
                                <span class="text-gray-400">-</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-gray-500 text-sm">
                            {{ $partner->created_at->format('d/m/Y') }}
                        </td>
                        <td class="px-6 py-4 text-center">
                            <div class="flex items-center justify-center space-x-2">
                                <a href="{{ route('admin.partners.edit', $partner->id) }}" 
                                   class="text-blue-600 hover:text-blue-800 transition" title="Modifier">
                                    <i class="fa-solid fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.partners.delete', $partner->id) }}" method="POST" 
                                      onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce partenaire ?')" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800 transition" title="Supprimer">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                            <div class="space-y-4">
                                <i class="fa-solid fa-handshake text-4xl mb-4 text-gray-300"></i>
                                <p class="text-lg font-medium">Aucun partenaire trouvé</p>
                                <a href="{{ route('admin.partners.create') }}" 
                                   class="inline-block mt-4 bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition">
                                    <i class="fa-solid fa-plus mr-2"></i>
                                    Ajouter le premier partenaire
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    <div class="mt-6">
        {{ $partners->links() }}
    </div>
</div>

<script>
function filterTable() {
    const input = document.getElementById('search');
    const table = document.getElementById('partnersTable');
    const rows = table.getElementsByTagName('tbody')[0].getElementsByTagName('tr');
    
    input.addEventListener('keyup', function() {
        const filter = input.value.toLowerCase();
        
        Array.from(rows).forEach(row => {
            const name = row.getElementsByTagName('td')[2].textContent.toLowerCase();
            const website = row.getElementsByTagName('td')[3].textContent.toLowerCase();
            
            if (name.includes(filter) || website.includes(filter)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    });
}

function toggleSelectAll() {
    const selectAll = document.getElementById('selectAll');
    const checkboxes = document.querySelectorAll('input[name="partners[]"]');
    
    checkboxes.forEach(checkbox => {
        checkbox.checked = selectAll.checked;
    });
}

function exportTable() {
    const rows = document.querySelectorAll('#partnersTable tbody tr');
    const csv = [];
    
    // Header
    csv.push('Nom,Site Web,Date d\'ajout');
    
    // Data
    Array.from(rows).forEach(row => {
        if (row.style.display !== 'none') {
            const name = row.getElementsByTagName('td')[2].textContent.trim();
            const website = row.getElementsByTagName('td')[3].textContent.trim();
            const date = row.getElementsByTagName('td')[4].textContent.trim();
            csv.push(`"${name}","${website}","${date}"`);
        }
    });
    
    // Download
    const csvContent = csv.join('\n');
    const blob = new Blob([csvContent], { type: 'text/csv' });
    const url = window.URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = 'partenaires.csv';
    a.click();
    window.URL.revokeObjectURL(url);
}
</script>
@endsection
