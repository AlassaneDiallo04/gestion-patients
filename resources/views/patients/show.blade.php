@extends('layouts.app')

@section('title', 'Détails du patient')

@section('content')
<div class="space-y-6">
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex justify-between items-start">
            <div class="flex items-center space-x-4">
                @if($patient->photo)
                    <img src="{{ Storage::url($patient->photo) }}" class="w-24 h-24 rounded-full object-cover">
                @else
                    <div class="w-24 h-24 rounded-full bg-blue-100 flex items-center justify-center">
                        <i class="fas fa-user text-4xl text-blue-600"></i>
                    </div>
                @endif
                <div>
                    <h1 class="text-3xl font-bold text-gray-800">{{ $patient->full_name }}</h1>
                    <p class="text-gray-600">{{ $patient->age }} ans • {{ $patient->gender == 'male' ? 'Homme' : 'Femme' }}</p>
                </div>
            </div>
            <div class="space-x-2">
                <a href="{{ route('patients.edit', $patient) }}" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg">
                    <i class="fas fa-edit mr-2"></i>Modifier
                </a>
                <a href="{{ route('patients.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg">
                    <i class="fas fa-arrow-left mr-2"></i>Retour
                </a>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-xl font-bold text-gray-800 mb-4">Informations personnelles</h2>
            <div class="space-y-3">
                <p><strong>Email:</strong> {{ $patient->user->email }}</p>
                <p><strong>Téléphone:</strong> {{ $patient->phone }}</p>
                <p><strong>Adresse:</strong> {{ $patient->address }}</p>
                <p><strong>Date de naissance:</strong> {{ $patient->birth_date->format('d/m/Y') }}</p>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-xl font-bold text-gray-800 mb-4">Informations médicales</h2>
            <div class="space-y-3">
                <p><strong>Antécédents médicaux:</strong> {{ $patient->medical_history ?: 'Aucun' }}</p>
                <p><strong>Allergies:</strong> {{ $patient->allergies ?: 'Aucune' }}</p>
                <p><strong>Traitements en cours:</strong> {{ $patient->current_treatments ?: 'Aucun' }}</p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-xl font-bold text-gray-800 mb-4">Rendez-vous</h2>
        <div class="overflow-x-auto">
            <table class="min-w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-2">Date</th>
                        <th class="px-4 py-2">Médecin</th>
                        <th class="px-4 py-2">Statut</th>
                        <th class="px-4 py-2">Motif</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($patient->rendezVous as $rdv)
                    <tr>
                        <td class="px-4 py-2">{{ $rdv->appointment_date->format('d/m/Y H:i') }}</td>
                        <td class="px-4 py-2">{{ $rdv->medecin->full_name }}</td>
                        <td class="px-4 py-2">
                            <span class="px-2 py-1 rounded-full text-xs
                                {{ $rdv->status == 'scheduled' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                {{ $rdv->status == 'completed' ? 'bg-green-100 text-green-800' : '' }}
                                {{ $rdv->status == 'cancelled' ? 'bg-red-100 text-red-800' : '' }}">
                                {{ $rdv->status }}
                            </span>
                        </td>
                        <td class="px-4 py-2">{{ $rdv->reason ?: '-' }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="text-center py-4">Aucun rendez-vous</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
