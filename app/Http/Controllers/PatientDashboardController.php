<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PatientDashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $patient = $user->patient;
        $appointments = $patient->rendezVous()->with('medecin')->orderBy('appointment_date', 'desc')->paginate(5);
        $consultations = $patient->consultations()->with('medecin')->orderBy('consultation_date', 'desc')->paginate(5);

        return view('patient.dashboard', compact('patient', 'appointments', 'consultations'));
    }

    public function updatePhoto(Request $request)
    {
    $request->validate([
        'photo' => 'required|image|mimes:jpg,jpeg,png|max:2048'
    ]);

    $patient = auth()->user()->patient;

    if ($patient->photo) {
        Storage::disk('public')->delete($patient->photo);
    }

    $photoPath = $request->file('photo')->store('patients', 'public');
    $patient->update(['photo' => $photoPath]);

    return back()->with('success', 'Photo mise à jour avec succès');
    }
}
