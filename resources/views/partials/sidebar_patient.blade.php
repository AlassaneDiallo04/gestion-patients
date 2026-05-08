<aside id="sidebar" class="bg-gradient-to-b from-blue-800 to-blue-900 w-64 transition-all duration-300 transform -translate-x-full md:translate-x-0 z-30">
    <div class="p-4">
        <div class="flex items-center justify-center mb-8">
            <i class="fas fa-hospital-user text-3xl text-black"></i>
            <h1 class="text-white text-xl font-bold ml-2">Gestion Patients</h1>
        </div>
        <div class="flex items-center space-x-3 mb-6 pb-4 border-b border-blue-700">
            @if(auth()->user()->patient && auth()->user()->patient->photo)
                <img src="{{ Storage::url(auth()->user()->patient->photo) }}"
                    class="w-12 h-12 rounded-full object-cover border-2 border-white">
            @else
                <div class="w-12 h-12 rounded-full bg-blue-500 flex items-center justify-center text-black font-bold text-lg">
                    {{ strtoupper(substr(auth()->user()->patient->first_name ?? 'U', 0, 1)) }}
                </div>
            @endif
            <div>
                <p class="text-white font-medium">{{ auth()->user()->patient->first_name ?? '' }} {{ auth()->user()->patient->last_name ?? '' }}</p>
                <p class="text-blue-300 text-xs">Patient</p>
            </div>
        </div>

        <nav class="space-y-2">
            <a href="{{ url('/patient/dashboard') }}" class="flex items-center text-black hover:text-black hover:bg-blue-700 rounded-lg p-3 transition duration-200">
                <i class="fas fa-chart-line w-5 h-5 text-black"></i>
                <span class="ml-3 text-white">Tableau de bord</span>
            </a>

            <a href="{{ url('/patient/mes-rendez-vous') }}" class="flex items-center text-black hover:text-black hover:bg-blue-700 rounded-lg p-3 transition duration-200">
                <i class="fas fa-calendar-alt w-5 h-5 text-black"></i>
                <span class="ml-3 text-white">Mes Rendez-vous</span>
            </a>

            <a href="{{ url('/patient/mes-consultations') }}" class="flex items-center text-green-500 hover:text-green-700 hover:bg-blue-700 rounded-lg p-3 transition duration-200">
                <i class="fas fa-stethoscope w-5 h-5 text-green-500"></i>
                <span class="ml-3 text-white">Mes Consultations</span>
            </a>

            <a href="{{ url('/patient/mon-profil') }}" class="flex items-center text-black hover:text-black hover:bg-blue-700 rounded-lg p-3 transition duration-200">
                <i class="fas fa-user-circle w-5 h-5 text-black"></i>
                <span class="ml-3 text-white">Mon Profil</span>
            </a>
            <a href="{{ route('patient.messages') }}" class="flex items-center text-black hover:bg-blue-700 rounded-lg p-3 transition">
                <i class="fas fa-paper-plane w-5 h-5"></i>
                <span class="ml-3">Mes messages</span>
            </a>
            <a href="{{ route('patient.prescriptions') }}" class="flex items-center text-black hover:bg-blue-700 rounded-lg p-3 transition">
                <i class="fas fa-prescription-bottle w-5 h-5"></i>
                <span class="ml-3">Mes ordonnances</span>
            </a>
            <a href="{{ route('patient.documents') }}" class="flex items-center text-black hover:bg-blue-700 rounded-lg p-3 transition">
                <i class="fas fa-file-medical w-5 h-5"></i>
                <span class="ml-3">Mes documents</span>
            </a>
        </nav>
    </div>
</aside>
