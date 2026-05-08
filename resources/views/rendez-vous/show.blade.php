@extends('layouts.app')

@section('title', 'Détails du rendez-vous')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Détails du rendez-vous</h1>
        <div class="space-x-2">
            <!-- CORRECTION: utiliser $rendez_vou au lieu de $rendezVous -->
            <a href="{{ route('rendez-vous.edit', $rendez_vou) }}" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg transition">
                <i class="fas fa-edit mr-2"></i>Modifier
            </a>
            <a href="{{ route('rendez-vous.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg transition">
                <i class="fas fa-arrow-left mr-2"></i>Retour
            </a>
            <form action="{{ route('rendez-vous.destroy', $rendez_vou) }}" method="POST" onsubmit="return confirm('Supprimer définitivement ?')" class="inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg">
                    <i class="fas fa-trash mr-2"></i>Supprimer
                </button>
            </form>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="space-y-3">
            <p><strong class="text-gray-700">Patient :</strong> {{ $rendez_vou->patient->full_name }}</p>
            <p><strong class="text-gray-700">Médecin :</strong> Dr. {{ $rendez_vou->medecin->full_name }}</p>
            <p><strong class="text-gray-700">Spécialité :</strong> {{ $rendez_vou->medecin->specialty }}</p>
        </div>
        <div class="space-y-3">
            <p><strong class="text-gray-700">Date :</strong> {{ \Carbon\Carbon::parse($rendez_vou->appointment_date)->format('d/m/Y') }}</p>
            <p><strong class="text-gray-700">Heure :</strong> {{ \Carbon\Carbon::parse($rendez_vou->appointment_date)->format('H:i') }}</p>
            <p><strong class="text-gray-700">Statut :</strong>
                @if($rendez_vou->status == 'scheduled')
                    <span class="px-2 py-1 rounded-full text-xs bg-yellow-100 text-yellow-800">Programmé</span>
                @elseif($rendez_vou->status == 'completed')
                    <span class="px-2 py-1 rounded-full text-xs bg-green-100 text-green-800">Effectué</span>
                @else
                    <span class="px-2 py-1 rounded-full text-xs bg-red-100 text-red-800">Annulé</span>
                @endif
            </p>
        </div>
        @if($rendez_vou->reason)
        <div class="col-span-2">
            <p><strong class="text-gray-700">Motif :</strong> {{ $rendez_vou->reason }}</p>
        </div>
        @endif
    </div>

    @if($rendez_vou->consultation)
    <div class="mt-6 pt-6 border-t border-gray-200">
        <h2 class="text-lg font-bold text-gray-800 mb-3">Consultation associée</h2>
        <p><strong>Date :</strong> {{ \Carbon\Carbon::parse($rendez_vou->consultation->consultation_date)->format('d/m/Y') }}</p>
        <p><strong>Diagnostic :</strong> {{ $rendez_vou->consultation->diagnosis }}</p>
    </div>
    @endif
</div>
@endsection
