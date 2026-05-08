<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;

class PatientController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');

        $patients = Patient::with('user')
            ->when($search, function ($query, $search) {
                return $query->where('first_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        if ($request->ajax()) {
            return view('patients.partials.table', compact('patients'))->render();
        }

        return view('patients.index', compact('patients'));
    }

    public function create()
    {
        return view('patients.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
            'birth_date' => 'required|date',
            'gender' => 'required|in:male,female,other',
            'address' => 'required|string',
            'phone' => 'required|string|max:20',
            'medical_history' => 'nullable|string',
            'allergies' => 'nullable|string',
            'current_treatments' => 'nullable|string',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $user = User::create([
            'name' => $validated['first_name'] . ' ' . $validated['last_name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'patient',
        ]);

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('patients', 'public');
        }

        Patient::create([
            'user_id' => $user->id,
            'first_name' => $validated['first_name'],
            'last_name' => $validated['last_name'],
            'birth_date' => $validated['birth_date'],
            'gender' => $validated['gender'],
            'address' => $validated['address'],
            'phone' => $validated['phone'],
            'medical_history' => $validated['medical_history'],
            'allergies' => $validated['allergies'],
            'current_treatments' => $validated['current_treatments'],
            'photo' => $photoPath,
        ]);

        return redirect()->route('patients.index')
            ->with('success', 'Patient créé avec succès');
    }

    public function show(Patient $patient)
    {
        $patient->load(['rendezVous' => function($q) {
            $q->with('medecin')->orderBy('appointment_date', 'desc');
        }, 'consultations' => function($q) {
            $q->with('medecin')->orderBy('consultation_date', 'desc');
        }]);

        return view('patients.show', compact('patient'));
    }

    public function edit(Patient $patient)
    {
        return view('patients.edit', compact('patient'));
    }

    public function update(Request $request, Patient $patient)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'birth_date' => 'required|date',
            'gender' => 'required|in:male,female,other',
            'address' => 'required|string',
            'phone' => 'required|string|max:20',
            'medical_history' => 'nullable|string',
            'allergies' => 'nullable|string',
            'current_treatments' => 'nullable|string',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        if ($request->hasFile('photo')) {
            if ($patient->photo) {
                Storage::disk('public')->delete($patient->photo);
            }
            $validated['photo'] = $request->file('photo')->store('patients', 'public');
        }

        $patient->update($validated);

        if ($request->has('email')) {
            $patient->user->update(['email' => $request->email]);
        }

        return redirect()->route('patients.index')
            ->with('success', 'Patient mis à jour avec succès');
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

    public function destroy(Patient $patient)
    {
        if ($patient->photo) {
            Storage::disk('public')->delete($patient->photo);
        }

        $patient->user->delete();
        $patient->delete();

        return redirect()->route('patients.index')
            ->with('success', 'Patient supprimé avec succès');
    }

    public function export()
    {
        $patients = Patient::with('user')->get();

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('patients.export', compact('patients'));

        return $pdf->download('liste_patients.pdf');
    }

}
