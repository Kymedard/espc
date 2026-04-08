@extends('layouts.admin')

@section('title', 'Dashboard Admin - ESPC TOGO')
@section('page_title', 'Tableau de bord')

@section('content')
<!-- Stats Cards -->
<div class="grid grid-cols-1 md:grid-cols-5 gap-6 mb-8">
    <div class="bg-white p-6 rounded-xl shadow-sm border flex items-center">
        <div class="w-12 h-12 bg-blue-100 text-blue-600 rounded-lg flex items-center justify-center mr-4">
            <i class="fa-solid fa-file-lines text-xl"></i>
        </div>
        <div>
            <div class="text-gray-400 text-sm">Pages</div>
            <div class="text-2xl font-bold">{{ $pagesCount ?? 0 }}</div>
        </div>
    </div>

    <div class="bg-white p-6 rounded-xl shadow-sm border flex items-center">
        <div class="w-12 h-12 bg-blue-100 text-blue-600 rounded-lg flex items-center justify-center mr-4">
            <i class="fa-solid fa-newspaper text-xl"></i>
        </div>
        <div>
            <div class="text-gray-400 text-sm">Actualités</div>
            <div class="text-2xl font-bold">{{ $postsCount ?? 0 }}</div>
        </div>
    </div>

    <div class="bg-white p-6 rounded-xl shadow-sm border flex items-center">
        <div class="w-12 h-12 bg-indigo-100 text-indigo-600 rounded-lg flex items-center justify-center mr-4">
            <i class="fa-solid fa-images text-xl"></i>
        </div>
        <div>
            <div class="text-gray-400 text-sm">Galerie</div>
            <div class="text-2xl font-bold">{{ $galleryCount ?? 0 }}</div>
        </div>
    </div>

    <div class="bg-white p-6 rounded-xl shadow-sm border flex items-center">
        <div class="w-12 h-12 bg-green-100 text-green-600 rounded-lg flex items-center justify-center mr-4">
            <i class="fa-solid fa-user-graduate text-xl"></i>
        </div>
        <div>
            <div class="text-gray-400 text-sm">Admissions</div>
            <div class="text-2xl font-bold">{{ $admissionsCount ?? 0 }}</div>
        </div>
    </div>

    <div class="bg-white p-6 rounded-xl shadow-sm border flex items-center">
        <div class="w-12 h-12 bg-purple-100 text-purple-600 rounded-lg flex items-center justify-center mr-4">
            <i class="fa-solid fa-book text-xl"></i>
        </div>
        <div>
            <div class="text-gray-400 text-sm">Formations</div>
            <div class="text-2xl font-bold">{{ $formationsCount ?? 0 }}</div>
        </div>
    </div>
</div>

<!-- Recent Admissions Table -->
<div class="bg-white rounded-xl shadow-sm border overflow-hidden">
    <div class="p-6 border-b flex justify-between items-center">
        <h3 class="font-bold text-gray-800">Inscriptions Récentes</h3>
        <a href="{{ route('admin.admissions') }}" class="text-blue-600 text-sm hover:underline">Tout voir</a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead class="bg-gray-50 text-gray-400 text-xs uppercase font-semibold">
                <tr>
                    <th class="px-6 py-4">Candidat</th>
                    <th class="px-6 py-4">Filière</th>
                    <th class="px-6 py-4">Niveau</th>
                    <th class="px-6 py-4">Status</th>
                    <th class="px-6 py-4 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y text-sm">
                @forelse($recentAdmissions ?? [] as $admission)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-4 font-medium text-gray-900">{{ $admission->full_name }}</td>
                    <td class="px-6 py-4 text-gray-600">{{ $admission->target_formation }}</td>
                    <td class="px-6 py-4 text-gray-500">{{ $admission->current_level }}</td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 bg-yellow-100 text-yellow-600 rounded-full text-xs font-bold">{{ ucfirst($admission->status) }}</span>
                    </td>
                    <td class="px-6 py-4 text-right space-x-2">
                        <button class="text-blue-600 hover:text-blue-800 transition"><i class="fa-solid fa-eye"></i></button>
                        <button class="text-green-600 hover:text-green-800 transition"><i class="fa-solid fa-check"></i></button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-8 text-center text-gray-400 italic">Aucune inscription récente.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
