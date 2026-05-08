@extends('layouts.app')

@section('title', 'Mes Rendez-vous')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Mes Rendez-vous</h1>

    @if($appointments->count() > 0)
        <div class="space-y-4">
            @foreach($appointments as $rdv)
            <div class="border rounded-lg p-4 hover:shadow-md transition-shadow">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="font-semibold text-lg">Dr. {{ $rdv->medecin->first_name }} {{ $rdv->medecin->last_name }}</p>
                        <p class="text-gray-600">{{ $rdv->medecin->specialty }}</p>
                        <div class="mt-2 space-x-3">
                            <span class="text-sm text-gray-500">
                                <i class="fas fa-calendar-alt mr-1"></i>{{ \Carbon\Carbon::parse($rdv->appointment_date)->format('d/m/Y') }}
                            </span>
                            <span class="text-sm text-gray-500">
                                <i class="fas fa-clock mr-1"></i>{{ \Carbon\Carbon::parse($rdv->appointment_date)->format('H:i') }}
                            </span>
                        </div>
                        @if($rdv->reason)
                            <p class="text-sm text-gray-600 mt-2"><strong>Motif:</strong> {{ $rdv->reason }}</p>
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
        </div>
        <div class="mt-6">
            {{ $appointments->links() }}
        </div>
    @else
        <p class="text-gray-500 text-center py-8">Aucun rendez-vous trouvé</p>
    @endif
</div>
@endsection
