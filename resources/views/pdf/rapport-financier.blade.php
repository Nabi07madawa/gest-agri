<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Rapport Financier - {{ $campagne }}</title>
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
        .stat { display: table-cell; text-align: center; padding: 12px; border: 1px solid #ddd; }
        .stat-revenu { background: #d4edda; }
        .stat-depense { background: #f8d7da; }
        .stat-benefice { background: #fff3cd; }
        .stat-val { font-size: 16px; font-weight: bold; }
        .stat-lbl { font-size: 9px; color: #666; }
        .text-green { color: #155724; }
        .text-red { color: #721c24; }
        .text-orange { color: #856404; }
        .footer { position: fixed; bottom: 0; left: 0; right: 0; text-align: center; font-size: 9px; color: #666; border-top: 2px solid #FF8200; padding: 10px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>RAPPORT FINANCIER</h1>
        <p>Campagne {{ $campagne }}</p>
    </div>
    <div class="logo-bar"></div>

    <div class="content">
        <div class="stats">
            <div class="stat stat-revenu">
                <div class="stat-val text-green">{{ number_format($revenus, 0, ',', ' ') }} FCFA</div>
                <div class="stat-lbl">Revenus</div>
            </div>
            <div class="stat stat-depense">
                <div class="stat-val text-red">{{ number_format($depenses, 0, ',', ' ') }} FCFA</div>
                <div class="stat-lbl">Dépenses</div>
            </div>
            <div class="stat stat-benefice">
                <div class="stat-val text-orange">{{ number_format($revenus - $depenses, 0, ',', ' ') }} FCFA</div>
                <div class="stat-lbl">Bénéfice</div>
            </div>
        </div>

        <div class="section-title">DÉTAIL DES OPÉRATIONS</div>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Date</th>
                    <th>Type</th>
                    <th>Description</th>
                    <th>Parcelle</th>
                    <th>Producteur</th>
                    <th>Montant (FCFA)</th>
                </tr>
            </thead>
            <tbody>
                @foreach($finances as $i => $f)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ \Carbon\Carbon::parse($f->date_operation)->format('d/m/Y') }}</td>
                    <td>{{ $f->type }}</td>
                    <td>{{ $f->description }}</td>
                    <td>{{ $f->parcelle->code ?? '' }}</td>
                    <td>{{ $f->parcelle->producteur->nom ?? '' }}</td>
                    <td style="text-align: right;">{{ number_format($f->montant, 0, ',', ' ') }}</td>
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
