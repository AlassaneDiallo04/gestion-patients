@extends('layouts.app')

@section('title', 'Ajouter un document')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">
        <i class="fas fa-upload mr-2 text-blue-600"></i>Ajouter un document
    </h1>

    <form action="{{ route('documents.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-gray-700 font-medium mb-2">Patient *</label>
                <select name="patient_id" required class="w-full px-3 py-2 border rounded-lg">
                    <option value="">Sélectionner</option>
                    @foreach($patients as $patient)
                        <option value="{{ $patient->id }}" {{ $selectedPatient == $patient->id ? 'selected' : '' }}>{{ $patient->full_name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-gray-700 font-medium mb-2">Type *</label>
                <select name="type" required class="w-full px-3 py-2 border rounded-lg">
                    <option value="">Sélectionner</option>
                    @foreach($types as $key => $label)
                        <option value="{{ $key }}">{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-gray-700 font-medium mb-2">Titre *</label>
                <input type="text" name="title" required class="w-full px-3 py-2 border rounded-lg">
            </div>

            <div>
                <label class="block text-gray-700 font-medium mb-2">Date du document *</label>
                <input type="date" name="document_date" required class="w-full px-3 py-2 border rounded-lg">
            </div>

            <div>
                <label class="block text-gray-700 font-medium mb-2">Fichier * (PDF, JPG, PNG)</label>
                <input type="file" name="document" accept=".pdf,.jpg,.jpeg,.png" required class="w-full px-3 py-2 border rounded-lg">
                <p class="text-xs text-gray-500 mt-1">Taille max: 5MB</p>
            </div>

            <div class="col-span-2">
                <label class="block text-gray-700 font-medium mb-2">Description</label>
                <textarea name="description" rows="3" class="w-full px-3 py-2 border rounded-lg"></textarea>
            </div>
        </div>

        <div class="mt-6 flex justify-end space-x-3">
            <a href="{{ route('documents.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded-lg">Annuler</a>
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg">Enregistrer</button>
        </div>
    </form>
</div>
@endsection
