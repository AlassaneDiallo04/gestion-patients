@extends('layouts.app')

@section('title', 'Mon Dashboard Patient')

@section('content')
<div class="space-y-6">
    <!-- Carte de bienvenue -->
    <div class="bg-white rounded-xl shadow-lg p-6">
        <div class="flex items-center space-x-4">
            <div class="w-16 h-16 rounded-full bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center text-white text-2xl font-bold shadow-lg">
                {{ substr($patient->first_name, 0, 1) }}{{ substr($patient->last_name, 0, 1) }}
            </div>
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Bienvenue, {{ $patient->first_name }} {{ $patient->last_name }}</h1>
                <p class="text-gray-600">{{ $patient->user->email }}</p>
            </div>
        </div>
    </div>

    <!-- Cartes Statistiques -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Carte Rendez-vous -->
        <div class="rounded-xl shadow-xl p-6 transition-transform hover:scale-105 duration-300" style="background: linear-gradient(135deg, #ffa339 0%, #ff7a15 100%);">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-yellow-100 text-sm font-semibold uppercase tracking-wider">Mes Rendez-vous</p>
                    <p class="text-white text-5xl font-bold mt-2">{{ $appointments->total() }}</p>
                    <p class="text-yellow-100 text-sm mt-4">
                        <i class="fas fa-calendar-alt mr-1"></i>Total programmés
                    </p>
                </div>
                <div class="bg-white/20 rounded-xl p-3">
                    <i class="fas fa-calendar-check text-white text-3xl"></i>
                </div>
            </div>
        </div>

        <!-- Carte Consultations -->
        <div class="rounded-xl shadow-xl p-6 transition-transform hover:scale-105 duration-300" style="background: linear-gradient(135deg, #b488ff 0%, #924fff 100%);">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-purple-100 text-sm font-semibold uppercase tracking-wider">Mes Consultations</p>
                    <p class="text-white text-5xl font-bold mt-2">{{ $consultations->total() }}</p>
                    <p class="text-purple-100 text-sm mt-4">
                        <i class="fas fa-stethoscope mr-1"></i>Total effectuées
                    </p>
                </div>
                <div class="bg-white/20 rounded-xl p-3">
                    <i class="fas fa-stethoscope text-white text-3xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Mes Rendez-vous -->
    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
        <div class="px-6 py-4" style="background: linear-gradient(135deg, #ffa339 0%, #ff7a15 100%);">
            <h2 class="text-xl font-bold text-white">
                <i class="fas fa-calendar-alt mr-2"></i>Mes Rendez-vous
            </h2>
        </div>
        <div class="p-6">
            @if($appointments->count() > 0)
                @foreach($appointments as $rdv)
                <div class="border border-gray-200 rounded-lg p-4 mb-4 hover:shadow-lg transition-all duration-300">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="font-bold text-gray-900 text-lg">Dr. {{ $rdv->medecin->first_name }} {{ $rdv->medecin->last_name }}</p>
                            <p class="text-gray-700">{{ $rdv->medecin->specialty }}</p>
                            <div class="mt-2 flex items-center space-x-3">
                                <span class="text-gray-600 text-sm">
                                    <i class="fas fa-calendar-alt text-orange-500 mr-1"></i>{{ \Carbon\Carbon::parse($rdv->appointment_date)->format('d/m/Y') }}
                                </span>
                                <span class="text-gray-600 text-sm">
                                    <i class="fas fa-clock text-orange-500 mr-1"></i>{{ \Carbon\Carbon::parse($rdv->appointment_date)->format('H:i') }}
                                </span>
                            </div>
                            @if($rdv->reason)
                                <p class="text-gray-700 text-sm mt-2"><strong>Motif:</strong> {{ $rdv->reason }}</p>
                            @endif
                        </div>
                        <div>
                            @if($rdv->status == 'scheduled')
                                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-800">Programmé</span>
                            @elseif($rdv->status == 'completed')
                                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-800">Effectué</span>
                            @else
                                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-800">Annulé</span>
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach
                <div class="mt-4">
                    {{ $appointments->links() }}
                </div>
            @else
                <div class="text-center py-8">
                    <i class="fas fa-calendar-times text-gray-400 text-5xl mb-3"></i>
                    <p class="text-gray-500">Aucun rendez-vous programmé</p>
                    <a href="#" class="inline-block mt-3 px-4 py-2 bg-orange-500 text-white rounded-lg hover:bg-orange-600 transition">
                        <i class="fas fa-plus mr-1"></i>Prendre un rendez-vous
                    </a>
                </div>
            @endif
        </div>
    </div>

    <!-- Mes Consultations -->
    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
        <div class="px-6 py-4" style="background: linear-gradient(135deg, #ac7cff 0%, #924fff 100%);">
            <h2 class="text-xl font-bold text-white">
                <i class="fas fa-stethoscope mr-2"></i>Mes Consultations
            </h2>
        </div>
        <div class="p-6">
            @if($consultations->count() > 0)
                @foreach($consultations as $consultation)
                <div class="border border-gray-200 rounded-lg p-4 mb-4 hover:shadow-lg transition-all duration-300">
                    <p class="font-bold text-gray-900 text-lg">Dr. {{ $consultation->medecin->first_name }} {{ $consultation->medecin->last_name }}</p>
                    <p class="text-gray-700">{{ $consultation->medecin->specialty }}</p>
                    <p class="text-gray-600 text-sm mt-1">
                        <i class="fas fa-calendar-alt text-purple-500 mr-1"></i>{{ \Carbon\Carbon::parse($consultation->consultation_date)->format('d/m/Y') }}
                    </p>
                    <div class="mt-3">
                        <p class="font-semibold text-gray-900">Diagnostic:</p>
                        <p class="text-gray-700">{{ $consultation->diagnosis }}</p>
                    </div>
                    @if($consultation->prescription)
                    <div class="mt-2">
                        <p class="font-semibold text-gray-900">Prescription:</p>
                        <p class="text-gray-700">{{ $consultation->prescription }}</p>
                    </div>
                    @endif
                    @if($consultation->notes)
                    <div class="mt-2">
                        <p class="font-semibold text-gray-900">Notes:</p>
                        <p class="text-gray-700">{{ $consultation->notes }}</p>
                    </div>
                    @endif
                </div>
                @endforeach
                <div class="mt-4">
                    {{ $consultations->links() }}
                </div>
            @else
                <div class="text-center py-8">
                    <i class="fas fa-stethoscope text-gray-400 text-5xl mb-3"></i>
                    <p class="text-gray-500">Aucune consultation enregistrée</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Mes Informations personnelles -->
    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
        <div class="px-6 py-4" style="background: linear-gradient(135deg, #4b75ff 0%, #1d4ed8 100%);">
            <h2 class="text-xl font-bold text-white">
                <i class="fas fa-user-circle mr-2"></i>Mes Informations
            </h2>
        </div>
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-3">
                    <div class="flex items-center">
                        <i class="fas fa-user text-blue-500 w-6"></i>
                        <span class="text-gray-700"><strong>Nom complet :</strong> {{ $patient->first_name }} {{ $patient->last_name }}</span>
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
                        <i class="fas fa-map-marker-alt text-blue-500 w-6"></i>
                        <span class="text-gray-700"><strong>Adresse :</strong> {{ $patient->address }}</span>
                    </div>
                </div>
            </div>

            @if($patient->medical_history || $patient->allergies || $patient->current_treatments)
            <div class="mt-6 pt-6 border-t border-gray-200">
                <h3 class="font-bold text-gray-900 mb-3">Informations Médicales</h3>
                <div class="space-y-3">
                    @if($patient->medical_history)
                    <div class="flex items-start">
                        <i class="fas fa-notes-medical text-green-500 w-6 mt-1"></i>
                        <span class="text-gray-700"><strong>Antécédents :</strong> {{ $patient->medical_history }}</span>
                    </div>
                    @endif
                    @if($patient->allergies)
                    <div class="flex items-start">
                        <i class="fas fa-allergies text-red-500 w-6 mt-1"></i>
                        <span class="text-gray-700"><strong>Allergies :</strong> {{ $patient->allergies }}</span>
                    </div>
                    @endif
                    @if($patient->current_treatments)
                    <div class="flex items-start">
                        <i class="fas fa-pills text-purple-500 w-6 mt-1"></i>
                        <span class="text-gray-700"><strong>Traitements :</strong> {{ $patient->current_treatments }}</span>
                    </div>
                    @endif
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
