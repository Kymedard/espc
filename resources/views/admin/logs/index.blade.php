@extends('layouts.admin')

@section('title', 'Logs d\'Administration - Admin ESPC')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Logs d'Administration</h1>
        <div class="flex items-center space-x-4">
            <form action="{{ route('admin.logs.export') }}" method="GET" class="inline">
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition flex items-center">
                    <i class="fa-solid fa-download mr-2"></i>
                    Exporter les logs
                </button>
            </form>
        </div>
    </div>

    <!-- Filtres -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-8">
        <form action="{{ route('admin.logs') }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Utilisateur</label>
                <select name="user_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">Tous</option>
                    @foreach(App\Models\User::all() as $user)
                        <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>
                            {{ $user->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Action</label>
                <select name="action" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">Toutes</option>
                    <option value="create" {{ request('action') == 'create' ? 'selected' : '' }}>Création</option>
                    <option value="update" {{ request('action') == 'update' ? 'selected' : '' }}>Modification</option>
                    <option value="delete" {{ request('action') == 'delete' ? 'selected' : '' }}>Suppression</option>
                    <option value="login" {{ request('action') == 'login' ? 'selected' : '' }}>Connexion</option>
                </select>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Modèle</label>
                <select name="model" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">Tous</option>
                    <option value="User" {{ request('model') == 'User' ? 'selected' : '' }}>Utilisateur</option>
                    <option value="Page" {{ request('model') == 'Page' ? 'selected' : '' }}>Page</option>
                    <option value="Post" {{ request('model') == 'Post' ? 'selected' : '' }}>Article</option>
                    <option value="Formation" {{ request('model') == 'Formation' ? 'selected' : '' }}>Formation</option>
                    <option value="Partner" {{ request('model') == 'Partner' ? 'selected' : '' }}>Partenaire</option>
                </select>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Date de début</label>
                <input type="date" name="date_from" value="{{ request('date_from') }}" 
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Date de fin</label>
                <input type="date" name="date_to" value="{{ request('date_to') }}" 
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
            </div>
            
            <div class="md:col-span-4 flex items-end">
                <button type="submit" class="w-full bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
                    <i class="fa-solid fa-search mr-2"></i>
                    Filtrer
                </button>
            </div>
        </form>
    </div>

    <!-- Logs Table -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="p-6 border-b flex justify-between items-center">
            <h3 class="font-bold text-gray-800">Historique des Actions</h3>
            <div class="text-sm text-gray-500">
                Affichage de {{ $logs->count() }} sur {{ $logs->total() }} logs
            </div>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Utilisateur</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Action</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Modèle</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Détails</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Adresse IP</th>
                        <th class="px-6 py-4 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($logs as $log)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4 text-gray-500 text-sm">
                            {{ $log->created_at->format('d/m/Y H:i') }}
                        </td>
                        <td class="px-6 py-4 font-medium text-gray-900">
                            {{ $log->user->name ?? 'N/A' }}
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 text-xs font-medium rounded-full 
                                @if($log->action == 'create') bg-green-100 text-green-800
                                @elseif($log->action == 'update') bg-blue-100 text-blue-800
                                @elseif($log->action == 'delete') bg-red-100 text-red-800
                                @elseif($log->action == 'login') bg-purple-100 text-purple-800
                                @else bg-gray-100 text-gray-800
                                @endif">
                                {{ ucfirst($log->action) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-gray-600">
                            {{ $log->model ?? 'N/A' }}
                        </td>
                        <td class="px-6 py-4 text-gray-600 text-sm max-w-xs truncate">
                            @if($log->subject_id)
                                ID: {{ $log->subject_id }}
                            @endif
                            @if($log->old_values)
                                <br><span class="text-xs">Avant: {{ Str::limit(is_string($log->old_values) ? $log->old_values : json_encode($log->old_values), 50) }}</span>
                            @endif
                            @if($log->new_values)
                                <br><span class="text-xs">Après: {{ Str::limit(is_string($log->new_values) ? $log->new_values : json_encode($log->new_values), 50) }}</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-gray-500 text-sm">
                            {{ $log->ip_address }}
                        </td>
                        <td class="px-6 py-4 text-center">
                            <div class="flex items-center justify-center space-x-2">
                                <a href="{{ route('admin.logs.show', $log->id) }}" 
                                   class="text-blue-600 hover:text-blue-800 transition" title="Voir les détails">
                                    <i class="fa-solid fa-eye"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center text-gray-500">
                            <i class="fa-solid fa-clipboard-list text-4xl mb-4 text-gray-300"></i>
                            <p class="text-lg font-medium">Aucun log trouvé</p>
                            <p class="text-sm text-gray-400">Aucune action d'administration n'a été enregistrée pour le moment.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    <div class="mt-6">
        {{ $logs->links() }}
    </div>
</div>
@endsection
