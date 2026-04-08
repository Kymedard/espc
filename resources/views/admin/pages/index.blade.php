@extends('layouts.admin')

@section('title', 'Gestion des Pages')
@section('page_title', 'Gestion des Pages')

@section('content')
<div class="bg-white rounded-xl shadow-sm border overflow-hidden">
    <div class="p-6 border-b flex justify-between items-center">
        <h3 class="font-bold text-gray-800">Liste des Pages</h3>
        <a href="{{ route('admin.pages.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-blue-700 transition">
            <i class="fa-solid fa-plus mr-1"></i> Créer une page
        </a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead class="bg-gray-50 text-gray-400 text-xs uppercase font-semibold">
                <tr>
                    <th class="px-6 py-4">Titre</th>
                    <th class="px-6 py-4">URL (Slug)</th>
                    <th class="px-6 py-4">Status</th>
                    <th class="px-6 py-4">Dernière modification</th>
                    <th class="px-6 py-4 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y text-sm">
                @forelse($pages as $page)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-4 font-medium text-gray-900">{{ $page->title }}</td>
                    <td class="px-6 py-4 text-gray-500">/{{ $page->slug }}</td>
                    <td class="px-6 py-4">
                        @if($page->status)
                            <span class="px-2 py-1 bg-green-100 text-green-600 rounded-full text-xs font-bold">Actif</span>
                        @else
                            <span class="px-2 py-1 bg-gray-100 text-gray-600 rounded-full text-xs font-bold">Inactif</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-gray-500">{{ $page->updated_at->format('d/m/Y H:i') }}</td>
                    <td class="px-6 py-4 text-right space-x-2">
                        <div class="flex justify-end items-center space-x-3">
                            <a href="{{ route('admin.pages.edit', $page->id) }}" class="text-blue-600 hover:text-blue-800 transition">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </a>
                            <form action="{{ route('admin.pages.delete', $page->id) }}" method="POST" class="inline" onsubmit="return confirm('Supprimer cette page ?')">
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
                    <td colspan="5" class="px-6 py-8 text-center text-gray-400 italic">Aucune page trouvée.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
