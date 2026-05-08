<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\Consultation;
use App\Models\Prescription;
use App\Models\RendezVous;
use App\Models\DossierMedical;
use App\Models\Message;
use App\Models\Medecin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class MedecinDashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('medecin'); // Vérifie que l'utilisateur a le rôle médecin
    }

    /**
     * Dashboard du médecin connecté
     */
    public function dashboard()
    {
        $user = Auth::user();
        $medecin = $user->medecin; // Récupère le profil médecin lié à l'user

        // Vérifier que le médecin existe
        if (!$medecin) {
            return redirect()->route('accueil')->with('error', 'Profil médecin non trouvé.');
        }

        // Statistiques
        $totalPatients = Patient::whereHas('consultations', function($query) use ($medecin) {
            $query->where('medecin_id', $medecin->id);
        })->count();

        $totalConsultations = Consultation::where('medecin_id', $medecin->id)->count();
        $totalPrescriptions = Prescription::where('medecin_id', $medecin->id)->count();
        $totalRendezVous = RendezVous::where('medecin_id', $medecin->id)->count();

        // Prochains rendez-vous
        $prochainsRendezVous = RendezVous::where('medecin_id', $medecin->id)
            ->where('date_rendezvous', '>=', now())
            ->with('patient.user')
            ->orderBy('date_rendezvous', 'asc')
            ->take(5)
            ->get();

        // Dernières consultations
        $dernieresConsultations = Consultation::where('medecin_id', $medecin->id)
            ->with('patient.user')
            ->orderBy('date_consultation', 'desc')
            ->take(5)
            ->get();

        // Messages non lus
        $messagesNonLus = Message::where('medecin_id', $medecin->id)
            ->where('status', 'non_lu')
            ->count();

        return view('medecins.dashboard', compact(
            'medecin',
            'totalPatients',
            'totalConsultations',
            'totalPrescriptions',
            'totalRendezVous',
            'prochainsRendezVous',
            'dernieresConsultations',
            'messagesNonLus'
        ));
    }

    /**
     * Liste des patients du médecin connecté
     */
    public function patients()
    {
        $medecin = Auth::user()->medecin;

        $patients = Patient::whereHas('consultations', function($query) use ($medecin) {
            $query->where('medecin_id', $medecin->id);
        })->with('user')->paginate(15);

        return view('medecins.patients', compact('patients'));
    }

    /**
     * Dossier complet d'un patient
     */
    public function dossierPatient($id)
    {
        $medecin = Auth::user()->medecin;
        $patient = Patient::with('user')->findOrFail($id);

        // Vérifier que le médecin a accès à ce patient
        $hasAccess = Consultation::where('medecin_id', $medecin->id)
            ->where('patient_id', $patient->id)
            ->exists();

        if (!$hasAccess) {
            abort(403, 'Vous n\'avez pas accès au dossier de ce patient.');
        }

        // Dossier médical
        $dossierMedical = DossierMedical::firstOrCreate([
            'patient_id' => $patient->id
        ]);

        // Consultations
        $consultations = Consultation::where('patient_id', $patient->id)
            ->where('medecin_id', $medecin->id)
            ->orderBy('date_consultation', 'desc')
            ->get();

        // Prescriptions
        $prescriptions = Prescription::where('patient_id', $patient->id)
            ->where('medecin_id', $medecin->id)
            ->orderBy('created_at', 'desc')
            ->get();

        // Rendez-vous
        $rendezVous = RendezVous::where('patient_id', $patient->id)
            ->where('medecin_id', $medecin->id)
            ->orderBy('date_rendezvous', 'desc')
            ->get();

        return view('medecins.dossier-patient', compact(
            'patient',
            'dossierMedical',
            'consultations',
            'prescriptions',
            'rendezVous'
        ));
    }

    /**
     * Mettre à jour le dossier médical
     */
    public function updateDossierMedical(Request $request, $patientId)
    {
        $medecin = Auth::user()->medecin;
        $patient = Patient::findOrFail($patientId);

        // Vérifier l'accès
        $hasAccess = Consultation::where('medecin_id', $medecin->id)
            ->where('patient_id', $patient->id)
            ->exists();

        if (!$hasAccess) {
            abort(403);
        }

        $dossier = DossierMedical::updateOrCreate(
            ['patient_id' => $patient->id],
            $request->only([
                'antecedents_medicaux',
                'allergies',
                'traitements_en_cours',
                'groupe_sanguin',
                'assurance_maladie',
                'notes_importantes',
                'vaccinations',
                'hospitalisations'
            ])
        );

        return redirect()->back()->with('success', 'Dossier médical mis à jour avec succès.');
    }

    /**
     * Liste des consultations
     */
    public function consultations()
    {
        $medecin = Auth::user()->medecin;

        $consultations = Consultation::where('medecin_id', $medecin->id)
            ->with('patient.user')
            ->orderBy('date_consultation', 'desc')
            ->paginate(15);

        $stats = [
            'total' => $consultations->total(),
            'aujourdhui' => Consultation::where('medecin_id', $medecin->id)
                ->whereDate('date_consultation', today())->count(),
            'semaine' => Consultation::where('medecin_id', $medecin->id)
                ->whereBetween('date_consultation', [now()->startOfWeek(), now()->endOfWeek()])->count(),
        ];

        return view('medecins.consultations', compact('consultations', 'stats'));
    }

    /**
     * Détails d'une consultation
     */
    public function consultationDetails($id)
    {
        $medecin = Auth::user()->medecin;

        $consultation = Consultation::where('medecin_id', $medecin->id)
            ->with(['patient.user', 'prescription'])
            ->findOrFail($id);

        return view('medecins.consultation-details', compact('consultation'));
    }

    /**
     * Liste des prescriptions
     */
    public function prescriptions()
    {
        $medecin = Auth::user()->medecin;

        $prescriptions = Prescription::where('medecin_id', $medecin->id)
            ->with(['patient.user', 'consultation'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        $stats = [
            'actives' => Prescription::where('medecin_id', $medecin->id)->where('est_active', true)->count(),
            'terminees' => Prescription::where('medecin_id', $medecin->id)->where('est_active', false)->count(),
        ];

        return view('medecins.prescriptions', compact('prescriptions', 'stats'));
    }

    /**
     * Liste des rendez-vous
     */
    public function rendezVous()
    {
        $medecin = Auth::user()->medecin;

        $rendezVous = RendezVous::where('medecin_id', $medecin->id)
            ->with('patient.user')
            ->orderBy('date_rendezvous', 'asc')
            ->paginate(15);

        // Filtrer par statut si demandé
        if (request()->has('statut')) {
            $rendezVous = RendezVous::where('medecin_id', $medecin->id)
                ->where('statut', request()->statut)
                ->with('patient.user')
                ->orderBy('date_rendezvous', 'asc')
                ->paginate(15);
        }

        $stats = [
            'planifies' => RendezVous::where('medecin_id', $medecin->id)->where('statut', 'planifie')->count(),
            'confirmes' => RendezVous::where('medecin_id', $medecin->id)->where('statut', 'confirme')->count(),
            'annules' => RendezVous::where('medecin_id', $medecin->id)->where('statut', 'annule')->count(),
            'termines' => RendezVous::where('medecin_id', $medecin->id)->where('statut', 'termine')->count(),
        ];

        return view('medecins.rendez-vous', compact('rendezVous', 'stats'));
    }

    /**
     * Confirmer un rendez-vous
     */
    public function confirmerRendezVous($id)
    {
        $medecin = Auth::user()->medecin;

        $rdv = RendezVous::where('medecin_id', $medecin->id)->findOrFail($id);
        $rdv->statut = 'confirme';
        $rdv->save();

        return redirect()->back()->with('success', 'Rendez-vous confirmé avec succès.');
    }

    /**
     * Annuler un rendez-vous
     */
    public function annulerRendezVous($id)
    {
        $medecin = Auth::user()->medecin;

        $rdv = RendezVous::where('medecin_id', $medecin->id)->findOrFail($id);
        $rdv->statut = 'annule';
        $rdv->save();

        return redirect()->back()->with('success', 'Rendez-vous annulé.');
    }

    /**
     * Messages du médecin
     */
    public function messages()
    {
        $medecin = Auth::user()->medecin;

        $messages = Message::where('medecin_id', $medecin->id)
            ->with('patient.user')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        $nonLus = Message::where('medecin_id', $medecin->id)
            ->where('status', 'non_lu')
            ->count();

        return view('medecins.messages', compact('messages', 'nonLus'));
    }

    /**
     * Lire un message
     */
    public function lireMessage($id)
    {
        $medecin = Auth::user()->medecin;

        $message = Message::where('id', $id)
            ->where('medecin_id', $medecin->id)
            ->with('patient.user')
            ->firstOrFail();

        // Marquer comme lu
        if ($message->status == 'non_lu') {
            $message->update([
                'status' => 'lu',
                'read_at' => now()
            ]);
        }

        return view('medecins.message-show', compact('message'));
    }

    /**
     * Répondre à un message
     */
    public function repondreMessage(Request $request, $id)
    {
        $request->validate([
            'reponse' => 'required|string',
        ]);

        $medecin = Auth::user()->medecin;

        $message = Message::where('id', $id)
            ->where('medecin_id', $medecin->id)
            ->firstOrFail();

        $message->update([
            'reponse' => $request->reponse,
            'status' => 'repondu',
            'repondu_at' => now()
        ]);

        return redirect()->route('medecin.messages')->with('success', 'Réponse envoyée.');
    }

    /**
     * Profil du médecin
     */
    public function profil()
    {
        $user = Auth::user();
        $medecin = $user->medecin;

        return view('medecins.profil', compact('user', 'medecin'));
    }

    /**
     * Mettre à jour le profil
     */
    public function updateProfil(Request $request)
    {
        $user = Auth::user();
        $medecin = $user->medecin;

        $request->validate([
            'name' => 'nullable|string|max:255',
            'telephone' => 'nullable|string|max:20',
            'adresse' => 'nullable|string',
            'specialite' => 'nullable|string|max:255',
            'biographie' => 'nullable|string',
        ]);

        // Mettre à jour l'utilisateur
        if ($request->filled('name')) {
            $user->update(['name' => $request->name]);
        }

        // Mettre à jour le médecin
        $medecin->update($request->only([
            'telephone', 'adresse', 'specialite', 'biographie'
        ]));

        return redirect()->route('medecin.profil')->with('success', 'Profil mis à jour avec succès.');
    }

    /**
     * Nouvelle consultation (formulaire)
     */
    public function nouvelleConsultation($patientId)
    {
        $medecin = Auth::user()->medecin;
        $patient = Patient::with('user')->findOrFail($patientId);

        // Vérifier l'accès
        $hasAccess = Consultation::where('medecin_id', $medecin->id)
            ->where('patient_id', $patient->id)
            ->exists();

        // Si pas d'accès, permettre quand même? Ou refuser
        // Ici on autorise car le médecin peut consulter un nouveau patient

        return view('medecins.consultation-create', compact('patient'));
    }

    /**
     * Enregistrer une consultation
     */
    public function storeConsultation(Request $request, $patientId)
    {
        $medecin = Auth::user()->medecin;
        $patient = Patient::findOrFail($patientId);

        $request->validate([
            'motif' => 'required|string',
            'diagnostic' => 'nullable|string',
            'notes' => 'nullable|string',
            'poids' => 'nullable|numeric',
            'tension' => 'nullable|string',
            'temperature' => 'nullable|string',
        ]);

        $consultation = Consultation::create([
            'patient_id' => $patient->id,
            'medecin_id' => $medecin->id,
            'date_consultation' => now(),
            'motif' => $request->motif,
            'diagnostic' => $request->diagnostic,
            'notes' => $request->notes,
            'poids' => $request->poids,
            'tension_arterielle' => $request->tension,
            'temperature' => $request->temperature,
            'statut' => 'terminee',
        ]);

        return redirect()->route('medecin.patient.dossier', $patient->id)
            ->with('success', 'Consultation ajoutée avec succès.');
    }
}
