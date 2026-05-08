<header class="bg-white shadow-md px-6 py-3">
    <div class="flex items-center justify-between">
        <div class="flex items-center">
            <button id="sidebar-toggle" class="md:hidden text-gray-600 hover:text-gray-900 mr-4">
                <i class="fas fa-bars text-2xl"></i>
            </button>
            <h1 class="text-xl font-semibold text-gray-800">@yield('title', 'Dashboard')</h1>
        </div>

        <div class="flex items-center space-x-4">
            <!-- Affichage de la photo du patient connecté -->
            @auth
                @if(auth()->user()->role === 'patient' && auth()->user()->patient)
                    <div class="flex items-center space-x-3">
                        @if(auth()->user()->patient->photo)
                            <img src="{{ Storage::url(auth()->user()->patient->photo) }}"
                                 alt="Photo"
                                 class="w-10 h-10 rounded-full object-cover border-2 border-blue-500">
                        @else
                            <div class="w-10 h-10 rounded-full bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center text-white font-bold border-2 border-blue-500">
                                {{ strtoupper(substr(auth()->user()->patient->first_name, 0, 1)) }}{{ strtoupper(substr(auth()->user()->patient->last_name, 0, 1)) }}
                            </div>
                        @endif
                        <div class="hidden md:block">
                            <p class="text-sm font-medium text-gray-700">{{ auth()->user()->patient->first_name }} {{ auth()->user()->patient->last_name }}</p>
                            <p class="text-xs text-gray-500">Patient</p>
                        </div>
                    </div>
                @elseif(auth()->user()->role === 'admin')
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 rounded-full bg-gradient-to-br from-purple-500 to-purple-600 flex items-center justify-center text-white font-bold">
                            <i class="fas fa-user-shield"></i>
                        </div>
                        <div class="hidden md:block">
                            <p class="text-sm font-medium text-gray-700">{{ auth()->user()->name }}</p>
                            <p class="text-xs text-gray-500">Administrateur</p>
                        </div>
                    </div>
                @endif
            @endauth

            <form method="POST" action="{{ route('logout') }}" class="inline">
                @csrf
                <button type="submit" class="text-red-600 hover:text-red-800 transition">
                    <i class="fas fa-sign-out-alt"></i>
                    <span class="hidden md:inline ml-1">Déconnexion</span>
                </button>
            </form>
        </div>
    </div>
</header>
