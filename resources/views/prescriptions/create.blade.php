@extends('layouts.app')

@section('title', 'Nouvelle ordonnance')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <h1 class="text-2xl font-bold text-green-800 mb-6">
        <i class="fas fa-prescription-bottle mr-2 text-Black"></i>Nouvelle ordonnance
    </h1>

    <form action="{{ route('admin.prescriptions.store') }}" method="POST" id="prescriptionForm">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div>
                <label class="block text-gray-700 font-medium mb-2">Patient *</label>
                <select name="patient_id" id="patient_id" required class="w-full px-3 py-2 border rounded-lg">
                    <option value="">Sélectionner un patient</option>
                    @foreach($patients as $patient)
                        <option value="{{ $patient->id }}" {{ $selectedPatient == $patient->id ? 'selected' : '' }}>
                            {{ $patient->full_name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-gray-700 font-medium mb-2">Médecin *</label>
                <select name="medecin_id" required class="w-full px-3 py-2 border rounded-lg">
                    <option value="">Sélectionner un médecin</option>
                    @foreach($medecins as $medecin)
                        <option value="{{ $medecin->id }}">
                            Dr. {{ $medecin->first_name }} {{ $medecin->last_name }} - {{ $medecin->specialty }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-gray-700 font-medium mb-2">Consultation associée</label>
                <select name="consultation_id" class="w-full px-3 py-2 border rounded-lg">
                    <option value="">Aucune</option>
                    @foreach($consultations as $consultation)
                        <option value="{{ $consultation->id }}">
                            {{ $consultation->patient->full_name }} - {{ $consultation->consultation_date->format('d/m/Y') }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-gray-700 font-medium mb-2">Validité (jours)</label>
                <input type="number" name="validity_days" placeholder="30" class="w-full px-3 py-2 border rounded-lg">
            </div>
        </div>

        <!-- Liste des médicaments -->
        <div class="mb-6">
            <div class="flex justify-between items-center mb-3">
                <label class="block text-gray-700 font-medium">Médicaments *</label>
                <button type="button" onclick="addMedication()" class="bg-blue-500 text-white px-3 py-1 rounded text-sm">
                    <i class="fas fa-plus mr-1"></i>Ajouter un médicament
                </button>
            </div>

            <div id="medicationsList" class="space-y-3">
                <div class="medication-item grid grid-cols-1 md:grid-cols-4 gap-3 p-3 border rounded-lg">
                    <input type="text" name="medications[0][name]" placeholder="Nom du médicament" required class="px-3 py-2 border rounded">
                    <input type="text" name="medications[0][dosage]" placeholder="Dosage (ex: 500mg)" required class="px-3 py-2 border rounded">
                    <input type="text" name="medications[0][duration]" placeholder="Durée (ex: 7 jours)" required class="px-3 py-2 border rounded">
                    <button type="button" onclick="this.closest('.medication-item').remove()" class="bg-red-500 text-white px-2 rounded">
                        <i class="fas fa-trash"></i> Supprimer
                    </button>
                </div>
            </div>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-medium mb-2">Instructions</label>
            <textarea name="instructions" rows="3" class="w-full px-3 py-2 border rounded-lg" placeholder="Mode d'emploi, précautions..."></textarea>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-medium mb-2">Observations</label>
            <textarea name="observations" rows="2" class="w-full px-3 py-2 border rounded-lg" placeholder="Informations complémentaires..."></textarea>
        </div>

        <div class="flex justify-end space-x-3">
            <a href="{{ route('admin.prescriptions.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded-lg">Annuler</a>
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg">Enregistrer</button>
        </div>
    </form>
</div>

<script>
    let medicationCount = 1;

    function addMedication() {
        const html = `
            <div class="medication-item grid grid-cols-1 md:grid-cols-4 gap-3 p-3 border rounded-lg">
                <input type="text" name="medications[${medicationCount}][name]" placeholder="Nom du médicament" required class="px-3 py-2 border rounded">
                <input type="text" name="medications[${medicationCount}][dosage]" placeholder="Dosage" required class="px-3 py-2 border rounded">
                <input type="text" name="medications[${medicationCount}][duration]" placeholder="Durée" required class="px-3 py-2 border rounded">
                <button type="button" onclick="this.closest('.medication-item').remove()" class="bg-red-500 text-white px-2 rounded">
                    <i class="fas fa-trash"></i> Supprimer
                </button>
            </div>
        `;
        document.getElementById('medicationsList').insertAdjacentHTML('beforeend', html);
        medicationCount++;
    }
</script>
@endsection
