<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des Producteurs</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #333; }
        .header { background: #009A44; color: white; padding: 15px; text-align: center; }
        .header h1 { font-size: 18px; }
        .logo-bar { background: #FF8200; height: 4px; }
        .content { padding: 15px; }
        .summary { margin-bottom: 15px; font-size: 11px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 6px 8px; border: 1px solid #ddd; text-align: left; }
        th { background: #009A44; color: white; font-size: 9px; text-transform: uppercase; }
        tr:nth-child(even) { background: #f9f9f9; }
        .footer { margin-top: 20px; text-align: center; font-size: 9px; color: #666; border-top: 2px solid #FF8200; padding-top: 10px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>LISTE DES PRODUCTEURS</h1>
        <p>GestAgri - Côte d'Ivoire</p>
    </div>
    <div class="logo-bar"></div>

    <div class="content">
        <div class="summary">
            <strong>Total :</strong> {{ $producteurs->count() }} producteurs |
            <strong>Actifs :</strong> {{ $producteurs->where('statut', 'Actif')->count() }} |
            <strong>Inactifs :</strong> {{ $producteurs->where('statut', 'Inactif')->count() }}
        </div>

        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th>Genre</th>
                    <th>Téléphone</th>
                    <th>Coopérative</th>
                    <th>Parcelles</th>
                    <th>Superficie (ha)</th>
                    <th>Statut</th>
                </tr>
            </thead>
            <tbody>
                @foreach($producteurs as $i => $p)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $p->nom }}</td>
                    <td>{{ $p->prenom }}</td>
                    <td>{{ $p->genre }}</td>
                    <td>{{ $p->telephone }}</td>
                    <td>{{ $p->cooperative->nom ?? '—' }}</td>
                    <td>{{ $p->parcelles->count() }}</td>
                    <td>{{ number_format($p->parcelles->sum('superficie'), 1) }}</td>
                    <td>{{ $p->statut }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="footer">
        Document généré le {{ now()->format('d/m/Y à H:i') }} | GestAgri - Système de Gestion Agricole
    </div>
</body>
</html>
