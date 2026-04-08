@extends('layouts.admin')

@section('title', 'Gestion de la Galerie')
@section('page_title', 'Galerie Multimédia')

@section('content')
<div class="bg-white rounded-xl shadow-sm border overflow-hidden">
    <div class="p-6 border-b flex justify-between items-center">
        <h3 class="font-bold text-gray-800">Médias de la galerie</h3>
        <a href="{{ route('admin.gallery.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-blue-700 transition font-bold">
            <i class="fa-solid fa-plus mr-1"></i> Ajouter un média
        </a>
    </div>
    <div class="p-6">
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @forelse($items as $item)
            <div class="relative group rounded-xl overflow-hidden border shadow-sm">
                @if($item->type == 'photo')
                    <img src="{{ $item->media_url }}" class="w-full h-48 object-cover">
                @else
                    <div class="w-full h-48 bg-gray-900 flex items-center justify-center">
                        <i class="fa-solid fa-circle-play text-4xl text-white"></i>
                    </div>
                @endif
                
                <div class="p-4 bg-white">
                    <h4 class="font-bold text-sm truncate">{{ $item->title }}</h4>
                    <p class="text-xs text-gray-500 mt-1">{{ $item->category }}</p>
                    <div class="mt-4 flex justify-between items-center">
                        <span class="text-[10px] uppercase font-bold px-2 py-0.5 rounded {{ $item->type == 'photo' ? 'bg-blue-100 text-blue-600' : 'bg-purple-100 text-purple-600' }}">
                            {{ $item->type }}
                        </span>
                        <form action="{{ route('admin.gallery.delete', $item->id) }}" method="POST" onsubmit="return confirm('Supprimer ce média ?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-800 transition">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-span-full text-center py-12 text-gray-400 italic">
                La galerie est vide.
            </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
