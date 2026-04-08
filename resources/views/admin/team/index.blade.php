@extends('layouts.admin')

@section('title', 'Gestion de l\'Équipe - Admin ESPC')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Gestion de l'Équipe Dirigeante</h1>
        <div class="flex items-center space-x-4">
            <a href="{{ route('admin.team.create') }}" class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition flex items-center">
                <i class="fa-solid fa-plus mr-2"></i>
                Ajouter un membre
            </a>
            <!-- Search -->
            <div class="relative">
                <input type="text" id="search" placeholder="Rechercher un membre..." 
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
        <div class="bg-gradient-to-r from-blue-500 to-blue-600 rounded-xl p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-blue-100 text-sm">Total Membres</p>
                    <p class="text-3xl font-bold">{{ $teamMembers->count() }}</p>
                </div>
                <i class="fa-solid fa-users text-4xl text-blue-200"></i>
            </div>
        </div>
        <div class="bg-gradient-to-r from-green-500 to-green-600 rounded-xl p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-green-100 text-sm">Actifs</p>
                    <p class="text-3xl font-bold">{{ $teamMembers->where('is_active', true)->count() }}</p>
                </div>
                <i class="fa-solid fa-user-check text-4xl text-green-200"></i>
            </div>
        </div>
        <div class="bg-gradient-to-r from-purple-500 to-purple-600 rounded-xl p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-purple-100 text-sm">Inactifs</p>
                    <p class="text-3xl font-bold">{{ $teamMembers->where('is_active', false)->count() }}</p>
                </div>
                <i class="fa-solid fa-user-slash text-4xl text-purple-200"></i>
            </div>
        </div>
        <div class="bg-gradient-to-r from-orange-500 to-orange-600 rounded-xl p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-orange-100 text-sm">Avec Photo</p>
                    <p class="text-3xl font-bold">{{ $teamMembers->whereNotNull('photo')->count() }}</p>
                </div>
                <i class="fa-solid fa-camera text-4xl text-orange-200"></i>
            </div>
        </div>
    </div>

    <!-- Team Members Table -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="p-6 border-b flex justify-between items-center">
            <h3 class="font-bold text-gray-800">Membres de l'Équipe</h3>
            <div class="text-sm text-gray-500">
                {{ $teamMembers->count() }} membre(s) trouvé(s)
            </div>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full" id="teamTable">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            <input type="checkbox" id="selectAll" class="rounded border-gray-300" onchange="toggleSelectAll()">
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Photo</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nom</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Position</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Ordre</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Statut</th>
                        <th class="px-6 py-4 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($teamMembers as $member)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4">
                            <input type="checkbox" class="member-checkbox rounded border-gray-300" value="{{ $member->id }}">
                        </td>
                        <td class="px-6 py-4">
                            <img src="{{ $member->photo_url }}" alt="{{ $member->name }}" 
                                 class="w-12 h-12 rounded-full object-cover border-2 border-gray-200">
                        </td>
                        <td class="px-6 py-4 font-medium text-gray-900">
                            {{ $member->name }}
                        </td>
                        <td class="px-6 py-4 text-gray-600">
                            {{ $member->position }}
                        </td>
                        <td class="px-6 py-4">
                            @if($member->email)
                                <a href="mailto:{{ $member->email }}" class="text-blue-600 hover:text-blue-800 transition">
                                    {{ $member->email }}
                                </a>
                            @else
                                <span class="text-gray-400">-</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-gray-500 text-sm">
                            {{ $member->order }}
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 text-xs font-medium rounded-full 
                                @if($member->is_active) bg-green-100 text-green-800
                                @else bg-red-100 text-red-800
                                @endif">
                                @if($member->is_active) Actif @else Inactif @endif
                            </span>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <div class="flex items-center justify-center space-x-2">
                                <a href="{{ $member->linkedin }}" target="_blank" 
                                   class="text-blue-600 hover:text-blue-800 transition" title="LinkedIn">
                                    <i class="fab fa-linkedin-in"></i>
                                </a>
                                <a href="{{ route('admin.team.edit', $member->id) }}" 
                                   class="text-blue-600 hover:text-blue-800 transition" title="Modifier">
                                    <i class="fa-solid fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.team.delete', $member->id) }}" method="POST" 
                                      onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce membre ?')">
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
                        <td colspan="8" class="px-6 py-12 text-center text-gray-500">
                            <i class="fa-solid fa-users text-4xl mb-4 text-gray-300"></i>
                            <p class="text-lg font-medium">Aucun membre trouvé</p>
                            <p class="text-sm text-gray-400">Commencez par ajouter des membres à l'équipe dirigeante.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Bulk Actions -->
    <div class="mt-6 flex items-center justify-between">
        <div class="flex items-center space-x-4">
            <button onclick="deleteSelected()" 
                    class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition flex items-center disabled:opacity-50"
                    id="bulkDeleteBtn" disabled>
                <i class="fa-solid fa-trash mr-2"></i>
                Supprimer la sélection
            </button>
            <button onclick="exportSelected()" 
                    class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition flex items-center disabled:opacity-50"
                    id="bulkExportBtn" disabled>
                <i class="fa-solid fa-download mr-2"></i>
                Exporter la sélection
            </button>
        </div>
    </div>
</div>

<script>
function filterTable() {
    const input = document.getElementById('search');
    const filter = input.value.toLowerCase();
    const table = document.getElementById('teamTable');
    const rows = table.getElementsByTagName('tbody')[0].getElementsByTagName('tr');

    for (let i = 0; i < rows.length; i++) {
        const cells = rows[i].getElementsByTagName('td');
        let found = false;
        
        for (let j = 0; j < cells.length; j++) {
            const cellText = cells[j].textContent || cells[j].innerText;
            if (cellText.toLowerCase().includes(filter)) {
                found = true;
                break;
            }
        }
        
        rows[i].style.display = found ? '' : 'none';
    }
}

function toggleSelectAll() {
    const selectAll = document.getElementById('selectAll');
    const checkboxes = document.querySelectorAll('.member-checkbox');
    
    checkboxes.forEach(checkbox => {
        checkbox.checked = selectAll.checked;
    });
    
    updateBulkButtons();
}

function updateBulkButtons() {
    const checkboxes = document.querySelectorAll('.member-checkbox:checked');
    const bulkDeleteBtn = document.getElementById('bulkDeleteBtn');
    const bulkExportBtn = document.getElementById('bulkExportBtn');
    
    const hasSelected = checkboxes.length > 0;
    
    bulkDeleteBtn.disabled = !hasSelected;
    bulkExportBtn.disabled = !hasSelected;
}

function deleteSelected() {
    const checkboxes = document.querySelectorAll('.member-checkbox:checked');
    const ids = Array.from(checkboxes).map(cb => cb.value);
    
    if (ids.length === 0) {
        return;
    }
    
    if (confirm(`Êtes-vous sûr de vouloir supprimer ${ids.length} membre(s) ?`)) {
        // Create form and submit
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '{{ route("admin.team.bulk-delete") }}';
        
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

function exportSelected() {
    const checkboxes = document.querySelectorAll('.member-checkbox:checked');
    const ids = Array.from(checkboxes).map(cb => cb.value);
    
    if (ids.length === 0) {
        return;
    }
    
    const url = `{{ route("admin.team.export") }}?ids=${ids.join(',')}`;
    window.open(url, '_blank');
}

// Add event listeners
document.addEventListener('DOMContentLoaded', function() {
    const checkboxes = document.querySelectorAll('.member-checkbox');
    checkboxes.forEach(checkbox => {
        checkbox.addEventListener('change', updateBulkButtons);
    });
});
</script>
@endsection
