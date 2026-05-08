@extends('layouts.app')

@section('title', 'Consultations')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h1 class="text-3xl font-bold text-gray-800">Consultations</h1>
        <div class="space-x-3">
            <a href="{{ route('consultations.export') }}" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg">
                <i class="fas fa-file-pdf mr-2"></i>Export PDF
            </a>
            <a href="{{ route('consultations.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">
                <i class="fas fa-plus mr-2"></i>Nouvelle Consultation
            </a>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <table class="min-w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left">Patient</th>
                    <th class="px-6 py-3 text-left">Médecin</th>
                    <th class="px-6 py-3 text-left">Date</th>
                    <th class="px-6 py-3 text-left">Diagnostic</th>
                    <th class="px-6 py-3 text-left">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($consultations as $consultation)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4">{{ $consultation->patient->full_name }}</td>
                    <td class="px-6 py-4">{{ $consultation->medecin->full_name }}</td>
                    <td class="px-6 py-4">{{ $consultation->consultation_date->format('d/m/Y') }}</td>
                    <td class="px-6 py-4">{{ Str::limit($consultation->diagnosis, 50) }}</td>
                    <td class="px-6 py-4 space-x-2">
                        <a href="{{ route('consultations.show', $consultation) }}" class="text-blue-600"><i class="fas fa-eye"></i></a>
                        <a href="{{ route('consultations.edit', $consultation) }}" class="text-green-600"><i class="fas fa-edit"></i></a>
                        <form action="{{ route('consultations.destroy', $consultation) }}" method="POST" class="inline" onsubmit="return confirm('Confirmer ?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-600"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center py-4">Aucune consultation</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-6 py-4">{{ $consultations->links() }}</div>
    </div>
</div>
@endsection
