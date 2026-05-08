@extends('layouts.app')

@section('title', 'Mes patients')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <h3>👥 Mes patients</h3>
        </div>
        <div class="card-body">
            @if(isset($patients) && $patients->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Nom</th>
                                <th>Email</th>
                                <th>Téléphone</th>
                                <th>Dernière consultation</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($patients as $patient)
                            <tr>
                                <td>{{ $patient->user->name }}</td>
                                <td>{{ $patient->user->email }}</td>
                                <td>{{ $patient->phone ?? '-' }}</td>
                                <td>{{ $patient->consultations->first() ? $patient->consultations->first()->date_consultation->format('d/m/Y') : 'Jamais' }}</td>
                                <td>
                                    <a href="{{ route('medecin.patient.dossier', $patient->id) }}"
                                       class="btn btn-sm btn-primary">
                                        <i class="fas fa-folder-open"></i> Dossier
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                {{ $patients->links() }}
            @else
                <div class="alert alert-info">
                    Vous n'avez pas encore de patients.
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
