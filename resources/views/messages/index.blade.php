@extends('layouts.app')

@section('title', 'Messages patients')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-bold text-gray-800">
            <i class="fas fa-envelope mr-2 text-blue-600"></i>Messages des patients
            @if($nonLuCount > 0)
                <span class="bg-red-500 text-white text-sm px-2 py-1 rounded-full ml-2">{{ $nonLuCount }} non lus</span>
            @endif
        </h1>
    </div>

    @if($messages->count() > 0)
        @foreach($messages as $message)
        <div class="bg-white rounded-lg shadow-md p-4 {{ $message->status == 'non_lu' ? 'border-l-4 border-red-500' : '' }}">
            <div class="flex justify-between items-start">
                <div class="flex-1">
                    <div class="flex items-center space-x-2 mb-2">
                        <i class="fas fa-user-circle text-gray-400"></i>
                        <span class="font-semibold text-gray-800">{{ $message->patient->full_name }}</span>
                        <span class="text-gray-400 text-sm">({{ $message->patient->email }})</span>
                    </div>
                    <h3 class="font-bold text-gray-800">{{ $message->subject }}</h3>
                    <p class="text-gray-600 text-sm mt-1">{{ Str::limit($message->message, 150) }}</p>
                    <p class="text-gray-400 text-xs mt-2">Reçu le {{ $message->created_at->format('d/m/Y H:i') }}</p>
                </div>
                <div class="text-right">
                    <div class="mb-2">
                        @if($message->status == 'non_lu')
                            <span class="px-2 py-1 rounded-full text-xs bg-red-100 text-red-800">Non lu</span>
                        @elseif($message->status == 'lu')
                            <span class="px-2 py-1 rounded-full text-xs bg-yellow-100 text-yellow-800">Lu</span>
                        @else
                            <span class="px-2 py-1 rounded-full text-xs bg-green-100 text-green-800">Répondu</span>
                        @endif
                    </div>
                    <a href="{{ route('admin.messages.show', $message) }}" class="text-blue-600 hover:text-blue-800 text-sm">
                        Voir détails <i class="fas fa-arrow-right ml-1"></i>
                    </a>
                </div>
            </div>
        </div>
        @endforeach
        {{ $messages->links() }}
    @else
        <div class="bg-white rounded-lg shadow-md p-12 text-center">
            <i class="fas fa-inbox text-gray-400 text-5xl mb-3"></i>
            <p class="text-gray-500">Aucun message reçu</p>
        </div>
    @endif
</div>
@endsection
