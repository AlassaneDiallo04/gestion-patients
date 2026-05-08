@extends('layouts.app')

@section('title', 'Modifier le rendez-vous')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Modifier le rendez-vous</h1>
        <a href="{{ route('rendez-vous.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg transition">
            <i class="fas fa-arrow-left mr-2"></i>Retour
        </a>
    </div>

    <form action="{{ route('rendez-vous.update', $rendez_vou) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-gray-700 font-medium mb-2">Patient *</label>
                <select name="patient_id" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                    <option value="">Sélectionner un patient</option>
                    @foreach($patients as $patient)
                        <option value="{{ $patient->id }}" {{ $rendez_vou->patient_id == $patient->id ? 'selected' : '' }}>
                            {{ $patient->first_name }} {{ $patient->last_name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-gray-700 font-medium mb-2">Médecin *</label>
                <select name="medecin_id" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                    <option value="">Sélectionner un médecin</option>
                    @foreach($medecins as $medecin)
                        <option value="{{ $medecin->id }}" {{ $rendez_vou->medecin_id == $medecin->id ? 'selected' : '' }}>
                            Dr. {{ $medecin->first_name }} {{ $medecin->last_name }} - {{ $medecin->specialty }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-gray-700 font-medium mb-2">Date et heure *</label>
                <input type="datetime-local"
                       name="appointment_date"
                       value="{{ \Carbon\Carbon::parse($rendez_vou->appointment_date)->format('Y-m-d\TH:i') }}"
                       required
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
            </div>

            <div>
                <label class="block text-gray-700 font-medium mb-2">Statut *</label>
                <select name="status" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                    <option value="scheduled" {{ $rendez_vou->status == 'scheduled' ? 'selected' : '' }}>Programmé</option>
                    <option value="completed" {{ $rendez_vou->status == 'completed' ? 'selected' : '' }}>Effectué</option>
                    <option value="cancelled" {{ $rendez_vou->status == 'cancelled' ? 'selected' : '' }}>Annulé</option>
                </select>
            </div>

            <div class="col-span-2">
                <label class="block text-gray-700 font-medium mb-2">Motif</label>
                <textarea name="reason" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">{{ $rendez_vou->reason }}</textarea>
            </div>
        </div>

        <div class="mt-6 flex justify-end space-x-3">
            <a href="{{ route('rendez-vous.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg transition">
                Annuler
            </a>
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition">
                <i class="fas fa-save mr-2"></i>Mettre à jour
            </button>
        </div>
    </form>
</div>
@endsection
