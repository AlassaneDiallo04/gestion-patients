@extends('layouts.app')

@section('title', 'Médecins')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h1 class="text-3xl font-bold text-gray-800">Gestion des Médecins</h1>
        <a href="{{ route('medecins.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">
            <i class="fas fa-plus mr-2"></i>Nouveau Médecin
        </a>
    </div>

    <div class="bg-white rounded-lg shadow-md p-4">
        <div class="relative">
            <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
            <input type="text" id="search" placeholder="Rechercher un médecin..." class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg">
        </div>
    </div>

    <div id="medecins-table" class="bg-white rounded-lg shadow-md overflow-hidden">
        @include('medecins.partials.table', ['medecins' => $medecins])
    </div>
</div>
@endsection

@push('scripts')
<script>
    let searchTimeout;
    $('#search').on('keyup', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(function() {
            $.ajax({
                url: "{{ route('medecins.index') }}",
                type: "GET",
                data: {search: $('#search').val()},
                success: function(data) {
                    $('#medecins-table').html(data);
                }
            });
        }, 500);
    });
</script>
@endpush
