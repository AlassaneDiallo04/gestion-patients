@extends('layouts.app')

@section('title', 'Mes Consultations')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Mes Consultations</h1>

    @if($consultations->count() > 0)
        <div class="space-y-4">
            @foreach($consultations as $consultation)
            <div class="border rounded-lg p-4 hover:shadow-md transition-shadow">
                <div class="flex justify-between items-start">
                    <div class="flex-1">
                        <p class="font-semibold text-lg">Dr. {{ $consultation->medecin->first_name }} {{ $consultation->medecin->last_name }}</p>
                        <p class="text-gray-600">{{ $consultation->medecin->specialty }}</p>
                        <p class="text-sm text-gray-500 mt-1">
                            <i class="fas fa-calendar-alt mr-1"></i>{{ \Carbon\Carbon::parse($consultation->consultation_date)->format('d/m/Y') }}
                        </p>
                        <div class="mt-3">
                            <p class="font-medium text-gray-700">Diagnostic:</p>
                            <p class="text-gray-600">{{ $consultation->diagnosis }}</p>
                        </div>
                        @if($consultation->prescription)
                        <div class="mt-2">
                            <p class="font-medium text-gray-700">Prescription:</p>
                            <p class="text-gray-600">{{ $consultation->prescription }}</p>
                        </div>
                        @endif
                        @if($consultation->notes)
                        <div class="mt-2">
                            <p class="font-medium text-gray-700">Notes:</p>
                            <p class="text-gray-600">{{ $consultation->notes }}</p>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        <div class="mt-6">
            {{ $consultations->links() }}
        </div>
    @else
        <p class="text-gray-500 text-center py-8">Aucune consultation trouvée</p>
    @endif
</div>
@endsection
