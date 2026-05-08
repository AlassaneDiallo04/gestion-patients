@extends('layouts.app')

@section('title', 'Mes ordonnances')

@section('content')
<div class="space-y-6">
    <h1 class="text-2xl font-bold text-gray-800">
        <i class="fas fa-prescription-bottle mr-2 text-green-600"></i>Mes ordonnances
    </h1>

    @if($prescriptions->count() > 0)
        @foreach($prescriptions as $prescription)
        <div class="bg-white rounded-lg shadow-md p-4">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-sm text-gray-500">Délivrée le {{ $prescription->prescription_date->format('d/m/Y') }}</p>
                    <p class="font-semibold mt-1">Dr. {{ $prescription->medecin->full_name }}</p>
                    <p class="text-sm text-gray-600">{{ $prescription->medecin->specialty }}</p>
                    <p class="text-sm mt-2">{{ count($prescription->formatted_medications) }} médicament(s) prescrit(s)</p>
                </div>
                <a href="{{ route('patient.prescriptions.show', $prescription) }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                    Voir détails
                </a>
            </div>
        </div>
        @endforeach
        {{ $prescriptions->links() }}
    @else
        <div class="bg-white rounded-lg shadow-md p-12 text-center">
            <i class="fas fa-prescription-bottle text-gray-400 text-5xl mb-3"></i>
            <p class="text-gray-500">Aucune ordonnance</p>
        </div>
    @endif
</div>
@endsection
