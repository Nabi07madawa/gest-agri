@extends('portail.layout')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Mes Distributions d'Intrants</h1>
    <p class="text-gray-600">{{ $distributions->count() }} distribution(s) reçue(s)</p>
</div>

<div class="bg-white rounded-lg shadow overflow-hidden">
    <table class="w-full">
        <thead class="bg-ci-green text-white">
            <tr>
                <th class="px-4 py-3 text-left text-sm">#</th>
                <th class="px-4 py-3 text-left text-sm">Intrant</th>
                <th class="px-4 py-3 text-left text-sm">Quantité</th>
                <th class="px-4 py-3 text-left text-sm">Campagne</th>
                <th class="px-4 py-3 text-left text-sm">Date</th>
                <th class="px-4 py-3 text-left text-sm">Observations</th>
            </tr>
        </thead>
        <tbody>
            @forelse($distributions as $i => $dist)
            <tr class="{{ $i % 2 === 0 ? 'bg-gray-50' : 'bg-white' }}">
                <td class="px-4 py-3 text-sm">{{ $i + 1 }}</td>
                <td class="px-4 py-3">
                    <span class="font-medium">{{ $dist->intrant->nom ?? '—' }}</span>
                    <span class="text-xs text-gray-400 block">{{ $dist->intrant->type ?? '' }}</span>
                </td>
                <td class="px-4 py-3">
                    <span class="font-bold text-ci-green">{{ $dist->quantite }}</span>
                    <span class="text-sm text-gray-500">{{ $dist->intrant->unite ?? '' }}</span>
                </td>
                <td class="px-4 py-3 text-sm">{{ $dist->campagne }}</td>
                <td class="px-4 py-3 text-sm">{{ \Carbon\Carbon::parse($dist->date_distribution)->format('d/m/Y') }}</td>
                <td class="px-4 py-3 text-sm text-gray-500">{{ $dist->observations ?? '—' }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="px-4 py-8 text-center text-gray-500">Aucune distribution reçue</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
