<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Rapport Détaillé Jour par Jour</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #1e293b; }
        h1 { font-size: 16px; margin: 0 0 3px 0; color: #0f172a; }
        .meta { font-size: 9.5px; color: #64748b; margin-bottom: 14px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #cbd5e1; padding: 6px 8px; }
        th { background: #0f172a; color: #ffffff; font-size: 9px; text-transform: uppercase; text-align: right; }
        th.left, td.left { text-align: left; }
        td { text-align: right; }
        tfoot th { background: #f1f5f9; color: #0f172a; font-size: 9.5px; }
        .total-col { font-weight: bold; background: #fff7ed; color: #c2410c; }
    </style>
</head>
<body>
    <h1>{{ strtoupper($restaurant?->name ?? 'GLACE ROYALE') }} — Ventes Détaillées Jour par Jour</h1>
    <div class="meta">
        Période : du {{ \Carbon\Carbon::parse($data['from'])->format('d/m/Y') }} au {{ \Carbon\Carbon::parse($data['to'])->format('d/m/Y') }}
        • Généré le {{ now()->format('d/m/Y à H:i') }}
    </div>

    <table>
        <thead>
            <tr>
                <th class="left">Date</th>
                <th>Cmd</th>
                <th>Nourriture (Cuisine)</th>
                <th>Glaces</th>
                <th>Boissons alcoolisées</th>
                <th>Boissons sucrées</th>
                <th>Boissons autres (Eau, Thé, Café)</th>
                <th>Total Jour</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($data['days'] as $day)
                <tr>
                    <td class="left"><strong>{{ $day['label'] }}</strong></td>
                    <td>{{ $day['orders_count'] }}</td>
                    <td>{{ number_format($day['nourriture'], 0, ',', ' ') }} F</td>
                    <td>{{ number_format($day['glaces'], 0, ',', ' ') }} F</td>
                    <td>{{ number_format($day['boissons_alcoolisees'], 0, ',', ' ') }} F</td>
                    <td>{{ number_format($day['boissons_sucrees'], 0, ',', ' ') }} F</td>
                    <td>{{ number_format($day['boissons_autres'], 0, ',', ' ') }} F</td>
                    <td class="total-col">{{ number_format($day['total'], 0, ',', ' ') }} F</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <th class="left">TOTAL PÉRIODE</th>
                <th>{{ $data['totals']['orders_count'] }}</th>
                <th>{{ number_format($data['totals']['nourriture'], 0, ',', ' ') }} F</th>
                <th>{{ number_format($data['totals']['glaces'], 0, ',', ' ') }} F</th>
                <th>{{ number_format($data['totals']['boissons_alcoolisees'], 0, ',', ' ') }} F</th>
                <th>{{ number_format($data['totals']['boissons_sucrees'], 0, ',', ' ') }} F</th>
                <th>{{ number_format($data['totals']['boissons_autres'], 0, ',', ' ') }} F</th>
                <th class="total-col">{{ number_format($data['totals']['total'], 0, ',', ' ') }} F</th>
            </tr>
        </tfoot>
    </table>
</body>
</html>
