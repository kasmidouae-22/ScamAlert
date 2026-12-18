
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">

    <title>Rapport Statistique - ScamAlert</title>

    <style>
        @page {
            margin: 35px 40px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            color: #263247;
            font-size: 12px;
            line-height: 1.6;
        }

        .header {
            background-color: #172554;
            color: white;
            padding: 22px;
            text-align: center;
            border-radius: 8px;
        }

        .header h1 {
            margin: 0;
            font-size: 25px;
            letter-spacing: 1px;
        }

        .header p {
            margin: 5px 0 0;
            color: #dbeafe;
        }

        .subtitle {
            text-align: center;
            margin: 20px 0;
            color: #64748b;
        }

        .section-title {
            color: #172554;
            font-size: 16px;
            border-bottom: 2px solid #06b6d4;
            padding-bottom: 7px;
            margin-top: 25px;
            margin-bottom: 12px;
        }

        .stats-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }

        .stats-table td,
        .stats-table th {
            border: 1px solid #dbe3ef;
            padding: 10px;
            text-align: left;
        }

        .stats-table th {
            background-color: #eef2ff;
            color: #172554;
        }

        .stat-value {
            font-weight: bold;
            font-size: 16px;
            color: #0891b2;
        }

        .high {
            color: #dc2626;
            font-weight: bold;
        }

        .medium {
            color: #d97706;
            font-weight: bold;
        }

        .low {
            color: #16a34a;
            font-weight: bold;
        }

        .footer {
            margin-top: 35px;
            padding-top: 12px;
            border-top: 1px solid #dbe3ef;
            text-align: center;
            color: #64748b;
            font-size: 10px;
        }

        .period {
            background-color: #ecfeff;
            border: 1px solid #a5f3fc;
            padding: 12px;
            text-align: center;
            margin-bottom: 20px;
        }
    </style>
</head>

<body>

    {{-- En-tête du rapport --}}
    <div class="header">
        <h1>ScamAlert</h1>
        <p>Plateforme de signalement et de prévention des arnaques numériques</p>
    </div>

    <div class="subtitle">
        <h2>Rapport statistique du tableau de bord</h2>
        <p>Généré le : {{ $now->format('d/m/Y à H:i') }}</p>
    </div>

    {{-- Période sélectionnée --}}
    <div class="period">
        <strong>Période analysée :</strong>
        {{ $periodLabels[$period] }}

        <br>

        <strong>Depuis le :</strong>
        {{ $startDate->format('d/m/Y') }}
    </div>

    {{-- Statistiques générales --}}
    <h3 class="section-title">1. Statistiques générales</h3>

    <table class="stats-table">
        <tr>
            <th>Indicateur</th>
            <th>Valeur</th>
        </tr>

        <tr>
            <td>Nombre total d'utilisateurs</td>
            <td class="stat-value">{{ $totalUsers }}</td>
        </tr>

        <tr>
            <td>Nombre de signalements</td>
            <td class="stat-value">{{ $totalReports }}</td>
        </tr>

        <tr>
            <td>Signalements en attente</td>
            <td class="stat-value">{{ $pendingReports }}</td>
        </tr>

        <tr>
            <td>Conseils de sécurité publiés</td>
            <td class="stat-value">{{ $totalTips }}</td>
        </tr>
    </table>

    {{-- Répartition des risques --}}
    <h3 class="section-title">2. Répartition par niveau de risque</h3>

    <table class="stats-table">
        <tr>
            <th>Niveau de risque</th>
            <th>Nombre</th>
        </tr>

        <tr>
            <td class="high">Risque élevé</td>
            <td>{{ $riskDistribution['high'] }}</td>
        </tr>

        <tr>
            <td class="medium">Risque moyen</td>
            <td>{{ $riskDistribution['medium'] }}</td>
        </tr>

        <tr>
            <td class="low">Risque faible</td>
            <td>{{ $riskDistribution['low'] }}</td>
        </tr>
    </table>

    {{-- Répartition des statuts --}}
    <h3 class="section-title">3. Répartition par statut</h3>

    <table class="stats-table">
        <tr>
            <th>Statut</th>
            <th>Nombre</th>
        </tr>

        <tr>
            <td>En attente (Pending)</td>
            <td>{{ $statusDistribution['pending'] }}</td>
        </tr>

        <tr>
            <td>Approuvés (Approved)</td>
            <td>{{ $statusDistribution['approved'] }}</td>
        </tr>

        <tr>
            <td>Rejetés (Rejected)</td>
            <td>{{ $statusDistribution['rejected'] }}</td>
        </tr>
    </table>

    {{-- Évolution des signalements --}}
    <h3 class="section-title">4. Évolution des signalements</h3>

    <table class="stats-table">
        <tr>
            <th>Période</th>
            <th>Nombre de signalements</th>
        </tr>

        @foreach($monthlyReports as $item)
            <tr>
                <td>{{ $item['label'] }}</td>
                <td>{{ $item['count'] }}</td>
            </tr>
        @endforeach
    </table>

    {{-- Pied de page --}}
    <div class="footer">
        <p>ScamAlert - Rapport généré automatiquement.</p>
        <p>Document réservé à l'administration.</p>
    </div>

</body>
</html>
