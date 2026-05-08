@extends('layouts.app')

@section('title', 'Nouveau rendez-vous')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <h1 class="text-2xl font-bold mb-6">Prendre un rendez-vous</h1>
    <form action="{{ route('rendez-vous.store') }}" method="POST">
        @csrf
        <div class="space-y-4">
            <div>
                <label>Patient *</label>
                <select name="patient_id" required class="w-full px-3 py-2 border rounded-lg">
                    <option value="">Sélectionner un patient</option>
                    @foreach($patients as $patient)
                        <option value="{{ $patient->id }}">{{ $patient->full_name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label>Médecin *</label>
                <select name="medecin_id" required class="w-full px-3 py-2 border rounded-lg">
                    <option value="">Sélectionner un médecin</option>
                    @foreach($medecins as $medecin)
                        <option value="{{ $medecin->id }}">Dr. {{ $medecin->full_name }} - {{ $medecin->specialty }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label>Date et heure *</label>
                <input type="datetime-local" name="appointment_date" required class="w-full px-3 py-2 border rounded-lg">
            </div>
            <div>
                <label>Motif</label>
                <textarea name="reason" rows="3" class="w-full px-3 py-2 border rounded-lg"></textarea>
            </div>
        </div>
        <div class="mt-6 flex justify-end space-x-3">
            <a href="{{ route('rendez-vous.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded-lg">Annuler</a>
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg">Enregistrer</button>
        </div>
    </form>
</div>
@endsection
