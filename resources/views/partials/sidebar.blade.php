<aside id="sidebar" class="bg-gray-900 from-medical-800 to-medical-900 w-64 transition-all duration-300 transform -translate-x-full md:translate-x-0 z-30">
    <div class="p-4">
        <div class="flex items-center justify-center mb-8">
            <i class="fas fa-hospital-user text-3xl text-black"></i>
            <h1 class="text-white text-xl font-bold ml-2">Gestion Patients</h1>
        </div>

        <nav class="space-y-2">
            <a href="{{ route('dashboard') }}" class="flex items-center text-black hover:text-black hover:bg-medical-700 rounded-lg p-3 transition duration-200">
                <i class="fas fa-chart-line w-5 h-5"></i>
                <span class="texte-black ml-3">Dashboard</span>
            </a>

            <a href="{{ route('patients.index') }}" class="flex items-center text-black hover:text-black hover:bg-medical-700 rounded-lg p-3 transition duration-200">
                <i class="fas fa-users w-5 h-5"></i>
                <span class="texte-black ml-3">Patients</span>
            </a>

            <a href="{{ route('medecins.index') }}" class="flex items-center text-black hover:text-black hover:bg-medical-700 rounded-lg p-3 transition duration-200">
                <i class="fas fa-user-md w-5 h-5"></i>
                <span class="texte-black ml-3">Médecins</span>
            </a>

            <a href="{{ route('rendez-vous.index') }}" class="flex items-center text-black hover:text-black hover:bg-medical-700 rounded-lg p-3 transition duration-200">
                <i class="fas fa-calendar-alt w-5 h-5"></i>
                <span class="texte-black ml-3">Rendez-vous</span>
            </a>

            <a href="{{ route('consultations.index') }}" class="flex items-center text-black hover:text-black hover:bg-medical-700 rounded-lg p-3 transition duration-200">
                <i class="fas fa-stethoscope w-5 h-5"></i>
                <span class="texte-black ml-3" >Consultations</span>
            </a>
            <a href="{{ route('rendez-vous.calendar') }}" class="flex items-center text-black hover:black rounded-lg p-3 transition duration-200">
                <i class="fas fa-calendar-alt w-5 h-5"></i>
                <span class="ml-3">Calendrier</span>
            </a>
            <a href="{{ route('documents.index') }}" class="flex items-center text-black hover:bg-blue-700 rounded-lg p-3 transition">
                <i class="fas fa-file-medical w-5 h-5"></i>
                <span class="ml-3">Dossiers médicaux</span>
            </a>
            <a href="{{ route('admin.messages') }}" class="flex items-center text-black hover:bg-blue-700 rounded-lg p-3 transition">
                <i class="fas fa-envelope w-5 h-5"></i>
                <span class="ml-3">Messages patients</span>
            </a>
            <a href="{{ route('admin.prescriptions.index') }}" class="flex items-center text-black hover:bg-blue-700 rounded-lg p-3 transition">
                <i class="fas fa-prescription-bottle w-5 h-5"></i>
                <span class="ml-3">Ordonnances</span>
            </a>
        </nav>
    </div>
</aside>
