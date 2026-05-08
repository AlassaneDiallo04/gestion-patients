<?php

namespace App\Http\Controllers;

use App\Models\Prescription;
use App\Models\Patient;
use App\Models\Medecin;
use App\Models\Consultation;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class PrescriptionController extends Controller
{
    // Admin: Liste des ordonnances
    public function index()
    {
        $prescriptions = Prescription::with(['patient', 'medecin'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);
        return view('prescriptions.index', compact('prescriptions'));
    }

    // Admin: Formulaire création
    public function create(Request $request)
    {
        $patients = Patient::all();
        $medecins = Medecin::all();
        $consultations = Consultation::with('patient')
            ->orderBy('consultation_date', 'desc')
            ->get();
        $selectedPatient = $request->get('patient_id');
        return view('prescriptions.create', compact('patients', 'medecins', 'consultations', 'selectedPatient'));
    }

    // Admin: Enregistrer ordonnance
    public function store(Request $request)
    {
        $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'medecin_id' => 'required|exists:medecins,id',
            'medications' => 'required|array|min:1',
            'medications.*.name' => 'required|string',
            'medications.*.dosage' => 'required|string',
            'medications.*.duration' => 'required|string',
            'instructions' => 'nullable|string',
            'observations' => 'nullable|string',
            'validity_days' => 'nullable|integer',
        ]);

        $prescription = Prescription::create([
            'patient_id' => $request->patient_id,
            'medecin_id' => $request->medecin_id,
            'consultation_id' => $request->consultation_id,
            'prescription_date' => now(),
            'medications' => json_encode($request->medications),
            'instructions' => $request->instructions,
            'observations' => $request->observations,
            'validity_days' => $request->validity_days,
        ]);

        return redirect()->route('admin.prescriptions.show', $prescription)
            ->with('success', 'Ordonnance créée avec succès');
    }

    // Admin: Voir ordonnance
    public function show(Prescription $prescription)
    {
        return view('prescriptions.show', compact('prescription'));
    }

    // Admin: Modifier ordonnance
    public function edit(Prescription $prescription)
    {
        $patients = Patient::all();
        $medecins = Medecin::all();
        $consultations = Consultation::all();
        return view('prescriptions.edit', compact('prescription', 'patients', 'medecins', 'consultations'));
    }

    public function update(Request $request, Prescription $prescription)
    {
        $request->validate([
            'medecin_id' => 'required|exists:medecins,id',
            'medications' => 'required|array|min:1',
            'medications.*.name' => 'required|string',
            'medications.*.dosage' => 'required|string',
            'medications.*.duration' => 'required|string',
            'instructions' => 'nullable|string',
            'observations' => 'nullable|string',
            'validity_days' => 'nullable|integer',
        ]);

        $prescription->update([
            'medecin_id' => $request->medecin_id,
            'medications' => json_encode($request->medications),
            'instructions' => $request->instructions,
            'observations' => $request->observations,
            'validity_days' => $request->validity_days,
        ]);

        return redirect()->route('admin.prescriptions.show', $prescription)
            ->with('success', 'Ordonnance mise à jour');
    }

    // Admin: Supprimer
    public function destroy(Prescription $prescription)
    {
        $prescription->delete();
        return redirect()->route('admin.prescriptions.index')
            ->with('success', 'Ordonnance supprimée');
    }

    // Patient: Voir ses ordonnances
    public function patientPrescriptions()
    {
        $prescriptions = auth()->user()->patient->prescriptions()
            ->with('medecin')
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        return view('prescriptions.patient_index', compact('prescriptions'));
    }

    // Patient: Voir détail ordonnance
    public function patientShow(Prescription $prescription)
    {
        if ($prescription->patient_id != auth()->user()->patient->id) {
            abort(403);
        }
        return view('prescriptions.patient_show', compact('prescription'));
    }

    // Impression PDF
    public function print(Prescription $prescription)
    {
        $pdf = Pdf::loadView('prescriptions.pdf', compact('prescription'));
        return $pdf->download('ordonnance_' . $prescription->id . '.pdf');
    }
}
