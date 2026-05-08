<?php

namespace App\Http\Controllers;

use App\Models\Medecin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MedecinController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');

        $medecins = Medecin::when($search, function ($query, $search) {
                return $query->where('first_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%")
                    ->orWhere('specialty', 'like', "%{$search}%");
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        if ($request->ajax()) {
            return view('medecins.partials.table', compact('medecins'))->render();
        }

        return view('medecins.index', compact('medecins'));
    }

    public function create()
    {
        return view('medecins.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'specialty' => 'required|string|max:255',
            'address' => 'required|string',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('medecins', 'public');
        }

        Medecin::create($validated);

        return redirect()->route('medecins.index')
            ->with('success', 'Médecin créé avec succès');
    }

    public function show(Medecin $medecin)
    {
        $medecin->load(['rendezVous' => function($q) {
            $q->with('patient')->orderBy('appointment_date', 'desc');
        }, 'consultations' => function($q) {
            $q->with('patient')->orderBy('consultation_date', 'desc');
        }]);

        return view('medecins.show', compact('medecin'));
    }

    public function edit(Medecin $medecin)
    {
        return view('medecins.edit', compact('medecin'));
    }

    public function update(Request $request, Medecin $medecin)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'specialty' => 'required|string|max:255',
            'address' => 'required|string',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        if ($request->hasFile('photo')) {
            if ($medecin->photo) {
                Storage::disk('public')->delete($medecin->photo);
            }
            $validated['photo'] = $request->file('photo')->store('medecins', 'public');
        }

        $medecin->update($validated);

        return redirect()->route('medecins.index')
            ->with('success', 'Médecin mis à jour avec succès');
    }

    public function destroy(Medecin $medecin)
    {
        if ($medecin->photo) {
            Storage::disk('public')->delete($medecin->photo);
        }

        $medecin->delete();

        return redirect()->route('medecins.index')
            ->with('success', 'Médecin supprimé avec succès');
    }

}
