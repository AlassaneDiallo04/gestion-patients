@extends('layouts.app')

@section('title', 'Ordonnances')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-bold text-gray-800">
            <i class="fas fa-prescription-bottle mr-2 text-green-600"></i>Ordonnances
        </h1>
        <a href="{{ route('admin.prescriptions.create') }}" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition">
                        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg">+ Nouvelle ordonnance</button>

        </a>
    </div>

    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Patient</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Médecin</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Médicaments</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($prescriptions as $prescription)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4">{{ $prescription->patient->full_name }}</td>
                    <td class="px-6 py-4">Dr. {{ $prescription->medecin->full_name }}</td>
                    <td class="px-6 py-4">{{ $prescription->prescription_date->format('d/m/Y') }}</td>
                    <td class="px-6 py-4">{{ count($prescription->formatted_medications) }} médicament(s)</td>
                    <td class="px-6 py-4 space-x-2">
                        <a href="{{ route('admin.prescriptions.show', $prescription) }}" class="text-blue-600 hover:text-blue-800">
                            <i class="fas fa-eye"></i>
                        </a>
                        <a href="{{ route('admin.prescriptions.edit', $prescription) }}" class="text-green-600 hover:text-green-800">
                            <i class="fas fa-edit"></i>
                        </a>
                        <a href="{{ route('admin.prescriptions.print', $prescription) }}" target="_blank" class="text-purple-600 hover:text-purple-800">
                            <i class="fas fa-print"></i>
                        </a>
                        <form action="{{ route('admin.prescriptions.destroy', $prescription) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-800" onclick="return confirm('Supprimer cette ordonnance ?')">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-12 text-center text-gray-500">
                        <i class="fas fa-prescription-bottle text-4xl mb-3"></i>
                        <p>Aucune ordonnance</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-6 py-4">
            {{ $prescriptions->links() }}
        </div>
    </div>
</div>
@endsection
