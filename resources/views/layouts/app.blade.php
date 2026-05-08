<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Gestion Patients') - {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        /* Styles supplémentaires pour garantir la lisibilité */
        body {
            background-color: #f3f4f6;
            color: #1f2937;
        }
        .card, .bg-white {
            background-color: #ffffff !important;
        }
        .text-gray-600, .text-gray-700, .text-gray-800 {
            color: #374151 !important;
        }
        .text-gray-500 {
            color: #6b7280 !important;
        }
        h1, h2, h3, h4, h5, h6 {
            color: #111827 !important;
        }
        p, span, li {
            color: #374151 !important;
        }
        .border {
            border-color: #e5e7eb !important;
        }
    </style>
</head>
<body class="bg-gray-100">
    <div class="flex h-screen">
        <!-- Choisir la sidebar selon le rôle -->
        @auth
            @if(auth()->user()->role === 'admin')
                @include('partials.sidebar')
            @elseif(auth()->user()->role === 'medecin')
                @include('medecins.sidebar_medecin')  <!-- SIDEBAR MEDECIN -->
            @elseif(auth()->user()->role === 'patient')
                @include('partials.sidebar_patient')
            @endif
        @endauth

        <div class="flex-1 flex flex-col overflow-hidden">
            @include('partials.header')

            <main class="flex-1 overflow-y-auto p-6">
                @if(session('success'))
                    <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                        <span class="block sm:inline">{{ session('success') }}</span>
                    </div>
                @endif

                @if(session('error'))
                    <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                        <span class="block sm:inline">{{ session('error') }}</span>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <script>
        document.getElementById('sidebar-toggle')?.addEventListener('click', function() {
            document.getElementById('sidebar').classList.toggle('-translate-x-full');
        });
    </script>
    @stack('scripts')
</body>
</html>
