<aside id="sidebar" class="bg-gradient-to-b from-green-800 to-green-900 w-64 transition-all duration-300 transform -translate-x-full md:translate-x-0 z-30 fixed h-full">
    <div class="p-4">
        <div class="flex items-center justify-center mb-8">
            <i class="fas fa-user-md text-3xl text-white"></i>
            <h1 class="text-white text-xl font-bold ml-2">Espace Médecin</h1>
        </div>

        <!-- Profil du médecin connecté -->
        <div class="flex items-center space-x-3 mb-6 pb-4 border-b border-green-700">
            <div class="w-12 h-12 rounded-full bg-green-500 flex items-center justify-center text-white font-bold text-lg">
                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
            </div>
            <div>
                <p class="text-white font-medium">Dr. {{ Auth::user()->name }}</p>
                <p class="text-green-300 text-xs">
                    {{ Auth::user()->medecin->specialite ?? 'Médecin généraliste' }}
                </p>
            </div>
        </div>

        <nav class="space-y-2">
            <!-- Dashboard -->
            <a href="{{ route('medecin.dashboard') }}"
               class="flex items-center text-white hover:bg-green-700 rounded-lg p-3 transition duration-200 {{ request()->routeIs('medecin.dashboard') ? 'bg-green-700' : '' }}">
                <i class="fas fa-chart-line w-5 h-5"></i>
                <span class="ml-3">Tableau de bord</span>
            </a>

            <!-- Mes patients -->
            <a href="{{ route('medecin.patients') }}"
               class="flex items-center text-white hover:bg-green-700 rounded-lg p-3 transition duration-200 {{ request()->routeIs('medecin.patients') ? 'bg-green-700' : '' }}">
                <i class="fas fa-users w-5 h-5"></i>
                <span class="ml-3">Mes patients</span>
            </a>

            <!-- Consultations -->
            <a href="{{ route('medecin.consultations') }}"
               class="flex items-center text-white hover:bg-green-700 rounded-lg p-3 transition duration-200 {{ request()->routeIs('medecin.consultations*') ? 'bg-green-700' : '' }}">
                <i class="fas fa-stethoscope w-5 h-5"></i>
                <span class="ml-3">Consultations</span>
            </a>

            <!-- Prescriptions -->
            <a href="{{ route('medecin.prescriptions') }}"
               class="flex items-center text-white hover:bg-green-700 rounded-lg p-3 transition duration-200 {{ request()->routeIs('medecin.prescriptions*') ? 'bg-green-700' : '' }}">
                <i class="fas fa-prescription-bottle w-5 h-5"></i>
                <span class="ml-3">Prescriptions</span>
            </a>

            <!-- Rendez-vous -->
            <a href="{{ route('medecin.rendezvous') }}"
               class="flex items-center text-white hover:bg-green-700 rounded-lg p-3 transition duration-200 {{ request()->routeIs('medecin.rendezvous*') ? 'bg-green-700' : '' }}">
                <i class="fas fa-calendar-alt w-5 h-5"></i>
                <span class="ml-3">Rendez-vous</span>
            </a>

            <!-- Mon profil -->
            <a href="{{ route('medecin.profil') }}"
               class="flex items-center text-white hover:bg-green-700 rounded-lg p-3 transition duration-200 {{ request()->routeIs('medecin.profil') ? 'bg-green-700' : '' }}">
                <i class="fas fa-user-md w-5 h-5"></i>
                <span class="ml-3">Mon profil</span>
            </a>

            <!-- Déconnexion -->
            <form method="POST" action="{{ route('logout') }}" class="mt-4 pt-4 border-t border-green-700">
                @csrf
                <button type="submit" class="w-full flex items-center text-white hover:bg-red-600 rounded-lg p-3 transition duration-200">
                    <i class="fas fa-sign-out-alt w-5 h-5"></i>
                    <span class="ml-3">Déconnexion</span>
                </button>
            </form>
        </nav>
    </div>
</aside>
