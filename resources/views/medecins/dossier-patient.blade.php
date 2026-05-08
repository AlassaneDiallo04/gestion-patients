@extends('layouts.app')

@section('title', 'Dossier patient')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <h3>📋 Dossier médical - {{ $patient->user->name }}</h3>
        </div>
        <div class="card-body">
            <!-- Navigation par onglets -->
            <ul class="nav nav-tabs" id="patientTab" role="tablist">
                <li class="nav-item">
                    <a class="nav-link active" id="info-tab" data-toggle="tab" href="#info" role="tab">
                        Informations
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" id="consultations-tab" data-toggle="tab" href="#consultations" role="tab">
                        Consultations
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" id="prescriptions-tab" data-toggle="tab" href="#prescriptions" role="tab">
                        Prescriptions
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" id="dossier-tab" data-toggle="tab" href="#dossier" role="tab">
                        Dossier médical
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" id="rdv-tab" data-toggle="tab" href="#rdv" role="tab">
                        Rendez-vous
                    </a>
                </li>
            </ul>

            <div class="tab-content mt-3">
                <!-- Onglet Informations -->
                <div class="tab-pane fade show active" id="info" role="tabpanel">
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Nom :</strong> {{ $patient->user->name }}</p>
                            <p><strong>Email :</strong> {{ $patient->user->email }}</p>
                            <p><strong>Téléphone :</strong> {{ $patient->phone ?? 'Non renseigné' }}</p>
                        </div>
                    </div>
                </div>

                <!-- Onglet Consultations -->
                <div class="tab-pane fade" id="consultations" role="tabpanel">
                    @foreach($consultations as $consultation)
                        <div class="card mb-2">
                            <div class="card-body">
                                <strong>Date :</strong> {{ $consultation->date_consultation->format('d/m/Y H:i') }}<br>
                                <strong>Motif :</strong> {{ $consultation->motif }}<br>
                                <strong>Diagnostic :</strong> {{ $consultation->diagnostic ?? '-' }}
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Onglet Prescriptions -->
                <div class="tab-pane fade" id="prescriptions" role="tabpanel">
                    @foreach($prescriptions as $prescription)
                        <div class="card mb-2">
                            <div class="card-body">
                                <strong>Médicaments :</strong> {{ $prescription->medicaments }}<br>
                                <strong>Posologie :</strong> {{ $prescription->posologie }}
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Onglet Dossier médical -->
                <div class="tab-pane fade" id="dossier" role="tabpanel">
                    <form action="{{ route('medecin.patient.dossier.update', $patient->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="form-group">
                            <label>Antécédents médicaux</label>
                            <textarea name="antecedents_medicaux" class="form-control" rows="3">{{ $dossierMedical->antecedents_medicaux ?? '' }}</textarea>
                        </div>

                        <div class="form-group">
                            <label>Allergies</label>
                            <textarea name="allergies" class="form-control" rows="3">{{ $dossierMedical->allergies ?? '' }}</textarea>
                        </div>

                        <div class="form-group">
                            <label>Traitements en cours</label>
                            <textarea name="traitements_en_cours" class="form-control" rows="3">{{ $dossierMedical->traitements_en_cours ?? '' }}</textarea>
                        </div>

                        <button type="submit" class="btn btn-primary">Enregistrer</button>
                    </form>
                </div>

                <!-- Onglet Rendez-vous -->
                <div class="tab-pane fade" id="rdv" role="tabpanel">
                    @foreach($rendezVous as $rdv)
                        <div class="card mb-2">
                            <div class="card-body">
                                <strong>Date :</strong> {{ \Carbon\Carbon::parse($rdv->date_rendezvous)->format('d/m/Y H:i') }}<br>
                                <strong>Statut :</strong> {{ $rdv->statut ?? 'Planifié' }}
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
