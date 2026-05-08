<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\MedecinController;
use App\Http\Controllers\MedecinDashboardController;
use App\Http\Controllers\RendezVousController;
use App\Http\Controllers\ConsultationController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\PrescriptionController;
use App\Http\Controllers\DocumentController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Routes publiques
Route::get('/', function () {
    return redirect('auth.login');
})->name('accueil');
Route::get('/', function () {
    return view('accueil'); // Vue accueil avec lien vers login
})->name('accueil');

// Routes d'authentification
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Routes Admin - SANS PREFIXE admin pour garder les URLs simples
Route::middleware(['auth'])->group(function () {
    // Dashboard admin
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Gestion des patients
    Route::resource('patients', PatientController::class);
    Route::get('patients/export/pdf', [PatientController::class, 'export'])->name('patients.export');

    // Gestion des médecins
    Route::resource('medecins', MedecinController::class);

    // Gestion des rendez-vous
    Route::resource('rendez-vous', RendezVousController::class);
    Route::get('rendez-vous-calendar', [RendezVousController::class, 'calendar'])->name('rendez-vous.calendar');
    Route::put('rendez-vous/{rendezVous}/move', [RendezVousController::class, 'move'])->name('rendez-vous.move');
    Route::put('rendez-vous/{rendezVous}/resize', [RendezVousController::class, 'resize'])->name('rendez-vous.resize');

    // Gestion des consultations
    Route::resource('consultations', ConsultationController::class);
    Route::get('consultations/export/pdf', [ConsultationController::class, 'export'])->name('consultations.export');

    // Messages (Admin)
    Route::get('/admin/messages', [MessageController::class, 'adminIndex'])->name('admin.messages');
    Route::get('/admin/messages/{message}', [MessageController::class, 'show'])->name('admin.messages.show');
    Route::post('/admin/messages/{message}/respond', [MessageController::class, 'respond'])->name('admin.messages.respond');

    // Prescriptions (Admin)
    Route::get('/admin/prescriptions', [PrescriptionController::class, 'index'])->name('admin.prescriptions.index');
    Route::get('/admin/prescriptions/create', [PrescriptionController::class, 'create'])->name('admin.prescriptions.create');
    Route::post('/admin/prescriptions', [PrescriptionController::class, 'store'])->name('admin.prescriptions.store');
    Route::get('/admin/prescriptions/{prescription}', [PrescriptionController::class, 'show'])->name('admin.prescriptions.show');
    Route::get('/admin/prescriptions/{prescription}/edit', [PrescriptionController::class, 'edit'])->name('admin.prescriptions.edit');
    Route::put('/admin/prescriptions/{prescription}', [PrescriptionController::class, 'update'])->name('admin.prescriptions.update');
    Route::delete('/admin/prescriptions/{prescription}', [PrescriptionController::class, 'destroy'])->name('admin.prescriptions.destroy');
    Route::get('/admin/prescriptions/{prescription}/print', [PrescriptionController::class, 'print'])->name('admin.prescriptions.print');

    // Documents
    Route::resource('documents', DocumentController::class);
    Route::get('documents/download/{document}', [DocumentController::class, 'download'])->name('documents.download');
});

// Routes Patient
Route::middleware(['auth'])->prefix('patient')->group(function () {
    // Dashboard patient
    Route::get('/dashboard', function () {
        $user = auth()->user();
        $patient = $user->patient;
        $appointments = $patient->rendezVous()->with('medecin')->orderBy('appointment_date', 'desc')->paginate(5);
        $consultations = $patient->consultations()->with('medecin')->orderBy('consultation_date', 'desc')->paginate(5);
        return view('patients.dashboard', compact('patient', 'appointments', 'consultations'));
    })->name('patient.dashboard');

    // Profil
    Route::get('/profil', function () {
        $user = auth()->user();
        $patient = $user->patient;
        return view('patient.profil', compact('patient'));
    })->name('patient.profil');

    Route::put('/update-photo', [PatientController::class, 'updatePhoto'])->name('patient.update-photo');

    // Mes Rendez-vous
    Route::get('/mes-rendez-vous', function () {
        $user = auth()->user();
        $patient = $user->patient;
        $appointments = $patient->rendezVous()->with('medecin')->orderBy('appointment_date', 'desc')->paginate(10);
        return view('patients.rendez-vous', compact('appointments'));
    })->name('patient.rendez-vous');

    // Mes Consultations
    Route::get('/mes-consultations', function () {
        $user = auth()->user();
        $patient = $user->patient;
        $consultations = $patient->consultations()->with('medecin')->orderBy('consultation_date', 'desc')->paginate(10);
        return view('patients.consultations', compact('consultations'));
    })->name('patient.consultations');

    // Mon Profil
    Route::get('/mon-profil', function () {
        $user = auth()->user();
        $patient = $user->patient;
        return view('patients.profil', compact('patient'));
    })->name('patient.profil');

    // Notifications
    Route::post('/notifications/{id}/mark-as-read', function ($id) {
        auth()->user()->notifications()->where('id', $id)->update(['read_at' => now()]);
        return back();
    })->name('notifications.mark-read');

    // Messages (Patient)
    Route::get('/messages', [MessageController::class, 'patientMessages'])->name('patient.messages');
    Route::get('/messages/create', [MessageController::class, 'create'])->name('patient.messages.create');
    Route::post('/messages', [MessageController::class, 'store'])->name('patient.messages.store');

    // Prescriptions (Patient)
    Route::get('/prescriptions', [PrescriptionController::class, 'patientPrescriptions'])->name('patient.prescriptions');
    Route::get('/prescriptions/{prescription}', [PrescriptionController::class, 'patientShow'])->name('patient.prescriptions.show');

    // Documents (Patient)
    Route::get('/documents', [DocumentController::class, 'patientDocuments'])->name('patient.documents');
    Route::get('/documents/{document}', [DocumentController::class, 'patientShow'])->name('patient.documents.show');



// ============= ESPACE MEDECIN CONNECTÉ =============
Route::prefix('medecin')->middleware(['auth', 'medecin'])->name('medecin.')->group(function () {

    // Dashboard
    Route::get('/dashboard', [MedecinDashboardController::class, 'dashboard'])->name('dashboard');

    // Patients
    Route::get('/patients', [MedecinDashboardController::class, 'patients'])->name('patients');
    Route::get('/patient/{id}/dossier', [MedecinDashboardController::class, 'dossierPatient'])->name('patient.dossier');
    Route::put('/patient/{id}/dossier-medical', [MedecinDashboardController::class, 'updateDossierMedical'])->name('patient.dossier.update');

    // Consultations
    Route::get('/consultations', [MedecinDashboardController::class, 'consultations'])->name('consultations');
    Route::get('/consultation/{id}', [MedecinDashboardController::class, 'consultationDetails'])->name('consultation.details');
    Route::get('/patient/{id}/consultation/create', [MedecinDashboardController::class, 'nouvelleConsultation'])->name('consultation.create');
    Route::post('/patient/{id}/consultation', [MedecinDashboardController::class, 'storeConsultation'])->name('consultation.store');

    // Prescriptions
    Route::get('/prescriptions', [MedecinDashboardController::class, 'prescriptions'])->name('prescriptions');

    // Rendez-vous
    Route::get('/rendezvous', [MedecinDashboardController::class, 'rendezVous'])->name('rendezvous');
    Route::get('/rendezvous/{id}/confirmer', [MedecinDashboardController::class, 'confirmerRendezVous'])->name('rendezvous.confirmer');
    Route::get('/rendezvous/{id}/annuler', [MedecinDashboardController::class, 'annulerRendezVous'])->name('rendezvous.annuler');

    // Messages
    Route::get('/messages', [MedecinDashboardController::class, 'messages'])->name('messages');
    Route::get('/message/{id}', [MedecinDashboardController::class, 'lireMessage'])->name('message.lire');
    Route::post('/message/{id}/repondre', [MedecinDashboardController::class, 'repondreMessage'])->name('message.repondre');

    // Profil
    Route::get('/profil', [MedecinDashboardController::class, 'profil'])->name('profil');
    Route::put('/profil', [MedecinDashboardController::class, 'updateProfil'])->name('profil.update');

    });
});
