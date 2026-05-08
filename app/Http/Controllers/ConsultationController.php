<?php

namespace App\Http\Controllers;

use App\Models\Consultation;
use App\Models\Patient;
use App\Models\Medecin;
use App\Models\RendezVous;
use Illuminate\Http\Request;

class ConsultationController extends Controller
{
    public function index(Request $request)
    {
        $consultations = Consultation::with(['patient', 'medecin'])
            ->orderBy('consultation_date', 'desc')
            ->paginate(10);

        return view('consultations.index', compact('consultations'));
    }

    public function create(Request $request)
    {
        $patients = Patient::all();
        $medecins = Medecin::all();
        $rendezVous = RendezVous::where('status', 'scheduled')
            ->with(['patient', 'medecin'])
            ->get();

        return view('consultations.create', compact('patients', 'medecins', 'rendezVous'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'medecin_id' => 'required|exists:medecins,id',
            'consultation_date' => 'required|date',
            'diagnosis' => 'required|string',
            'prescription' => 'nullable|string',
            'notes' => 'nullable|string',
            'rendez_vous_id' => 'nullable|exists:rendez_vous,id',
        ]);

        $consultation = Consultation::create($validated);

        if ($consultation->rendez_vous_id) {
            $consultation->rendezVous->update(['status' => 'completed']);
        }

        return redirect()->route('consultations.index')
            ->with('success', 'Consultation enregistrée avec succès');
    }

    public function show(Consultation $consultation)
    {
        $consultation->load(['patient', 'medecin', 'rendezVous']);
        return view('consultations.show', compact('consultation'));
    }

    public function edit(Consultation $consultation)
    {
        $patients = Patient::all();
        $medecins = Medecin::all();
        $rendezVous = RendezVous::all();
        return view('consultations.edit', compact('consultation', 'patients', 'medecins', 'rendezVous'));
    }

    public function update(Request $request, Consultation $consultation)
    {
        $validated = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'medecin_id' => 'required|exists:medecins,id',
            'consultation_date' => 'required|date',
            'diagnosis' => 'required|string',
            'prescription' => 'nullable|string',
            'notes' => 'nullable|string',
            'rendez_vous_id' => 'nullable|exists:rendez_vous,id',
        ]);

        $consultation->update($validated);

        return redirect()->route('consultations.index')
            ->with('success', 'Consultation mise à jour avec succès');
    }

    public function destroy(Consultation $consultation)
    {
        $consultation->delete();

        return redirect()->route('consultations.index')
            ->with('success', 'Consultation supprimée avec succès');
    }

    public function export()
    {
        $consultations = Consultation::with(['patient', 'medecin'])->get();
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('consultations.export', compact('consultations'));
        return $pdf->download('liste_consultations.pdf');
    }
}
