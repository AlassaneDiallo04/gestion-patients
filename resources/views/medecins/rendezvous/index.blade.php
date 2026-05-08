@extends('layouts.app')

@section('title', 'Mes rendez-vous')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <h3>📅 Mes rendez-vous</h3>
        </div>
        <div class="card-body">
            @if(isset($rendezVous) && $rendezVous->count() > 0)
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Date & Heure</th>
                                <th>Patient</th>
                                <th>Motif</th>
                                <th>Statut</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($rendezVous as $rdv)
                            <tr>
                                <td>{{ \Carbon\Carbon::parse($rdv->date_rendezvous)->format('d/m/Y H:i') }}</td>
                                <td>{{ $rdv->patient->user->name }}</td>
                                <td>{{ $rdv->motif ?? '-' }}</td>
                                <td>
                                    <span class="badge bg-{{ $rdv->statut == 'confirme' ? 'success' : ($rdv->statut == 'annule' ? 'danger' : 'warning') }}">
                                        {{ $rdv->statut ?? 'Planifié' }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('medecin.patient.dossier', $rdv->patient_id) }}"
                                       class="btn btn-sm btn-info">
                                        Dossier
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                {{ $rendezVous->links() }}
            @else
                <p>Aucun rendez-vous</p>
            @endif
        </div>
    </div>
</div>
@endsection
