@extends('layouts.app')

@section('title', $document->title)

@section('content')
<div class="space-y-6">
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex justify-between items-start">
            <div>
                <h1 class="text-2xl font-bold">{{ $document->title }}</h1>
                <p class="text-gray-500 text-sm">Ajouté le {{ $document->created_at->format('d/m/Y H:i') }}</p>
            </div>
            <div class="space-x-2">
                <a href="{{ route('documents.download', $document) }}" class="bg-green-500 text-white px-4 py-2 rounded-lg">Télécharger</a>
                <a href="{{ route('patient.documents') }}" class="bg-gray-500 text-white px-4 py-2 rounded-lg">Retour</a>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="font-bold text-lg mb-3">Aperçu</h2>
        @if(in_array($document->file_type, ['image/jpeg', 'image/jpg', 'image/png']))
            <img src="{{ $document->file_url }}" alt="{{ $document->title }}" class="max-w-full rounded-lg">
        @elseif($document->file_type == 'application/pdf')
            <iframe src="{{ $document->file_url }}" class="w-full h-96 rounded-lg"></iframe>
        @else
            <div class="text-center py-12">
                <i class="fas fa-file-alt text-6xl text-gray-400 mb-4"></i>
                <p>Aperçu non disponible</p>
                <a href="{{ route('documents.download', $document) }}" class="inline-block mt-4 bg-blue-500 text-white px-4 py-2 rounded">Télécharger</a>
            </div>
        @endif
        @if($document->description)
        <div class="mt-4 p-3 bg-gray-50 rounded">
            <p class="text-sm text-gray-600">{{ $document->description }}</p>
        </div>
        @endif
    </div>
</div>
@endsection
