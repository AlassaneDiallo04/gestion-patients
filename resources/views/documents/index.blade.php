@extends('layouts.app')

@section('title', 'Dossiers médicaux')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-bold text-gray-800">
            <i class="fas fa-folder-medical mr-2 text-blue-600"></i>Dossiers médicaux
        </h1>
        <a href="{{ route('documents.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
            <i class="fas fa-upload mr-2"></i>Ajouter un document
        </a>
    </div>

    <!-- Filtres -->
    <div class="bg-white rounded-lg shadow-md p-4">
        <form method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Patient</label>
                <select name="patient_id" class="w-full rounded-lg border-gray-300">
                    <option value="">Tous les patients</option>
                    @foreach($patients as $patient)
                        <option value="{{ $patient->id }}" {{ request('patient_id') == $patient->id ? 'selected' : '' }}>
                            {{ $patient->full_name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Type</label>
                <select name="type" class="w-full rounded-lg border-gray-300">
                    <option value="">Tous les types</option>
                    @foreach($types as $key => $label)
                        <option value="{{ $key }}" {{ request('type') == $key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-end">
                <button type="submit" class="bg-gray-600 text-white px-4 py-2 rounded-lg w-full">
                    <i class="fas fa-filter mr-2"></i>Filtrer
                </button>
            </div>
        </form>
    </div>

    <!-- Liste -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Document</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Patient</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Type</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($documents as $doc)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4">
                        <div class="flex items-center">
                            <i class="fas fa-file-{{ $doc->type }} text-2xl text-gray-400 mr-3"></i>
                            <div>
                                <p class="font-medium">{{ $doc->title }}</p>
                                <p class="text-xs text-gray-500">{{ $doc->formatted_size }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4">{{ $doc->patient->full_name }}</td>
                    <td class="px-6 py-4"><span class="px-2 py-1 rounded-full text-xs bg-blue-100 text-blue-800">{{ $types[$doc->type] }}</span></td>
                    <td class="px-6 py-4">{{ $doc->document_date->format('d/m/Y') }}</td>
                    <td class="px-6 py-4 space-x-2">
                        <a href="{{ route('documents.show', $doc) }}" class="text-blue-600"><i class="fas fa-eye"></i></a>
                        <a href="{{ route('documents.download', $doc) }}" class="text-green-600"><i class="fas fa-download"></i></a>
                        <form action="{{ route('documents.destroy', $doc) }}" method="POST" class="inline" onsubmit="return confirm('Supprimer ce document ?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-600"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="px-6 py-12 text-center text-gray-500">Aucun document</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-6 py-4">{{ $documents->links() }}</div>
    </div>
</div>
@endsection
