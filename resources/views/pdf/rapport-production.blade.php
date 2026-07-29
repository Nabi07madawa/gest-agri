<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Rapport de Production - {{ $campagne }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #333; }
        .header { background: #009A44; color: white; padding: 20px; text-align: center; }
        .header h1 { font-size: 20px; margin-bottom: 5px; }
        .logo-bar { background: #FF8200; height: 4px; }
        .content { padding: 20px; }
        .section-title { background: #f0f9f4; border-left: 4px solid #009A44; padding: 8px 12px; font-size: 13px; font-weight: bold; color: #009A44; margin: 15px 0 10px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 15px; }
        th, td { padding: 7px 10px; border: 1px solid #ddd; text-align: left; }
        th { background: #009A44; color: white; font-size: 10px; }
        tr:nth-child(even) { background: #f9f9f9; }
        .stats { display: table; width: 100%; margin-bottom: 15px; }
        .stat { display: table-cell; text-align: center; padding: 12px; background: #f0f9f4; border: 1px solid #ddd; }
        .stat-val { font-size: 16px; font-weight: bold; color: #009A44; }
        .stat-lbl { font-size: 9px; color: #666; }
        .footer { position: fixed; bottom: 0; left: 0; right: 0; text-align: center; font-size: 9px; color: #666; border-top: 2px solid #FF8200; padding: 10px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>RAPPORT DE PRODUCTION</h1>
        <p>Campagne {{ $campagne }}</p>
    </div>
    <div class="logo-bar"></div>

    <div class="content">
        <div class="stats">
            <div class="stat">
                <div class="stat-val">{{ $productions->count() }}</div>
                <div class="stat-lbl">Récoltes</div>
            </div>
            <div class="stat">
                <div class="stat-val">{{ number_format($productions->sum('quantite'), 0, ',', ' ') }} kg</div>
                <div class="stat-lbl">Production totale</div>
            </div>
            <div class="stat">
                <div class="stat-val">{{ $productions->pluck('parcelle.producteur')->unique('id')->count() }}</div>
                <div class="stat-lbl">Producteurs</div>
            </div>
        </div>

        <div class="section-title">DÉTAIL DES PRODUCTIONS</div>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Producteur</th>
                    <th>Parcelle</th>
                    <th>Culture</th>
                    <th>Quantité</th>
                    <th>Unité</th>
                    <th>Date récolte</th>
                </tr>
            </thead>
            <tbody>
                @foreach($productions as $i => $prod)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $prod->parcelle->producteur->nom ?? '' }} {{ $prod->parcelle->producteur->prenom ?? '' }}</td>
                    <td>{{ $prod->parcelle->code ?? '' }}</td>
                    <td>{{ $prod->parcelle->culture ?? '' }}</td>
                    <td>{{ number_format($prod->quantite, 0, ',', ' ') }}</td>
                    <td>{{ $prod->unite }}</td>
                    <td>{{ \Carbon\Carbon::parse($prod->date_recolte)->format('d/m/Y') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="footer">
        GestAgri - Rapport généré le {{ now()->format('d/m/Y à H:i') }} | Campagne {{ $campagne }}
    </div>
</body>
</html>
