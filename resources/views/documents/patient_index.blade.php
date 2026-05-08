@extends('layouts.app')

@section('title', 'Mes documents')

@section('content')
<div class="space-y-6">
    <h1 class="text-2xl font-bold text-gray-800">
        <i class="fas fa-folder-medical mr-2 text-blue-600"></i>Mes documents médicaux
    </h1>

    @if($documents->count() > 0)
        @foreach($documents as $doc)
        <div class="bg-white rounded-lg shadow-md p-4">
            <div class="flex justify-between items-start">
                <div class="flex items-center space-x-3">
                    <i class="fas fa-file-{{ $doc->type }} text-3xl text-blue-500"></i>
                    <div>
                        <h3 class="font-bold">{{ $doc->title }}</h3>
                        <p class="text-sm text-gray-600">{{ $types[$doc->type] }}</p>
                        <p class="text-xs text-gray-400">Date : {{ $doc->document_date->format('d/m/Y') }}</p>
                    </div>
                </div>
                <a href="{{ route('patient.documents.show', $doc) }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg">Voir</a>
            </div>
        </div>
        @endforeach
        {{ $documents->links() }}
    @else
        <div class="bg-white rounded-lg shadow-md p-12 text-center">
            <i class="fas fa-folder-open text-gray-400 text-5xl mb-3"></i>
            <p class="text-gray-500">Aucun document</p>
        </div>
    @endif
</div>
@endsection
