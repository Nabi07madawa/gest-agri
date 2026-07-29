@extends('portail.layout')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Bienvenue, {{ $producteur->prenom }} {{ $producteur->nom }}</h1>
    <p class="text-gray-600">Voici un résumé de votre activité agricole</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-lg shadow p-6 border-l-4 border-ci-green">
        <div class="text-3xl font-bold text-ci-green">{{ $producteur->parcelles->count() }}</div>
        <div class="text-gray-500 text-sm">Parcelles</div>
    </div>
    <div class="bg-white rounded-lg shadow p-6 border-l-4 border-ci-orange">
        <div class="text-3xl font-bold text-ci-orange">{{ number_format($totalSuperficie, 1) }} ha</div>
        <div class="text-gray-500 text-sm">Superficie totale</div>
    </div>
    <div class="bg-white rounded-lg shadow p-6 border-l-4 border-green-600">
        <div class="text-3xl font-bold text-green-600">{{ $totalProductions }}</div>
        <div class="text-gray-500 text-sm">Productions</div>
    </div>
    <div class="bg-white rounded-lg shadow p-6 border-l-4 border-blue-500">
        <div class="text-3xl font-bold text-blue-500">{{ $totalDistributions }}</div>
        <div class="text-gray-500 text-sm">Distributions reçues</div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2">Mes Parcelles</h2>
        @forelse($producteur->parcelles as $parcelle)
        <div class="flex justify-between items-center py-3 border-b last:border-b-0">
            <div>
                <span class="font-medium text-gray-800">{{ $parcelle->code }}</span>
                <span class="text-sm text-gray-500 ml-2">{{ $parcelle->culture }}</span>
            </div>
            <span class="bg-ci-green text-white text-xs px-2 py-1 rounded">{{ $parcelle->superficie }} ha</span>
        </div>
        @empty
        <p class="text-gray-500">Aucune parcelle enregistrée</p>
        @endforelse
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2">Dernières Distributions</h2>
        @forelse($producteur->distributions->take(5) as $dist)
        <div class="flex justify-between items-center py-3 border-b last:border-b-0">
            <div>
                <span class="font-medium text-gray-800">{{ $dist->intrant->nom ?? '—' }}</span>
                <span class="text-sm text-gray-500 ml-2">{{ $dist->quantite }} {{ $dist->intrant->unite ?? '' }}</span>
            </div>
            <span class="text-xs text-gray-400">{{ \Carbon\Carbon::parse($dist->date_distribution)->format('d/m/Y') }}</span>
        </div>
        @empty
        <p class="text-gray-500">Aucune distribution reçue</p>
        @endforelse
    </div>
</div>

<div class="mt-6">
    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2">Informations</h2>
        <div class="grid grid-cols-2 gap-4 text-sm">
            <div><span class="text-gray-500">Coopérative :</span> <span class="font-medium">{{ $producteur->cooperative->nom ?? '—' }}</span></div>
            <div><span class="text-gray-500">Statut :</span> <span class="font-medium px-2 py-1 rounded text-xs {{ $producteur->statut === 'Actif' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">{{ $producteur->statut }}</span></div>
            <div><span class="text-gray-500">Téléphone :</span> <span class="font-medium">{{ $producteur->telephone ?? '—' }}</span></div>
            <div><span class="text-gray-500">Email :</span> <span class="font-medium">{{ $producteur->email ?? '—' }}</span></div>
        </div>
    </div>
</div>
@endsection
