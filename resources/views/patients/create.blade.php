@extends('layouts.app')

@section('title', 'Ajouter un patient')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Ajouter un nouveau patient</h1>

    <form action="{{ route('patients.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-gray-700 font-medium mb-2">Prénom *</label>
                <input type="text" name="first_name" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
            </div>

            <div>
                <label class="block text-gray-700 font-medium mb-2">Nom *</label>
                <input type="text" name="last_name" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
            </div>

            <div>
                <label class="block text-gray-700 font-medium mb-2">Email *</label>
                <input type="email" name="email" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
            </div>

            <div>
                <label class="block text-gray-700 font-medium mb-2">Mot de passe *</label>
                <input type="password" name="password" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
            </div>

            <div>
                <label class="block text-gray-700 font-medium mb-2">Date de naissance *</label>
                <input type="date" name="birth_date" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
            </div>

            <div>
                <label class="block text-gray-700 font-medium mb-2">Genre *</label>
                <select name="gender" class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                    <option value="male">Homme</option>
                    <option value="female">Femme</option>
                    <option value="other">Autre</option>
                </select>
            </div>

            <div class="col-span-2">
                <label class="block text-gray-700 font-medium mb-2">Adresse *</label>
                <textarea name="address" rows="2" class="w-full px-3 py-2 border border-gray-300 rounded-lg"></textarea>
            </div>

            <div>
                <label class="block text-gray-700 font-medium mb-2">Téléphone *</label>
                <input type="tel" name="phone" class="w-full px-3 py-2 border border-gray-300 rounded-lg">
            </div>

            <div>
                <label class="block text-gray-700 font-medium mb-2">Photo</label>
                <input type="file" name="photo" accept="image/*" class="w-full px-3 py-2 border border-gray-300 rounded-lg">
            </div>

            <div>
                <label class="block text-gray-700 font-medium mb-2">Antécédents médicaux</label>
                <textarea name="medical_history" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-lg"></textarea>
            </div>

            <div>
                <label class="block text-gray-700 font-medium mb-2">Allergies</label>
                <textarea name="allergies" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-lg"></textarea>
            </div>

            <div class="col-span-2">
                <label class="block text-gray-700 font-medium mb-2">Traitements en cours</label>
                <textarea name="current_treatments" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-lg"></textarea>
            </div>
        </div>

        <div class="mt-6 flex justify-end space-x-3">
            <a href="{{ route('patients.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg">Annuler</a>
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">Enregistrer</button>
        </div>
    </form>
</div>
@endsection
