<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Bon de Transport {{ $bon->numero }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #1f2937; }
        .header { border-bottom: 2px solid #1e3a8a; padding-bottom: 12px; margin-bottom: 20px; }
        .title { font-size: 20px; font-weight: bold; color: #1e3a8a; }
        .subtitle { font-size: 11px; color: #6b7280; }
        .box { border: 1px solid #d1d5db; padding: 12px; margin-bottom: 16px; border-radius: 4px; }
        .box h3 { margin: 0 0 8px 0; font-size: 13px; color: #1e3a8a; text-transform: uppercase; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #d1d5db; padding: 8px; text-align: left; }
        th { background-color: #f3f4f6; }
        .signatures { margin-top: 40px; width: 100%; }
        .signatures td { border: 1px solid #d1d5db; height: 80px; vertical-align: top; width: 50%; }
    </style>
</head>
<body>
<div class="header">
    <div class="title">BON DE TRANSPORT / MOUVEMENT MINERAI</div>
    <div class="subtitle">Vercorium Extraction & Modélisation (VEM) — Siège social : Zone Artisanale, 26000 Valence</div>
    <p><strong>Numéro de bon :</strong> {{ $bon->numero }} | <strong>Généré le :</strong> {{ $bon->genere_at->format('d/m/Y à H:i') }}</p>
</div>

<div class="box">
    <h3>Informations du transporteur</h3>
    <p><strong>Prestataire :</strong> {{ $mouvement->transporteur?->nom ?? 'Transport interne VEM' }}</p>
    <p><strong>Contact :</strong> {{ $mouvement->transporteur?->telephone ?? 'N/A' }} — {{ $mouvement->transporteur?->email ?? '' }}</p>
</div>

<div class="box">
    <h3>Détails de la cargaison</h3>
    <table>
        <thead>
        <tr>
            <th>Date prévue</th>
            <th>Nature opération</th>
            <th>Origine</th>
            <th>Destination</th>
            <th>Volume brut</th>
            <th>Statut</th>
        </tr>
        </thead>
        <tbody>
        <tr>
            <td>{{ $mouvement->date_mouvement->format('d/m/Y') }}</td>
            <td>{{ ucfirst($mouvement->type) }}</td>
            <td>{{ $mouvement->origine }}</td>
            <td>{{ $mouvement->destination ?: 'Stockage Vercors' }}</td>
            <td><strong>{{ number_format($mouvement->volume_tonnes, 2, ',', ' ') }} tonnes</strong></td>
            <td>{{ str_replace('_', ' ', ucfirst($mouvement->statut)) }}</td>
        </tr>
        </tbody>
    </table>
</div>

<p><strong>Responsable logistique émetteur :</strong> {{ $mouvement->utilisateur->name }}</p>

<table class="signatures">
    <tr>
        <td><strong>Visa Chef de site / Expéditeur :</strong></td>
        <td><strong>Visa Chauffeur / Réceptionnaire :</strong></td>
    </tr>
</table>
</body>
</html>
