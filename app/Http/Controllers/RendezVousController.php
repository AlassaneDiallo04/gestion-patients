<?php

namespace App\Http\Controllers;

use App\Models\RendezVous;
use App\Models\Patient;
use App\Models\Medecin;
use App\Notifications\RendezVousReminder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;
use Carbon\Carbon;

class RendezVousController extends Controller
{
    public function index(Request $request)
    {
        $query = RendezVous::with(['patient', 'medecin']);

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        $rendezVous = $query->orderBy('appointment_date', 'desc')->paginate(10);

        if ($request->ajax()) {
            return view('rendez-vous.partials.table', compact('rendezVous'))->render();
        }

        return view('rendez-vous.index', compact('rendezVous'));
    }

    public function create()
    {
        $patients = Patient::all();
        $medecins = Medecin::all();
        return view('rendez-vous.create', compact('patients', 'medecins'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'medecin_id' => 'required|exists:medecins,id',
            'appointment_date' => 'required|date|after:now',
            'reason' => 'nullable|string',
        ]);

        $rendezVous = RendezVous::create($validated);

        // Envoyer la notification de confirmation au patient
        $patient = $rendezVous->patient;
        if ($patient && $patient->user) {
            $patient->user->notify(new RendezVousReminder($rendezVous, 'confirmation'));
        }

        return redirect()->route('rendez-vous.index')
            ->with('success', 'Rendez-vous créé avec succès. Une confirmation a été envoyée par email.');
    }

    public function show(RendezVous $rendez_vou)  // Changé de $rendezVous à $rendez_vou
    {
    $rendez_vou->load(['patient', 'medecin', 'consultation']);
    return view('rendez-vous.show', compact('rendez_vou'));
    }

    public function edit(RendezVous $rendez_vou)  // Changé de $rendezVous à $rendez_vou
    {
    $patients = Patient::all();
    $medecins = Medecin::all();
    return view('rendez-vous.edit', compact('rendez_vou', 'patients', 'medecins'));
    }

    public function update(Request $request, RendezVous $rendez_vou)  // Changé ici aussi
    {
    $validated = $request->validate([
        'patient_id' => 'required|exists:patients,id',
        'medecin_id' => 'required|exists:medecins,id',
        'appointment_date' => 'required|date',
        'status' => 'required|in:scheduled,completed,cancelled',
        'reason' => 'nullable|string',
    ]);

    $rendez_vou->update($validated);

    return redirect()->route('rendez-vous.index')
        ->with('success', 'Rendez-vous mis à jour avec succès');


        // Envoyer une notification si le rendez-vous est annulé
        if ($oldStatus != 'cancelled' && $validated['status'] == 'cancelled') {
            $patient = $rendezVous->patient;
            if ($patient && $patient->user) {
                $patient->user->notify(new RendezVousReminder($rendezVous, 'cancelled'));
            }
        }

        // Envoyer une notification si la date change
        if ($rendezVous->wasChanged('appointment_date')) {
            $patient = $rendezVous->patient;
            if ($patient && $patient->user) {
                $patient->user->notify(new RendezVousReminder($rendezVous, 'confirmation'));
            }
        }

        return redirect()->route('rendez-vous.index')
            ->with('success', 'Rendez-vous mis à jour avec succès');
    }

    public function destroy(RendezVous $rendez_vou)
    {
    try {
        // Supprimer la consultation associée si elle existe
        if ($rendez_vou->consultation) {
            $rendez_vou->consultation->delete();
        }

        // Supprimer le rendez-vous
        $rendez_vou->delete();

        return redirect()->route('rendez-vous.index')
            ->with('success', 'Rendez-vous supprimé avec succès');
    } catch (\Exception $e) {
        return redirect()->route('rendez-vous.index')
            ->with('error', 'Erreur lors de la suppression : ' . $e->getMessage());
        }
    }

    public function calendar()
    {
        $rendezVous = RendezVous::with(['patient', 'medecin'])->get();
        return view('rendez-vous.calendar', compact('rendezVous'));
    }

    // Commande pour envoyer les rappels automatiques (à exécuter quotidiennement)
    public static function sendDailyReminders()
    {
        $tomorrow = Carbon::tomorrow();
        $dayAfter = Carbon::tomorrow()->addDay();

        $rendezVous = RendezVous::whereBetween('appointment_date', [$tomorrow, $dayAfter])
            ->where('status', 'scheduled')
            ->get();

        foreach ($rendezVous as $rdv) {
            $patient = $rdv->patient;
            if ($patient && $patient->user) {
                $patient->user->notify(new RendezVousReminder($rdv, 'reminder'));
            }
        }

        return count($rendezVous);
    }

    public function move(Request $request, RendezVous $rendezVous)
    {
        try {
            $newStart = Carbon::parse($request->start);
            $rendezVous->update([
                'appointment_date' => $newStart
            ]);

            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()]);
        }
    }

    /**
    * Redimensionner un rendez-vous (changer la durée)
    */
    public function resize(Request $request, RendezVous $rendezVous)
    {
        try {
            // Pour l'instant, on ne gère que la date de fin
            // Vous pouvez ajouter un champ 'end_date' dans la table si nécessaire
            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()]);
        }
    }

}
