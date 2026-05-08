@extends('layouts.app')

@section('title', 'Nouvelle consultation')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <h1 class="text-2xl font-bold mb-6">Nouvelle consultation</h1>
    <form action="{{ route('consultations.store') }}" method="POST">
        @csrf
        <div class="grid grid-cols-2 gap-6">
            <div><label>Patient *</label><select name="patient_id" required class="w-full px-3 py-2 border rounded-lg">@foreach($patients as $p)<option value="{{ $p->id }}">{{ $p->full_name }}</option>@endforeach</select></div>
            <div><label>Médecin *</label><select name="medecin_id" required class="w-full px-3 py-2 border rounded-lg">@foreach($medecins as $m)<option value="{{ $m->id }}">{{ $m->full_name }}</option>@endforeach</select></div>
            <div><label>Date *</label><input type="date" name="consultation_date" required class="w-full px-3 py-2 border rounded-lg"></div>
            <div><label>Rendez-vous associé</label><select name="rendez_vous_id" class="w-full px-3 py-2 border rounded-lg"><option value="">Aucun</option>@foreach($rendezVous as $rdv)<option value="{{ $rdv->id }}">{{ $rdv->patient->full_name }} - {{ $rdv->appointment_date->format('d/m/Y') }}</option>@endforeach</select></div>
            <div class="col-span-2"><label>Diagnostic *</label><textarea name="diagnosis" rows="3" required class="w-full px-3 py-2 border rounded-lg"></textarea></div>
            <div class="col-span-2"><label>Prescription</label><textarea name="prescription" rows="3" class="w-full px-3 py-2 border rounded-lg"></textarea></div>
            <div class="col-span-2"><label>Notes</label><textarea name="notes" rows="3" class="w-full px-3 py-2 border rounded-lg"></textarea></div>
        </div>
        <div class="mt-6 flex justify-end space-x-3">
            <a href="{{ route('consultations.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded-lg">Annuler</a>
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg">Enregistrer</button>
        </div>
    </form>
</div>
@endsection
