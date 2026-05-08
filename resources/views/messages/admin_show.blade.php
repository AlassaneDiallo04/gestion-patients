@extends('layouts.app')

@section('title', 'Message de ' . $message->patient->full_name)

@section('content')
<div class="space-y-6">
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex justify-between items-start mb-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">{{ $message->subject }}</h1>
                <div class="flex items-center space-x-2 mt-2">
                    <i class="fas fa-user-circle text-gray-400"></i>
                    <span class="text-gray-700">De : <strong>{{ $message->patient->full_name }}</strong></span>
                    <span class="text-gray-400">({{ $message->patient->email }})</span>
                </div>
                <p class="text-gray-400 text-sm mt-1">Reçu le {{ $message->created_at->format('d/m/Y H:i') }}</p>
            </div>
            <div>
                @if($message->status == 'non_lu')
                    <span class="px-3 py-1 rounded-full text-sm bg-red-100 text-red-800">Non lu</span>
                @elseif($message->status == 'lu')
                    <span class="px-3 py-1 rounded-full text-sm bg-yellow-100 text-yellow-800">Lu</span>
                @else
                    <span class="px-3 py-1 rounded-full text-sm bg-green-100 text-green-800">Répondu</span>
                @endif
            </div>
        </div>

        <div class="border-t border-b py-4 my-4">
            <p class="text-gray-800 whitespace-pre-wrap">{{ $message->message }}</p>
        </div>

        @if($message->response)
        <div class="bg-green-50 rounded-lg p-4 mb-4">
            <p class="font-semibold text-green-800">Votre réponse :</p>
            <p class="text-gray-700 mt-2">{{ $message->response }}</p>
            <p class="text-gray-400 text-xs mt-2">Répondu le {{ $message->responded_at->format('d/m/Y H:i') }}</p>
        </div>
        @endif

        <form action="{{ route('admin.messages.respond', $message) }}" method="POST" class="mt-4">
            @csrf
            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-2">Réponse</label>
                <textarea name="response" rows="4" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500" placeholder="Écrire votre réponse...">{{ $message->response }}</textarea>
            </div>
            <div class="flex justify-end">
                <a href="{{ route('admin.messages') }}" class="bg-gray-500 text-white px-4 py-2 rounded-lg mr-2">Retour</a>
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg">
                    <i class="fas fa-paper-plane mr-2"></i>Envoyer la réponse
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
