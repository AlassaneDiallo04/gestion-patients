@extends('layouts.app')

@section('title', 'Mes messages')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-bold text-gray-800">
            <i class="fas fa-inbox mr-2 text-blue-600"></i>Mes messages
        </h1>
        <a href="{{ route('patient.messages.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg">
            <i class="fas fa-plus mr-2"></i>Nouveau message
        </a>
    </div>

    @if($messages->count() > 0)
        @foreach($messages as $message)
        <div class="bg-white rounded-lg shadow-md p-4 {{ $message->status == 'non_lu' ? 'border-l-4 border-blue-500' : '' }}">
            <div class="flex justify-between items-start">
                <div class="flex-1">
                    <h3 class="font-bold text-gray-800">{{ $message->subject }}</h3>
                    <p class="text-gray-600 text-sm mt-1">{{ Str::limit($message->message, 100) }}</p>
                    <p class="text-gray-400 text-xs mt-2">Envoyé le {{ $message->created_at->format('d/m/Y H:i') }}</p>

                    @if($message->response)
                    <div class="mt-3 bg-blue-50 rounded-lg p-3">
                        <p class="text-sm font-semibold text-blue-800">Réponse :</p>
                        <p class="text-sm text-gray-700">{{ $message->response }}</p>
                        <p class="text-gray-400 text-xs mt-1">Répondu le {{ $message->responded_at->format('d/m/Y H:i') }}</p>
                    </div>
                    @endif
                </div>
                <div>
                    @if($message->status == 'non_lu')
                        <span class="px-2 py-1 rounded-full text-xs bg-blue-100 text-blue-800">Non lu</span>
                    @elseif($message->status == 'lu')
                        <span class="px-2 py-1 rounded-full text-xs bg-gray-100 text-gray-800">Lu</span>
                    @else
                        <span class="px-2 py-1 rounded-full text-xs bg-green-100 text-green-800">Répondu</span>
                    @endif
                </div>
            </div>
        </div>
        @endforeach
        {{ $messages->links() }}
    @else
        <div class="bg-white rounded-lg shadow-md p-12 text-center">
            <i class="fas fa-inbox text-gray-400 text-5xl mb-3"></i>
            <p class="text-gray-500">Aucun message</p>
            <a href="{{ route('patient.messages.create') }}" class="inline-block mt-3 text-blue-600 hover:underline">Envoyer un message</a>
        </div>
    @endif
</div>
@endsection
