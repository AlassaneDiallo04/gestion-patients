@extends('layouts.app')

@section('title', 'Modifier le médecin')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <h1 class="text-2xl font-bold mb-6">Modifier le médecin</h1>
    <form action="{{ route('medecins.update', $medecin) }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')
        <div class="grid grid-cols-2 gap-6">
            <div><label>Prénom *</label><input type="text" name="first_name" value="{{ $medecin->first_name }}" required class="w-full px-3 py-2 border rounded-lg"></div>
            <div><label>Nom *</label><input type="text" name="last_name" value="{{ $medecin->last_name }}" required class="w-full px-3 py-2 border rounded-lg"></div>
            <div><label>Spécialité *</label><input type="text" name="specialty" value="{{ $medecin->specialty }}" required class="w-full px-3 py-2 border rounded-lg"></div>
            <div><label>Téléphone *</label><input type="tel" name="phone" value="{{ $medecin->phone }}" required class="w-full px-3 py-2 border rounded-lg"></div>
            <div class="col-span-2"><label>Adresse *</label><textarea name="address" rows="2" class="w-full px-3 py-2 border rounded-lg">{{ $medecin->address }}</textarea></div>
            <div>
                <label>Photo</label>
                @if($medecin->photo)<img src="{{ Storage::url($medecin->photo) }}" class="w-20 h-20 rounded-full mb-2">@endif
                <input type="file" name="photo" accept="image/*" class="w-full px-3 py-2 border rounded-lg">
            </div>
        </div>
        <div class="mt-6 flex justify-end space-x-3">
            <a href="{{ route('medecins.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded-lg">Annuler</a>
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg">Mettre à jour</button>
        </div>
    </form>
</div>
@endsection
