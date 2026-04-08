@extends('layouts.admin')

@section('title', 'Gestion des Partenaires - Admin ESPC')
@section('page_title', 'Gestion des Partenaires')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Gestion des Partenaires</h1>
        <div class="flex items-center space-x-4">
            <!-- Search -->
            <div class="relative">
                <input type="text" id="search" placeholder="Rechercher un partenaire..." 
                       class="pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition"
                       onkeyup="filterTable()">
                <i class="fa-solid fa-search absolute right-3 top-3 text-gray-400"></i>
            </div>
            <a href="{{ route('admin.partners.create') }}" class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition flex items-center">
                <i class="fa-solid fa-plus mr-2"></i>
                Ajouter un partenaire
            </a>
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
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-gradient-to-r from-blue-500 to-blue-600 rounded-xl p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-blue-100 text-sm">Total Partenaires</p>
                    <p class="text-3xl font-bold">{{ $partners->count() }}</p>
                </div>
                <i class="fa-solid fa-handshake text-4xl text-blue-200"></i>
            </div>
        </div>
        <div class="bg-gradient-to-r from-green-500 to-green-600 rounded-xl p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-green-100 text-sm">Avec Site Web</p>
                    <p class="text-3xl font-bold">{{ $partners->where('link', '!=', '')->count() }}</p>
                </div>
                <i class="fa-solid fa-globe text-4xl text-green-200"></i>
            </div>
        </div>
        <div class="bg-gradient-to-r from-purple-500 to-purple-600 rounded-xl p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-purple-100 text-sm">Ajoutés ce mois</p>
                    <p class="text-3xl font-bold">{{ $partners->where('created_at', '>=', now()->startOfMonth())->count() }}</p>
                </div>
                <i class="fa-solid fa-calendar-plus text-4xl text-purple-200"></i>
            </div>
        </div>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            <input type="checkbox" id="selectAll" onchange="toggleSelectAll()" class="mr-2">
                            Logo
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nom</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Lien</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date d'ajout</th>
                        <th class="px-6 py-4 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($partners as $partner)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4">
                            <input type="checkbox" class="partner-checkbox" value="{{ $partner->id }}" onchange="updateBulkActions()">
                            <img src="{{ $partner->logo_url }}" alt="{{ $partner->name }}" class="w-16 h-16 object-cover rounded-lg ml-3">
                        </td>
                        <td class="px-6 py-4 font-medium text-gray-900">{{ $partner->name }}</td>
                        <td class="px-6 py-4">
                            @if($partner->link)
                                <a href="{{ $partner->link }}" target="_blank" class="text-blue-600 hover:text-blue-800 transition">
                                    {{ Str::limit($partner->link, 30) }}
                                </a>
                            @else
                                <span class="text-gray-400">-</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-gray-500">{{ $partner->created_at->format('d/m/Y') }}</td>
                        <td class="px-6 py-4 text-center">
                            <div class="flex justify-center items-center space-x-3">
                                <a href="{{ $partner->link }}" target="_blank" class="text-blue-600 hover:text-blue-800 transition">
                                    <i class="fa-solid fa-external-link-alt"></i>
                                </a>
                                <a href="{{ route('admin.partners.edit', $partner->id) }}" class="text-green-600 hover:text-green-800 transition">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </a>
                                <form action="{{ route('admin.partners.delete', $partner->id) }}" method="POST" class="inline" onsubmit="return confirm('Supprimer ce partenaire ?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800 transition">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center text-gray-500">
                            <i class="fa-solid fa-handshake text-4xl mb-4 text-gray-300"></i>
                            <p class="text-lg font-medium">Aucun partenaire trouvé</p>
                            <p class="text-sm mt-2">Commencez par ajouter votre premier partenaire</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <!-- Bulk Actions -->
        <div class="mt-6 flex items-center justify-between px-6 py-4 bg-gray-50 border-t border-gray-200">
            <div class="flex items-center space-x-4">
                <button onclick="deleteSelected()" 
                        class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition flex items-center disabled:opacity-50"
                        id="bulkDeleteBtn" disabled>
                    <i class="fa-solid fa-trash mr-2"></i>
                    Supprimer la sélection
                </button>
                <!-- Export -->
                <button onclick="exportTable()" class="text-blue-600 hover:text-blue-800 transition text-sm">
                    <i class="fa-solid fa-download mr-2"></i>
                    Exporter
                </button>
            </div>
        </div>
    </div>
</div>

<script>
function filterTable() {
    const input = document.getElementById('search');
    const filter = input.value.toLowerCase();
    const table = document.querySelector('table');
    const rows = table.getElementsByTagName('tr');

    for (let i = 1; i < rows.length; i++) {
        const cells = rows[i].getElementsByTagName('td');
        let found = false;
        
        for (let j = 0; j < cells.length; j++) {
            const cellText = cells[j].textContent || cells[j].innerText;
            if (cellText.toLowerCase().indexOf(filter) > -1) {
                found = true;
                break;
            }
        }
        
        rows[i].style.display = found ? '' : 'none';
    }
}

function toggleSelectAll() {
    const selectAll = document.getElementById('selectAll');
    const checkboxes = document.querySelectorAll('.partner-checkbox');
    
    checkboxes.forEach(checkbox => {
        checkbox.checked = selectAll.checked;
    });
    
    updateBulkActions();
}

function updateBulkActions() {
    const checkboxes = document.querySelectorAll('.partner-checkbox:checked');
    const bulkDeleteBtn = document.getElementById('bulkDeleteBtn');
    
    bulkDeleteBtn.disabled = checkboxes.length === 0;
}

function deleteSelected() {
    const checkboxes = document.querySelectorAll('.partner-checkbox:checked');
    const ids = Array.from(checkboxes).map(cb => cb.value);
    
    if (ids.length === 0) {
        return;
    }
    
    if (confirm(`Êtes-vous sûr de vouloir supprimer ${ids.length} partenaire(s) ?`)) {
        // Create form and submit
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '{{ route("admin.partners.bulk-delete") }}';
        
        const csrfToken = document.querySelector('meta[name="csrf-token"]');
        if (csrfToken) {
            const csrfInput = document.createElement('input');
            csrfInput.type = 'hidden';
            csrfInput.name = '_token';
            csrfInput.value = csrfToken.getAttribute('content');
            form.appendChild(csrfInput);
        }
        
        ids.forEach(id => {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'ids[]';
            input.value = id;
            form.appendChild(input);
        });
        
        const methodInput = document.createElement('input');
        methodInput.type = 'hidden';
        methodInput.name = '_method';
        methodInput.value = 'DELETE';
        form.appendChild(methodInput);
        
        document.body.appendChild(form);
        form.submit();
    }
}

function exportTable() {
    const rows = document.querySelectorAll('#partnersTable tbody tr');
    const csv = [];
    
    // Add headers
    csv.push(['Nom', 'Lien', 'Date d\'ajout'].join(','));
    
    // Add data
    rows.forEach(row => {
        const cells = row.querySelectorAll('td');
        const name = cells[1].textContent.trim();
        const link = cells[2].querySelector('a') ? cells[2].querySelector('a').href : '';
        const date = cells[3].textContent.trim();
        
        csv.push(`"${name}","${link}","${date}"`);
    });
    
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
