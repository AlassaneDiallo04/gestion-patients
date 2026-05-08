@extends('layouts.app')

@section('title', 'Détail ordonnance')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">
            <i class="fas fa-prescription-bottle mr-2 text-green-600"></i>Ordonnance
        </h1>
        <div class="space-x-2">
            <a href="{{ route('admin.prescriptions.edit', $prescription) }}" class="bg-green-500 text-white px-4 py-2 rounded-lg">
                <i class="fas fa-edit mr-2"></i>Modifier
            </a>
            <a href="{{ route('admin.prescriptions.print', $prescription) }}" target="_blank" class="bg-purple-500 text-white px-4 py-2 rounded-lg">
                <i class="fas fa-print mr-2"></i>Imprimer
            </a>
            <a href="{{ route('admin.prescriptions.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded-lg">
                <i class="fas fa-arrow-left mr-2"></i>Retour
            </a>
        </div>
    </div>

    <div class="border-b pb-4 mb-4">
        <div class="text-center mb-4">
            <h2 class="text-xl font-bold">ORDONNANCE MÉDICALE</h2>
            <p>Établie le {{ $prescription->prescription_date->format('d/m/Y') }}</p>
        </div>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <p><strong>Patient :</strong> {{ $prescription->patient->full_name }}</p>
                <p><strong>Âge :</strong> {{ $prescription->patient->age }} ans</p>
                <p><strong>Adresse :</strong> {{ $prescription->patient->address }}</p>
            </div>
            <div>
                <p><strong>Médecin :</strong> Dr. {{ $prescription->medecin->full_name }}</p>
                <p><strong>Spécialité :</strong> {{ $prescription->medecin->specialty }}</p>
                <p><strong>Téléphone :</strong> {{ $prescription->medecin->phone }}</p>
            </div>
        </div>
    </div>

    <div class="mb-4">
        <h3 class="font-bold text-lg mb-3">Médicaments prescrits :</h3>
        <table class="min-w-full border">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-2 border">Médicament</th>
                    <th class="px-4 py-2 border">Dosage</th>
                    <th class="px-4 py-2 border">Durée</th>
                </tr>
            </thead>
            <tbody>
                @foreach($prescription->formatted_medications as $med)
                <tr>
                    <td class="px-4 py-2 border">{{ $med['name'] }}</td>
                    <td class="px-4 py-2 border">{{ $med['dosage'] }}</td>
                    <td class="px-4 py-2 border">{{ $med['duration'] }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    @if($prescription->instructions)
    <div class="mb-4">
        <h3 class="font-bold">Instructions :</h3>
        <p class="mt-1">{{ $prescription->instructions }}</p>
    </div>
    @endif

    @if($prescription->observations)
    <div class="mb-4">
        <h3 class="font-bold">Observations :</h3>
        <p class="mt-1">{{ $prescription->observations }}</p>
    </div>
    @endif

    @if($prescription->validity_days)
    <div class="mt-4 text-sm text-gray-500">
        <p>Ordonnance valable {{ $prescription->validity_days }} jours</p>
    </div>
    @endif

    <div class="mt-8 pt-4 border-t text-right">
        <p>Signature du médecin :</p>
        <p class="mt-2 font-bold">Dr. {{ $prescription->medecin->full_name }}</p>
    </div>
</div>
@endsection
