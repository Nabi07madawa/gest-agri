<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Fiche Producteur - {{ $producteur->nom }} {{ $producteur->prenom }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #333; }
        .header { background: #009A44; color: white; padding: 20px; text-align: center; }
        .header h1 { font-size: 22px; margin-bottom: 5px; }
        .header p { font-size: 11px; opacity: 0.9; }
        .logo-bar { background: #FF8200; height: 5px; }
        .content { padding: 25px; }
        .section { margin-bottom: 20px; }
        .section-title { background: #f0f9f4; border-left: 4px solid #009A44; padding: 8px 12px; font-size: 14px; font-weight: bold; color: #009A44; margin-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
        table th, table td { padding: 8px 10px; border: 1px solid #ddd; text-align: left; font-size: 11px; }
        table th { background: #f8f8f8; font-weight: bold; width: 35%; }
        .parcelles-table th { background: #009A44; color: white; width: auto; }
        .badge { display: inline-block; padding: 2px 8px; border-radius: 10px; font-size: 10px; font-weight: bold; }
        .badge-actif { background: #d4edda; color: #155724; }
        .badge-inactif { background: #f8d7da; color: #721c24; }
        .footer { position: fixed; bottom: 0; left: 0; right: 0; background: #f8f8f8; padding: 10px; text-align: center; font-size: 9px; color: #666; border-top: 2px solid #FF8200; }
        .stats-grid { display: table; width: 100%; }
        .stat-item { display: table-cell; text-align: center; padding: 10px; background: #f0f9f4; border: 1px solid #e0e0e0; }
        .stat-value { font-size: 18px; font-weight: bold; color: #009A44; }
        .stat-label { font-size: 9px; color: #666; margin-top: 3px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>GEST AGRI</h1>
        <p>Système de Gestion Agricole - Côte d'Ivoire</p>
    </div>
    <div class="logo-bar"></div>

    <div class="content">
        <div class="section">
            <div class="section-title">FICHE PRODUCTEUR</div>
            <table>
                <tr><th>Nom complet</th><td>{{ $producteur->nom }} {{ $producteur->prenom }}</td></tr>
                <tr><th>Genre</th><td>{{ $producteur->genre ?? '—' }}</td></tr>
                <tr><th>Date de naissance</th><td>{{ $producteur->date_naissance ? $producteur->date_naissance->format('d/m/Y') : '—' }}</td></tr>
                <tr><th>N° CNI</th><td>{{ $producteur->numero_cni ?? '—' }}</td></tr>
                <tr><th>Statut</th><td><span class="badge badge-{{ strtolower($producteur->statut ?? 'actif') }}">{{ $producteur->statut }}</span></td></tr>
                <tr><th>Téléphone</th><td>{{ $producteur->telephone ?? '—' }}</td></tr>
                <tr><th>Email</th><td>{{ $producteur->email ?? '—' }}</td></tr>
                <tr><th>Adresse</th><td>{{ $producteur->adresse ?? '—' }}</td></tr>
                <tr><th>Coopérative</th><td>{{ $producteur->cooperative->nom ?? '—' }}</td></tr>
                <tr><th>Coordonnées GPS</th><td>{{ $producteur->latitude ?? '—' }}, {{ $producteur->longitude ?? '—' }}</td></tr>
            </table>
        </div>

        <div class="section">
            <div class="section-title">STATISTIQUES</div>
            <div class="stats-grid">
                <div class="stat-item">
                    <div class="stat-value">{{ $producteur->parcelles->count() }}</div>
                    <div class="stat-label">Parcelles</div>
                </div>
                <div class="stat-item">
                    <div class="stat-value">{{ number_format($producteur->parcelles->sum('superficie'), 1) }} ha</div>
                    <div class="stat-label">Superficie totale</div>
                </div>
                <div class="stat-item">
                    <div class="stat-value">{{ $producteur->distributions->count() }}</div>
                    <div class="stat-label">Distributions reçues</div>
                </div>
                <div class="stat-item">
                    <div class="stat-value">{{ $producteur->parcelles->flatMap->productions->count() }}</div>
                    <div class="stat-label">Productions</div>
                </div>
            </div>
        </div>

        @if($producteur->parcelles->count() > 0)
        <div class="section">
            <div class="section-title">PARCELLES</div>
            <table class="parcelles-table">
                <thead>
                    <tr>
                        <th>Code</th>
                        <th>Culture</th>
                        <th>Superficie (ha)</th>
                        <th>Localisation</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($producteur->parcelles as $parcelle)
                    <tr>
                        <td>{{ $parcelle->code }}</td>
                        <td>{{ $parcelle->culture }}</td>
                        <td>{{ $parcelle->superficie }}</td>
                        <td>{{ $parcelle->localisation }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif

        @if($producteur->distributions->count() > 0)
        <div class="section">
            <div class="section-title">DISTRIBUTIONS D'INTRANTS</div>
            <table class="parcelles-table">
                <thead>
                    <tr>
                        <th>Intrant</th>
                        <th>Quantité</th>
                        <th>Campagne</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($producteur->distributions as $dist)
                    <tr>
                        <td>{{ $dist->intrant->nom ?? '—' }}</td>
                        <td>{{ $dist->quantite }}</td>
                        <td>{{ $dist->campagne }}</td>
                        <td>{{ \Carbon\Carbon::parse($dist->date_distribution)->format('d/m/Y') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif
    </div>

    <div class="footer">
        GestAgri - Fiche générée le {{ now()->format('d/m/Y à H:i') }} | Système de Gestion Agricole - Côte d'Ivoire
    </div>
</body>
</html>
