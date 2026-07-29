@extends('portail.layout')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Mes Parcelles</h1>
    <p class="text-gray-600">{{ $parcelles->count() }} parcelle(s) - {{ number_format($parcelles->sum('superficie'), 1) }} ha au total</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    @forelse($parcelles as $parcelle)
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="bg-ci-green text-white px-4 py-3 flex justify-between items-center">
            <span class="font-bold">{{ $parcelle->code }}</span>
            <span class="text-sm bg-white/20 px-2 py-1 rounded">{{ $parcelle->superficie }} ha</span>
        </div>
        <div class="p-4">
            <div class="mb-3">
                <span class="text-gray-500 text-sm">Culture :</span>
                <span class="font-medium text-ci-green">{{ $parcelle->culture }}</span>
            </div>
            <div class="mb-3">
                <span class="text-gray-500 text-sm">Localisation :</span>
                <span class="font-medium">{{ $parcelle->localisation }}</span>
            </div>
            <div class="border-t pt-3 mt-3">
                <span class="text-gray-500 text-sm">Productions :</span>
                <span class="font-bold text-ci-orange">{{ $parcelle->productions->count() }}</span>
            </div>

            @if($parcelle->productions->count() > 0)
            <div class="mt-3">
                <table class="w-full text-xs">
                    <thead>
                        <tr class="text-gray-500">
                            <th class="text-left py-1">Campagne</th>
                            <th class="text-right py-1">Quantité</th>
                            <th class="text-right py-1">Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($parcelle->productions->take(3) as $prod)
                        <tr class="border-t">
                            <td class="py-1">{{ $prod->campagne }}</td>
                            <td class="text-right">{{ number_format($prod->quantite, 0, ',', ' ') }} {{ $prod->unite }}</td>
                            <td class="text-right text-gray-400">{{ \Carbon\Carbon::parse($prod->date_recolte)->format('d/m/Y') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @endif
        </div>
    </div>
    @empty
    <div class="col-span-full text-center py-12 text-gray-500">
        <p class="text-lg">Aucune parcelle enregistrée</p>
        <p class="text-sm">Contactez votre coopérative pour enregistrer vos parcelles.</p>
    </div>
    @endforelse
</div>
@endsection
