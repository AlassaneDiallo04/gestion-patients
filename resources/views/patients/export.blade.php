<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Liste des patients</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #4CAF50;
            color: white;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
        }
        .date {
            text-align: right;
            margin-top: 20px;
            font-size: 12px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Liste des patients</h1>
        <p>Généré le {{ date('d/m/Y H:i') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Email</th>
                <th>Téléphone</th>
                <th>Date de création</th>
            </tr>
        </thead>
        <tbody>
            @forelse($patients as $patient)
            <tr>
                <td>{{ $patient->id }}</td>
                <td>{{ $patient->user->name ?? 'N/A' }}</td>
                <td>{{ $patient->user->email ?? 'N/A' }}</td>
                <td>{{ $patient->phone ?? 'N/A' }}</td>
                <td>{{ $patient->created_at->format('d/m/Y') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="5" style="text-align: center;">Aucun patient trouvé</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="date">
        <p>Total des patients : {{ $patients->count() }}</p>
    </div>
</body>
</html>
