@extends('layouts.admin')

@section('title', 'Détails du Log - Admin ESPC')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Détails du Log</h1>
        <div class="flex items-center space-x-4">
            <a href="{{ route('admin.logs') }}" class="text-blue-600 hover:text-blue-800 transition">
                <i class="fa-solid fa-arrow-left mr-2"></i>
                Retour à la liste
            </a>
            <div class="flex items-center space-x-2">
                <span class="text-sm text-gray-500">Log ID: #{{ $log->id }}</span>
                <a href="{{ route('admin.logs.export', request()->except('page')) }}" 
                   class="text-blue-600 hover:text-blue-800 transition text-sm">
                    <i class="fa-solid fa-download mr-1"></i>
                    Exporter
                </a>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="p-8">
            <!-- Informations générales -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
                <div>
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Informations générales</h3>
                    <div class="space-y-4">
                        <div class="flex items-center">
                            <span class="text-sm font-medium text-gray-500 w-32">Date:</span>
                            <span class="text-gray-900">{{ $log->created_at->format('d/m/Y H:i:s') }}</span>
                        </div>
                        <div class="flex items-center">
                            <span class="text-sm font-medium text-gray-500 w-32">Utilisateur:</span>
                            <span class="text-gray-900">{{ $log->user->name ?? 'N/A' }}</span>
                        </div>
                        <div class="flex items-center">
                            <span class="text-sm font-medium text-gray-500 w-32">Adresse IP:</span>
                            <span class="text-gray-900">{{ $log->ip_address }}</span>
                        </div>
                    </div>
                </div>
                
                <div>
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Détails de l'action</h3>
                    <div class="space-y-4">
                        <div class="flex items-center">
                            <span class="text-sm font-medium text-gray-500 w-32">Action:</span>
                            <span class="px-3 py-1 text-xs font-medium rounded-full 
                                @if($log->action == 'create') bg-green-100 text-green-800
                                @elseif($log->action == 'update') bg-blue-100 text-blue-800
                                @elseif($log->action == 'delete') bg-red-100 text-red-800
                                @elseif($log->action == 'login') bg-purple-100 text-purple-800
                                @else bg-gray-100 text-gray-800
                                @endif">
                                {{ ucfirst($log->action) }}
                            </span>
                        </div>
                        <div class="flex items-center">
                            <span class="text-sm font-medium text-gray-500 w-32">Modèle:</span>
                            <span class="text-gray-900">{{ $log->model ?? 'N/A' }}</span>
                        </div>
                        @if($log->subject_id)
                        <div class="flex items-center">
                            <span class="text-sm font-medium text-gray-500 w-32">ID Objet:</span>
                            <span class="text-gray-900">{{ $log->subject_id }}</span>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Modifications -->
            @if($log->old_values || $log->new_values)
            <div class="border-t pt-8">
                <h3 class="text-lg font-bold text-gray-900 mb-6">Modifications apportées</h3>
                
                @if($log->old_values)
                <div class="mb-6">
                    <h4 class="text-md font-semibold text-gray-700 mb-3">Anciennes valeurs:</h4>
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <pre class="text-sm text-gray-700 whitespace-pre-wrap">{{ json_encode(json_decode($log->old_values), JSON_PRETTY_PRINT) }}</pre>
                    </div>
                </div>
                @endif
                
                @if($log->new_values)
                <div>
                    <h4 class="text-md font-semibold text-gray-700 mb-3">Nouvelles valeurs:</h4>
                    <div class="bg-blue-50 p-4 rounded-lg">
                        <pre class="text-sm text-gray-700 whitespace-pre-wrap">{{ json_encode(json_decode($log->new_values), JSON_PRETTY_PRINT) }}</pre>
                    </div>
                </div>
                @endif
            </div>
            @endif

            <!-- Métadonnées techniques -->
            <div class="border-t pt-8">
                <h3 class="text-lg font-bold text-gray-900 mb-6">Métadonnées techniques</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <h4 class="text-md font-semibold text-gray-700 mb-3">Navigateur</h4>
                        <div class="text-gray-600">
                            @if($log->user_agent)
                                {{ $log->user_agent }}
                            @else
                                <span class="text-gray-400">Non disponible</span>
                            @endif
                        </div>
                    </div>
                    <div>
                        <h4 class="text-md font-semibold text-gray-700 mb-3">Référence</h4>
                        <div class="text-gray-600">
                            @if($log->url)
                                <a href="{{ $log->url }}" target="_blank" class="text-blue-600 hover:text-blue-800">
                                    {{ $log->url }}
                                </a>
                            @else
                                <span class="text-gray-400">Non disponible</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
