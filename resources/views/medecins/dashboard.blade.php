@extends('layouts.app')

@section('title', 'Dashboard Médecin')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="jumbotron bg-light p-4 mb-4">
                <h1 class="display-5">Bonjour Dr. {{ Auth::user()->name }} 👨‍⚕️</h1>
                <p class="lead">Bienvenue sur votre espace de travail.</p>
            </div>
        </div>
    </div>

    <!-- Statistiques - À adapter selon vos données -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card text-white bg-primary">
                <div class="card-body">
                    <h5 class="card-title">Patients</h5>
                    <h2>{{ $totalPatients ?? 0 }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-success">
                <div class="card-body">
                    <h5 class="card-title">Consultations</h5>
                    <h2>{{ $totalConsultations ?? 0 }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-info">
                <div class="card-body">
                    <h5 class="card-title">Rendez-vous</h5>
                    <h2>{{ $totalRendezVous ?? 0 }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-warning">
                <div class="card-body">
                    <h5 class="card-title">Prescriptions</h5>
                    <h2>{{ $totalPrescriptions ?? 0 }}</h2>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5>Prochains rendez-vous</h5>
                </div>
                <div class="card-body">
                    @if(isset($prochainsRendezVous) && $prochainsRendezVous->count() > 0)
                        <ul class="list-group">
                            @foreach($prochainsRendezVous as $rdv)
                                <li class="list-group-item">
                                    {{ $rdv->date_rendezvous }} - {{ $rdv->patient->user->name }}
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p>Aucun rendez-vous planifié</p>
                    @endif
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5>Actions rapides</h5>
                </div>
                <div class="card-body">
                    <a href="{{ route('medecin.patients') }}" class="btn btn-primary btn-block mb-2">
                        Voir mes patients
                    </a>
                    <a href="{{ route('medecin.profil') }}" class="btn btn-secondary btn-block">
                        Modifier mon profil
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
