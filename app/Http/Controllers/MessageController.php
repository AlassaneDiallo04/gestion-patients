<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MessageController extends Controller
{
    // Patient: Formulaire d'envoi
    public function create()
    {
        return view('messages.create');
    }

    // Patient: Envoyer un message
    public function store(Request $request)
    {
        $request->validate([
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        Message::create([
            'patient_id' => auth()->user()->patient->id,
            'subject' => $request->subject,
            'message' => $request->message,
            'status' => 'non_lu',
        ]);

        return redirect()->route('patient.messages')
            ->with('success', 'Message envoyé avec succès');
    }

    // Patient: Voir ses messages
    public function patientMessages()
    {
        $messages = auth()->user()->patient->messages()->orderBy('created_at', 'desc')->paginate(10);
        return view('messages.patient_index', compact('messages'));
    }

    // Admin: Voir tous les messages
    public function adminIndex()
    {
        $messages = Message::with('patient')->orderBy('created_at', 'desc')->paginate(15);
        $nonLuCount = Message::where('status', 'non_lu')->count();
        return view('messages.admin_index', compact('messages', 'nonLuCount'));
    }

    // Admin: Voir un message
    public function show(Message $message)
    {
        if ($message->status == 'non_lu') {
            $message->update(['status' => 'lu', 'read_at' => now()]);
        }
        return view('messages.admin_show', compact('message'));
    }

    // Admin: Répondre
    public function respond(Request $request, Message $message)
    {
        $request->validate([
            'response' => 'required|string',
        ]);

        $message->update([
            'response' => $request->response,
            'status' => 'repondu',
            'responded_at' => now(),
        ]);

        return redirect()->route('admin.messages')
            ->with('success', 'Réponse envoyée');
    }
}
