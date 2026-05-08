@extends('layouts.app')

@section('title', 'Modifier le patient')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Modifier le patient</h1>

    <form action="{{ route('patients.update', $patient) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-gray-700 font-medium mb-2">Prénom *</label>
                <input type="text" name="first_name" value="{{ $patient->first_name }}" required class="w-full px-3 py-2 border border-gray-300 rounded-lg">
            </div>

            <div>
                <label class="block text-gray-700 font-medium mb-2">Nom *</label>
                <input type="text" name="last_name" value="{{ $patient->last_name }}" required class="w-full px-3 py-2 border border-gray-300 rounded-lg">
            </div>

            <div>
                <label class="block text-gray-700 font-medium mb-2">Email *</label>
                <input type="email" name="email" value="{{ $patient->user->email }}" required class="w-full px-3 py-2 border border-gray-300 rounded-lg">
            </div>

            <div>
                <label class="block text-gray-700 font-medium mb-2">Date de naissance *</label>
                <input type="date" name="birth_date" value="{{ $patient->birth_date->format('Y-m-d') }}" required class="w-full px-3 py-2 border border-gray-300 rounded-lg">
            </div>

            <div>
                <label class="block text-gray-700 font-medium mb-2">Genre *</label>
                <select name="gender" class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                    <option value="male" {{ $patient->gender == 'male' ? 'selected' : '' }}>Homme</option>
                    <option value="female" {{ $patient->gender == 'female' ? 'selected' : '' }}>Femme</option>
                    <option value="other" {{ $patient->gender == 'other' ? 'selected' : '' }}>Autre</option>
                </select>
            </div>

            <div>
                <label class="block text-gray-700 font-medium mb-2">Téléphone *</label>
                <input type="tel" name="phone" value="{{ $patient->phone }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg">
            </div>

            <div class="col-span-2">
                <label class="block text-gray-700 font-medium mb-2">Adresse *</label>
                <textarea name="address" rows="2" class="w-full px-3 py-2 border border-gray-300 rounded-lg">{{ $patient->address }}</textarea>
            </div>

            <div>
                <label class="block text-gray-700 font-medium mb-2">Photo</label>
                @if($patient->photo)
                    <img src="{{ Storage::url($patient->photo) }}" class="w-20 h-20 rounded-full mb-2">
                @endif
                <input type="file" name="photo" accept="image/*" class="w-full px-3 py-2 border border-gray-300 rounded-lg">
            </div>

            <div>
                <label class="block text-gray-700 font-medium mb-2">Antécédents médicaux</label>
                <textarea name="medical_history" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-lg">{{ $patient->medical_history }}</textarea>
            </div>

            <div>
                <label class="block text-gray-700 font-medium mb-2">Allergies</label>
                <textarea name="allergies" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-lg">{{ $patient->allergies }}</textarea>
            </div>

            <div class="col-span-2">
                <label class="block text-gray-700 font-medium mb-2">Traitements en cours</label>
                <textarea name="current_treatments" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-lg">{{ $patient->current_treatments }}</textarea>
            </div>
        </div>

        <div class="mt-6 flex justify-end space-x-3">
            <a href="{{ route('patients.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg">Annuler</a>
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">Mettre à jour</button>
        </div>
    </form>
</div>
@endsection
