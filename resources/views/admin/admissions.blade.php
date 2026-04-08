@extends('layouts.admin')

@section('title', 'Gestion des Admissions')
@section('page_title', 'Gestion des Admissions')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Gestion des Admissions</h1>
        <div class="flex items-center space-x-4">
            <!-- Search -->
            <div class="relative">
                <input type="text" id="search" placeholder="Rechercher une admission..." 
                       class="pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition"
                       onkeyup="filterTable()">
                <i class="fa-solid fa-search absolute right-3 top-3 text-gray-400"></i>
            </div>
            <!-- Filter -->
            <select id="statusFilter" onchange="filterTable()" 
                    class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                <option value="">Tous les statuts</option>
                <option value="pending">En attente</option>
                <option value="accepted">Acceptés</option>
                <option value="rejected">Refusés</option>
            </select>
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
                    <p class="text-blue-100 text-sm">Total Demandes</p>
                    <p class="text-3xl font-bold">{{ $admissions->count() }}</p>
                </div>
                <i class="fa-solid fa-user-plus text-4xl text-blue-200"></i>
            </div>
        </div>
        <div class="bg-gradient-to-r from-yellow-500 to-yellow-600 rounded-xl p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-yellow-100 text-sm">En Attente</p>
                    <p class="text-3xl font-bold">{{ $admissions->where('status', 'pending')->count() }}</p>
                </div>
                <i class="fa-solid fa-clock text-4xl text-yellow-200"></i>
            </div>
        </div>
        <div class="bg-gradient-to-r from-green-500 to-green-600 rounded-xl p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-green-100 text-sm">Acceptés</p>
                    <p class="text-3xl font-bold">{{ $admissions->where('status', 'accepted')->count() }}</p>
                </div>
                <i class="fa-solid fa-check-circle text-4xl text-green-200"></i>
            </div>
        </div>
        <div class="bg-gradient-to-r from-red-500 to-red-600 rounded-xl p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-red-100 text-sm">Refusés</p>
                    <p class="text-3xl font-bold">{{ $admissions->where('status', 'rejected')->count() }}</p>
                </div>
                <i class="fa-solid fa-times-circle text-4xl text-red-200"></i>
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
                            Date
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Candidat</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email / Tél</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Filière / Niveau</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-4 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($admissions as $admission)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4">
                            <input type="checkbox" class="admission-checkbox" value="{{ $admission->id }}" onchange="updateBulkActions()">
                            <span class="ml-3 text-gray-500">{{ $admission->created_at->format('d/m/Y') }}</span>
                        </td>
                        <td class="px-6 py-4 font-medium text-gray-900">{{ $admission->full_name }}</td>
                        <td class="px-6 py-4">
                            <div class="text-gray-900">{{ $admission->email }}</div>
                            <div class="text-gray-500 text-xs">{{ $admission->phone }}</div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-gray-900">{{ $admission->target_formation }}</div>
                            <div class="text-gray-500 text-xs">{{ $admission->current_level }}</div>
                        </td>
                        <td class="px-6 py-4">
                            @if($admission->status == 'pending')
                                <span class="px-3 py-1 bg-yellow-100 text-yellow-600 rounded-full text-xs font-bold">En attente</span>
                            @elseif($admission->status == 'accepted')
                                <span class="px-3 py-1 bg-green-100 text-green-600 rounded-full text-xs font-bold">Accepté</span>
                            @else
                                <span class="px-3 py-1 bg-red-100 text-red-600 rounded-full text-xs font-bold">Refusé</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex justify-end items-center space-x-3">
                                <!-- Status update forms -->
                                <form action="{{ route('admin.admissions.status', $admission->id) }}" method="POST" class="inline">
                                    @csrf
                                    <input type="hidden" name="status" value="accepted">
                                    <button type="submit" class="text-green-600 hover:text-green-800 transition" title="Accepter">
                                        <i class="fa-solid fa-check"></i>
                                    </button>
                                </form>
                                <form action="{{ route('admin.admissions.status', $admission->id) }}" method="POST" class="inline">
                                    @csrf
                                    <input type="hidden" name="status" value="rejected">
                                    <button type="submit" class="text-red-600 hover:text-red-800 transition" title="Refuser">
                                        <i class="fa-solid fa-times"></i>
                                    </button>
                                </form>
                                <form action="{{ route('admin.admissions.delete', $admission->id) }}" method="POST" class="inline" onsubmit="return confirm('Supprimer cette demande ?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-gray-600 hover:text-gray-800 transition" title="Supprimer">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                            <i class="fa-solid fa-user-plus text-4xl mb-4 text-gray-300"></i>
                            <p class="text-lg font-medium">Aucune demande d'admission trouvée</p>
                            <p class="text-sm mt-2">Les nouvelles demandes apparaîtront ici</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <!-- Bulk Actions -->
        <div class="mt-6 flex items-center justify-between px-6 py-4 bg-gray-50 border-t border-gray-200">
            <div class="flex items-center space-x-4">
                <button onclick="updateBulkStatus('accepted')" 
                        class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition flex items-center disabled:opacity-50"
                        id="bulkAcceptBtn" disabled>
                    <i class="fa-solid fa-check mr-2"></i>
                    Accepter la sélection
                </button>
                <button onclick="updateBulkStatus('rejected')" 
                        class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition flex items-center disabled:opacity-50"
                        id="bulkRejectBtn" disabled>
                    <i class="fa-solid fa-times mr-2"></i>
                    Refuser la sélection
                </button>
                <button onclick="deleteSelected()" 
                        class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700 transition flex items-center disabled:opacity-50"
                        id="bulkDeleteBtn" disabled>
                    <i class="fa-solid fa-trash mr-2"></i>
                    Supprimer la sélection
                </button>
            </div>
        </div>
    </div>
</div>

<script>
function filterTable() {
    const input = document.getElementById('search');
    const statusFilter = document.getElementById('statusFilter');
    const searchFilter = input.value.toLowerCase();
    const statusValue = statusFilter.value;
    const table = document.querySelector('table');
    const rows = table.getElementsByTagName('tr');

    for (let i = 1; i < rows.length; i++) {
        const cells = rows[i].getElementsByTagName('td');
        let found = false;
        
        for (let j = 0; j < cells.length; j++) {
            const cellText = cells[j].textContent || cells[j].innerText;
            if (cellText.toLowerCase().indexOf(searchFilter) > -1) {
                found = true;
                break;
            }
        }
        
        // Check status filter
        let statusMatch = true;
        if (statusValue) {
            const statusCell = cells[4]; // Status column
            const statusText = statusCell.textContent.trim().toLowerCase();
            if (statusValue === 'pending' && !statusText.includes('attente')) statusMatch = false;
            if (statusValue === 'accepted' && !statusText.includes('accept')) statusMatch = false;
            if (statusValue === 'rejected' && !statusText.includes('refus')) statusMatch = false;
        }
        
        rows[i].style.display = found && statusMatch ? '' : 'none';
    }
}

function toggleSelectAll() {
    const selectAll = document.getElementById('selectAll');
    const checkboxes = document.querySelectorAll('.admission-checkbox');
    
    checkboxes.forEach(checkbox => {
        checkbox.checked = selectAll.checked;
    });
    
    updateBulkActions();
}

function updateBulkActions() {
    const checkboxes = document.querySelectorAll('.admission-checkbox:checked');
    const bulkAcceptBtn = document.getElementById('bulkAcceptBtn');
    const bulkRejectBtn = document.getElementById('bulkRejectBtn');
    const bulkDeleteBtn = document.getElementById('bulkDeleteBtn');
    
    const hasSelected = checkboxes.length > 0;
    bulkAcceptBtn.disabled = !hasSelected;
    bulkRejectBtn.disabled = !hasSelected;
    bulkDeleteBtn.disabled = !hasSelected;
}

function updateBulkStatus(status) {
    const checkboxes = document.querySelectorAll('.admission-checkbox:checked');
    const ids = Array.from(checkboxes).map(cb => cb.value);
    
    if (ids.length === 0) {
        return;
    }
    
    if (confirm(`Êtes-vous sûr de vouloir ${status === 'accepted' ? 'accepter' : 'refuser'} ${ids.length} demande(s) ?`)) {
        // Create form and submit
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '{{ route("admin.admissions.bulk-status") }}';
        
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
        
        const statusInput = document.createElement('input');
        statusInput.type = 'hidden';
        statusInput.name = 'status';
        statusInput.value = status;
        form.appendChild(statusInput);
        
        document.body.appendChild(form);
        form.submit();
    }
}

function deleteSelected() {
    const checkboxes = document.querySelectorAll('.admission-checkbox:checked');
    const ids = Array.from(checkboxes).map(cb => cb.value);
    
    if (ids.length === 0) {
        return;
    }
    
    if (confirm(`Êtes-vous sûr de vouloir supprimer ${ids.length} demande(s) ?`)) {
        // Create form and submit
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '{{ route("admin.admissions.bulk-delete") }}';
        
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
</script>
@endsection
                            <form action="{{ route('admin.admissions.status', [$admission->id, 'accepted']) }}" method="POST" class="inline">
                                @csrf @method('PUT')
                                <button type="submit" class="text-green-600 hover:text-green-800 transition" title="Accepter"><i class="fa-solid fa-check"></i></button>
                            </form>
                            <form action="{{ route('admin.admissions.status', [$admission->id, 'rejected']) }}" method="POST" class="inline">
                                @csrf @method('PUT')
                                <button type="submit" class="text-red-600 hover:text-red-800 transition" title="Refuser"><i class="fa-solid fa-xmark"></i></button>
                            </form>
                            <form action="{{ route('admin.admissions.delete', $admission->id) }}" method="POST" class="inline" onsubmit="return confirm('Supprimer cette admission ?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-gray-400 hover:text-red-600 transition" title="Supprimer"><i class="fa-solid fa-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-8 text-center text-gray-400 italic">Aucune demande d'admission trouvée.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <!-- Pagination -->
    <div class="px-6 py-4 bg-gray-50 border-t">
        {{ $admissions->links() }}
    </div>
</div>
@endsection
