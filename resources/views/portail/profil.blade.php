@extends('portail.layout')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Mon Profil</h1>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="bg-white rounded-lg shadow p-6 text-center">
        @if($producteur->photo)
            <img src="{{ asset('storage/' . $producteur->photo) }}" alt="Photo" class="w-32 h-32 rounded-full mx-auto object-cover border-4 border-ci-green">
        @else
            <div class="w-32 h-32 rounded-full mx-auto bg-ci-green flex items-center justify-center text-white text-4xl font-bold">
                {{ substr($producteur->prenom, 0, 1) }}{{ substr($producteur->nom, 0, 1) }}
            </div>
        @endif
        <h2 class="mt-4 text-xl font-bold text-gray-800">{{ $producteur->prenom }} {{ $producteur->nom }}</h2>
        <p class="text-gray-500">{{ $producteur->cooperative->nom ?? 'Sans coopérative' }}</p>
        <span class="inline-block mt-2 px-3 py-1 rounded-full text-sm font-medium {{ $producteur->statut === 'Actif' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
            {{ $producteur->statut }}
        </span>
    </div>

    <div class="lg:col-span-2 bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2">Informations personnelles</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="py-2 border-b">
                <span class="text-gray-500 text-sm block">Nom complet</span>
                <span class="font-medium">{{ $producteur->nom }} {{ $producteur->prenom }}</span>
            </div>
            <div class="py-2 border-b">
                <span class="text-gray-500 text-sm block">Genre</span>
                <span class="font-medium">{{ $producteur->genre ?? '—' }}</span>
            </div>
            <div class="py-2 border-b">
                <span class="text-gray-500 text-sm block">Date de naissance</span>
                <span class="font-medium">{{ $producteur->date_naissance ? $producteur->date_naissance->format('d/m/Y') : '—' }}</span>
            </div>
            <div class="py-2 border-b">
                <span class="text-gray-500 text-sm block">N° CNI</span>
                <span class="font-medium">{{ $producteur->numero_cni ?? '—' }}</span>
            </div>
            <div class="py-2 border-b">
                <span class="text-gray-500 text-sm block">Téléphone</span>
                <span class="font-medium">{{ $producteur->telephone ?? '—' }}</span>
            </div>
            <div class="py-2 border-b">
                <span class="text-gray-500 text-sm block">Email</span>
                <span class="font-medium">{{ $producteur->email ?? '—' }}</span>
            </div>
            <div class="py-2 border-b md:col-span-2">
                <span class="text-gray-500 text-sm block">Adresse</span>
                <span class="font-medium">{{ $producteur->adresse ?? '—' }}</span>
            </div>
            <div class="py-2 border-b">
                <span class="text-gray-500 text-sm block">Coopérative</span>
                <span class="font-medium">{{ $producteur->cooperative->nom ?? '—' }}</span>
            </div>
            <div class="py-2 border-b">
                <span class="text-gray-500 text-sm block">Coordonnées GPS</span>
                <span class="font-medium">{{ $producteur->latitude ?? '—' }}, {{ $producteur->longitude ?? '—' }}</span>
            </div>
        </div>
    </div>
</div>
@endsection
