@extends('layouts.app')

@section('title', 'Détails consultation')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <div class="flex justify-between items-start mb-6">
        <h1 class="text-2xl font-bold">Détails de la consultation</h1>
        <div class="space-x-2">
            <a href="{{ route('consultations.edit', $consultation) }}" class="bg-green-500 text-white px-4 py-2 rounded-lg">Modifier</a>
            <a href="{{ route('consultations.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded-lg">Retour</a>
        </div>
    </div>

    <div class="grid grid-cols-2 gap-6">
        <div><strong>Patient:</strong> {{ $consultation->patient->full_name }}</div>
        <div><strong>Médecin:</strong> {{ $consultation->medecin->full_name }}</div>
        <div><strong>Date:</strong> {{ $consultation->consultation_date->format('d/m/Y') }}</div>
        <div><strong>Rendez-vous:</strong> {{ $consultation->rendezVous ? $consultation->rendezVous->appointment_date->format('d/m/Y') : 'Non associé' }}</div>
        <div class="col-span-2"><strong>Diagnostic:</strong><br>{{ $consultation->diagnosis }}</div>
        <div class="col-span-2"><strong>Prescription:</strong><br>{{ $consultation->prescription ?: 'Aucune' }}</div>
        <div class="col-span-2"><strong>Notes:</strong><br>{{ $consultation->notes ?: 'Aucune' }}</div>
    </div>
</div>
@endsection
