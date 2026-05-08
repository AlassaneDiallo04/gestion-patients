@extends('layouts.app')

@section('title', 'Mon Profil')

@section('content')
<div class="space-y-6">
    <!-- Section Photo -->
    <div class="bg-white rounded-xl shadow-lg p-6">
        <h2 class="text-xl font-bold text-gray-800 mb-6">Ma photo de profil</h2>

        <div class="flex flex-col md:flex-row items-center gap-8">
            <!-- Affichage de la photo -->
            <div class="relative">
                @if($patient->photo)
                    <img src="{{ Storage::url($patient->photo) }}"
                         alt="Photo de profil"
                         class="w-32 h-32 rounded-full object-cover border-4 border-blue-500 shadow-lg">
                @else
                    <div class="w-32 h-32 rounded-full bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center text-white text-4xl font-bold border-4 border-blue-500 shadow-lg">
                        {{ strtoupper(substr($patient->first_name, 0, 1)) }}{{ strtoupper(substr($patient->last_name, 0, 1)) }}
                    </div>
                @endif

                <!-- Bouton pour modifier la photo -->
                <label for="photo_upload" class="absolute bottom-0 right-0 bg-blue-500 hover:bg-blue-600 rounded-full p-2 cursor-pointer transition shadow-lg">
                    <i class="fas fa-camera text-white text-sm"></i>
                </label>

                <form id="photo_form" action="{{ route('patient.update-photo') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <input type="file" name="photo" id="photo_upload" accept="image/*" class="hidden" onchange="document.getElementById('photo_form').submit();">
                </form>
            </div>

            <div>
                <h3 class="text-2xl font-bold text-gray-800">{{ $patient->first_name }} {{ $patient->last_name }}</h3>
                <p class="text-gray-600">{{ $patient->user->email }}</p>
                <p class="text-sm text-gray-500 mt-2">
                    <i class="fas fa-info-circle mr-1"></i>
                    Cliquez sur l'appareil photo pour modifier votre photo de profil
                </p>
                <p class="text-xs text-gray-400 mt-1">Formats acceptés : JPG, PNG - Taille max : 2MB</p>
            </div>
        </div>
    </div>

    <!-- Informations personnelles -->
    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
        <div class="px-6 py-4" style="background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);">
            <h2 class="text-xl font-bold text-white">
                <i class="fas fa-user-circle mr-2"></i>Mes Informations
            </h2>
        </div>
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-3">
                    <div class="flex items-center">
                        <i class="fas fa-user text-blue-500 w-6"></i>
                        <span class="text-gray-700"><strong>Prénom :</strong> {{ $patient->first_name }}</span>
                    </div>
                    <div class="flex items-center">
                        <i class="fas fa-user text-blue-500 w-6"></i>
                        <span class="text-gray-700"><strong>Nom :</strong> {{ $patient->last_name }}</span>
                    </div>
                    <div class="flex items-center">
                        <i class="fas fa-envelope text-blue-500 w-6"></i>
                        <span class="text-gray-700"><strong>Email :</strong> {{ $patient->user->email }}</span>
                    </div>
                    <div class="flex items-center">
                        <i class="fas fa-phone text-blue-500 w-6"></i>
                        <span class="text-gray-700"><strong>Téléphone :</strong> {{ $patient->phone }}</span>
                    </div>
                </div>
                <div class="space-y-3">
                    <div class="flex items-center">
                        <i class="fas fa-calendar-alt text-blue-500 w-6"></i>
                        <span class="text-gray-700"><strong>Date de naissance :</strong> {{ \Carbon\Carbon::parse($patient->birth_date)->format('d/m/Y') }}</span>
                    </div>
                    <div class="flex items-center">
                        <i class="fas fa-birthday-cake text-blue-500 w-6"></i>
                        <span class="text-gray-700"><strong>Âge :</strong> {{ \Carbon\Carbon::parse($patient->birth_date)->age }} ans</span>
                    </div>
                    <div class="flex items-center">
                        <i class="fas fa-venus-mars text-blue-500 w-6"></i>
                        <span class="text-gray-700"><strong>Genre :</strong>
                            {{ $patient->gender == 'male' ? 'Homme' : ($patient->gender == 'female' ? 'Femme' : 'Autre') }}
                        </span>
                    </div>
                    <div class="flex items-center">
                        <i class="fas fa-map-marker-alt text-blue-500 w-6"></i>
                        <span class="text-gray-700"><strong>Adresse :</strong> {{ $patient->address }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Informations médicales -->
    @if($patient->medical_history || $patient->allergies || $patient->current_treatments)
    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
        <div class="px-6 py-4" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%);">
            <h2 class="text-xl font-bold text-white">
                <i class="fas fa-notes-medical mr-2"></i>Mon Dossier Médical
            </h2>
        </div>
        <div class="p-6">
            <div class="space-y-4">
                @if($patient->medical_history)
                <div>
                    <h3 class="font-bold text-gray-800 mb-2">Antécédents médicaux</h3>
                    <p class="text-gray-700">{{ $patient->medical_history }}</p>
                </div>
                @endif
                @if($patient->allergies)
                <div>
                    <h3 class="font-bold text-gray-800 mb-2">Allergies</h3>
                    <p class="text-gray-700">{{ $patient->allergies }}</p>
                </div>
                @endif
                @if($patient->current_treatments)
                <div>
                    <h3 class="font-bold text-gray-800 mb-2">Traitements en cours</h3>
                    <p class="text-gray-700">{{ $patient->current_treatments }}</p>
                </div>
                @endif
            </div>
        </div>
    </div>
    @endif
</div>

<script>
    // Message de confirmation après upload
    @if(session('success'))
        alert('{{ session('success') }}');
    @endif
</script>
@endsection
