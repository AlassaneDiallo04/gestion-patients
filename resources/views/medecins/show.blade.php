@extends('layouts.app')

@section('title', 'Détails du médecin')

@section('content')
<div class="space-y-6">
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex items-center space-x-4">
            @if($medecin->photo)
                <img src="{{ Storage::url($medecin->photo) }}" class="w-24 h-24 rounded-full">
            @else
                <div class="w-24 h-24 rounded-full bg-blue-100 flex items-center justify-center">
                    <i class="fas fa-user-md text-4xl text-blue-600"></i>
                </div>
            @endif
            <div>
                <h1 class="text-3xl font-bold">{{ $medecin->full_name }}</h1>
                <p class="text-gray-600">{{ $medecin->specialty }}</p>
                <p>{{ $medecin->phone }} • {{ $medecin->address }}</p>
            </div>
        </div>
    </div>
</div>
@endsection
