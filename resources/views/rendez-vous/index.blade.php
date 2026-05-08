@extends('layouts.app')

@section('title', 'Rendez-vous')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h1 class="text-3xl font-bold text-gray-800">Gestion des Rendez-vous</h1>
        <div class="space-x-3">
            <a href="{{ route('rendez-vous.calendar') }}" class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg">
                <i class="fas fa-calendar-alt mr-2"></i>Calendrier
            </a>
            <a href="{{ route('rendez-vous.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">
                <i class="fas fa-plus mr-2"></i>Nouveau Rendez-vous
            </a>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <table class="min-w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left">Patient</th>
                    <th class="px-6 py-3 text-left">Médecin</th>
                    <th class="px-6 py-3 text-left">Date et heure</th>
                    <th class="px-6 py-3 text-left">Statut</th>
                    <th class="px-6 py-3 text-left">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($rendezVous as $rdv)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4">{{ $rdv->patient->full_name }}</td>
                    <td class="px-6 py-4">{{ $rdv->medecin->full_name }}</td>
                    <td class="px-6 py-4">{{ $rdv->appointment_date->format('d/m/Y H:i') }}</td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 rounded-full text-xs
                            {{ $rdv->status == 'scheduled' ? 'bg-yellow-100 text-yellow-800' : '' }}
                            {{ $rdv->status == 'completed' ? 'bg-green-100 text-green-800' : '' }}
                            {{ $rdv->status == 'cancelled' ? 'bg-red-100 text-red-800' : '' }}">
                            {{ $rdv->status }}
                        </span>
                    </td>
                    <td class="px-6 py-4 space-x-2">
                        <a href="{{ route('rendez-vous.show', $rdv) }}" class="text-blue-600"><i class="fas fa-eye"></i></a>
                        <a href="{{ route('rendez-vous.edit', $rdv) }}" class="text-green-600"><i class="fas fa-edit"></i></a>
                        <form action="{{ route('rendez-vous.destroy', $rdv) }}" method="POST" class="inline-block" onsubmit="return confirm('Confirmer la suppression de ce rendez-vous ?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-800 transition">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center py-4">Aucun rendez-vous</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-6 py-4">{{ $rendezVous->links() }}</div>
    </div>
</div>
@endsection
