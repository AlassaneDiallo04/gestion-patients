<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
    // Admin: Liste des documents
    public function index(Request $request)
    {
        $query = Document::with('patient');

        if ($request->has('patient_id') && $request->patient_id) {
            $query->where('patient_id', $request->patient_id);
        }

        if ($request->has('type') && $request->type) {
            $query->where('type', $request->type);
        }

        $documents = $query->orderBy('created_at', 'desc')->paginate(15);
        $patients = Patient::all();
        $types = $this->getDocumentTypes();

        return view('documents.index', compact('documents', 'patients', 'types'));
    }

    // Admin: Formulaire création
    public function create(Request $request)
    {
        $patients = Patient::all();
        $types = $this->getDocumentTypes();
        $selectedPatient = $request->get('patient_id');

        return view('documents.create', compact('patients', 'types', 'selectedPatient'));
    }

    // Admin: Enregistrer document
    public function store(Request $request)
    {
        $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'title' => 'required|string|max:255',
            'type' => 'required|string',
            'document' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'description' => 'nullable|string',
            'document_date' => 'required|date',
        ]);

        $file = $request->file('document');
        $fileName = time() . '_' . $file->getClientOriginalName();
        $filePath = $file->storeAs('documents/' . $request->patient_id, $fileName, 'public');

        Document::create([
            'patient_id' => $request->patient_id,
            'title' => $request->title,
            'type' => $request->type,
            'file_path' => $filePath,
            'file_name' => $fileName,
            'file_size' => $file->getSize(),
            'file_type' => $file->getMimeType(),
            'description' => $request->description,
            'document_date' => $request->document_date,
        ]);

        return redirect()->route('documents.index')
            ->with('success', 'Document ajouté avec succès');
    }

    // Admin: Voir document
    public function show(Document $document)
    {
        return view('documents.show', compact('document'));
    }

    // Admin: Supprimer document
    public function destroy(Document $document)
    {
        Storage::disk('public')->delete($document->file_path);
        $document->delete();

        return redirect()->route('documents.index')
            ->with('success', 'Document supprimé avec succès');
    }

    // Admin: Télécharger
    public function download(Document $document)
    {
        return Storage::disk('public')->download($document->file_path, $document->file_name);
    }

    // Patient: Voir ses documents
    public function patientDocuments()
    {
        $documents = auth()->user()->patient->documents()
            ->orderBy('document_date', 'desc')
            ->paginate(10);
        $types = $this->getDocumentTypes();

        return view('documents.patient_index', compact('documents', 'types'));
    }

    // Patient: Voir détail document
    public function patientShow(Document $document)
    {
        if ($document->patient_id != auth()->user()->patient->id) {
            abort(403);
        }
        return view('documents.patient_show', compact('document'));
    }

    private function getDocumentTypes()
    {
        return [
            'ordonnance' => 'Ordonnance',
            'analyse' => 'Analyse médicale',
            'radio' => 'Radiographie',
            'scanner' => 'Scanner',
            'compte_rendu' => 'Compte rendu',
            'autre' => 'Autre document',
        ];
    }
}
