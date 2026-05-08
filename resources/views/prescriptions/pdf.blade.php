<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Ordonnance médicale</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
            font-size: 14px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #333;
            padding-bottom: 20px;
        }
        .title {
            font-size: 24px;
            font-weight: bold;
            color: #2c3e50;
        }
        .subtitle {
            font-size: 12px;
            color: #7f8c8d;
            margin-top: 5px;
        }
        .info {
            margin-bottom: 30px;
            border: 1px solid #ddd;
            padding: 15px;
            border-radius: 8px;
        }
        .info-grid {
            display: flex;
            justify-content: space-between;
        }
        .info-left, .info-right {
            width: 48%;
        }
        .medications {
            margin-bottom: 30px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 15px 0;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }
        th {
            background-color: #f5f5f5;
            font-weight: bold;
        }
        .section-title {
            font-size: 16px;
            font-weight: bold;
            margin: 20px 0 10px 0;
            color: #2c3e50;
            border-left: 4px solid #27ae60;
            padding-left: 10px;
        }
        .signature {
            margin-top: 50px;
            text-align: right;
            border-top: 1px solid #ddd;
            padding-top: 20px;
        }
        .footer {
            margin-top: 40px;
            text-align: center;
            font-size: 11px;
            color: #95a5a6;
        }
        .validity {
            margin-top: 20px;
            font-style: italic;
            color: #e67e22;
        }
        p {
            line-height: 1.5;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="title">ORDONNANCE MÉDICALE</div>
        <div class="subtitle">Document médical confidentiel</div>
        <div class="subtitle">Établie le {{ $prescription->prescription_date->format('d/m/Y à H:i') }}</div>
    </div>

    <div class="info">
        <div class="info-grid">
            <div class="info-left">
                <p><strong>👤 PATIENT</strong></p>
                <p>Nom : {{ $prescription->patient->full_name }}</p>
                <p>Âge : {{ $prescription->patient->age }} ans</p>
                <p>Date naiss. : {{ $prescription->patient->birth_date->format('d/m/Y') }}</p>
                <p>Adresse : {{ $prescription->patient->address }}</p>
            </div>
            <div class="info-right">
                <p><strong>⚕️ MÉDECIN</strong></p>
                <p>Dr. {{ $prescription->medecin->full_name }}</p>
                <p>Spécialité : {{ $prescription->medecin->specialty }}</p>
                <p>Tél : {{ $prescription->medecin->phone }}</p>
                <p>Adresse : {{ $prescription->medecin->address }}</p>
            </div>
        </div>
    </div>

    <div class="medications">
        <div class="section-title">📋 MÉDICAMENTS PRESCRITS</div>
        <table>
            <thead>
                <tr>
                    <th>Médicament</th>
                    <th>Dosage</th>
                    <th>Durée du traitement</th>
                </tr>
            </thead>
            <tbody>
                @foreach($prescription->formatted_medications as $med)
                <tr>
                    <td>{{ $med['name'] }}</td>
                    <td>{{ $med['dosage'] }}</td>
                    <td>{{ $med['duration'] }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    @if($prescription->instructions)
    <div>
        <div class="section-title">📝 INSTRUCTIONS</div>
        <p>{{ $prescription->instructions }}</p>
    </div>
    @endif

    @if($prescription->observations)
    <div>
        <div class="section-title">📌 OBSERVATIONS</div>
        <p>{{ $prescription->observations }}</p>
    </div>
    @endif

    @if($prescription->validity_days)
    <div class="validity">
        <p>⚠️ Ordonnance valable {{ $prescription->validity_days }} jours à compter de la date d'émission.</p>
    </div>
    @endif

    <div class="signature">
        <p>Signature et cachet du médecin :</p>
        <p style="margin-top: 20px;">Dr. {{ $prescription->medecin->full_name }}</p>
        <p style="margin-top: 5px;">_________________________</p>
    </div>

    <div class="footer">
        <p>Document généré par Gestion Patients - Application de gestion médicale</p>
        <p>Ce document a une valeur médicale et doit être conservé par le patient.</p>
    </div>
</body>
</html>
