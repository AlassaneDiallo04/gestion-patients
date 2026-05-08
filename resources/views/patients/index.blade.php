@extends('layouts.app')

@section('title', 'Patients')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h1 class="text-3xl font-bold text-gray-800">Gestion des Patients</h1>
        <div class="space-x-3">
            <a href="{{ route('patients.export') }}" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg transition duration-200">
                <i class="fas fa-file-pdf mr-2"></i>Export PDF
            </a>
            <a href="{{ route('patients.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition duration-200">
                <i class="fas fa-plus mr-2"></i>Nouveau Patient
            </a>
        </div>
    </div>

    <!-- Barre de recherche -->
    <div class="bg-white rounded-lg shadow-md p-4">
        <div class="relative">
            <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
            <input type="text" id="search" placeholder="Rechercher un patient..." class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
        </div>
    </div>

    <!-- Table des patients -->
    <div id="patients-table" class="bg-white rounded-lg shadow-md overflow-hidden">
        @include('patients.partials.table', ['patients' => $patients])
    </div>
</div>
@endsection

@push('scripts')
<script>
    let searchTimeout;
    $('#search').on('keyup', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(function() {
            let query = $('#search').val();
            $.ajax({
                url: "{{ route('patients.index') }}",
                type: "GET",
                data: {search: query},
                success: function(data) {
                    $('#patients-table').html(data);
                }
            });
        }, 500);
    });
</script>
@endpush
