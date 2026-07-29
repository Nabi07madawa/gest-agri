<x-filament-panels::page>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        {{-- Fiche producteurs --}}
        <x-filament::section>
            <x-slot name="heading">
                Liste des Producteurs
            </x-slot>
            <x-slot name="description">
                Exporter la liste complète des producteurs en PDF
            </x-slot>
            <a href="{{ route('pdf.liste-producteurs') }}" target="_blank"
                class="inline-flex items-center gap-2 px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                Télécharger PDF
            </a>
        </x-filament::section>

        {{-- Rapport production --}}
        <x-filament::section>
            <x-slot name="heading">
                Rapport de Production
            </x-slot>
            <x-slot name="description">
                Rapport détaillé des productions par campagne
            </x-slot>
            <div class="flex gap-3">
                <a href="{{ route('pdf.rapport-production', ['campagne' => '2025/2026']) }}" target="_blank"
                    class="inline-flex items-center gap-2 px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    2025/2026
                </a>
                <a href="{{ route('pdf.rapport-production', ['campagne' => '2026/2027']) }}" target="_blank"
                    class="inline-flex items-center gap-2 px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    2026/2027
                </a>
            </div>
        </x-filament::section>

        {{-- Rapport financier --}}
        <x-filament::section>
            <x-slot name="heading">
                Rapport Financier
            </x-slot>
            <x-slot name="description">
                Résumé des revenus et dépenses par campagne
            </x-slot>
            <div class="flex gap-3">
                <a href="{{ route('pdf.rapport-financier', ['campagne' => '2025/2026']) }}" target="_blank"
                    class="inline-flex items-center gap-2 px-4 py-2 bg-orange-600 text-white rounded-lg hover:bg-orange-700 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    2025/2026
                </a>
                <a href="{{ route('pdf.rapport-financier', ['campagne' => '2026/2027']) }}" target="_blank"
                    class="inline-flex items-center gap-2 px-4 py-2 bg-orange-600 text-white rounded-lg hover:bg-orange-700 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    2026/2027
                </a>
            </div>
        </x-filament::section>

        {{-- Fiches individuelles --}}
        <x-filament::section>
            <x-slot name="heading">
                Fiches Individuelles
            </x-slot>
            <x-slot name="description">
                Téléchargez la fiche PDF d'un producteur depuis sa page d'édition ou depuis la liste des producteurs (bouton PDF)
            </x-slot>
            <a href="{{ url('/admin/producteurs') }}"
                class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                </svg>
                Voir les producteurs
            </a>
        </x-filament::section>
    </div>
</x-filament-panels::page>
