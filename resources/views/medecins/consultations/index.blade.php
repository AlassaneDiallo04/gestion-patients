@extends('layouts.app')

@section('title', 'Mes consultations')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <h3>🩺 Mes consultations</h3>
        </div>
        <div class="card-body">
            @if(isset($consultations) && $consultations->count() > 0)
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Patient</th>
                                <th>Motif</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($consultations as $consultation)
                            <tr>
                                <td>{{ $consultation->date_consultation->format('d/m/Y H:i') }}</td>
                                <td>{{ $consultation->patient->user->name }}</td>
                                <td>{{ Str::limit($consultation->motif, 50) }}</td>
                                <td>
                                    <a href="{{ route('medecin.patient.dossier', $consultation->patient_id) }}"
                                       class="btn btn-sm btn-info">
                                        Voir dossier
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                {{ $consultations->links() }}
            @else
                <p>Aucune consultation</p>
            @endif
        </div>
    </div>
</div>
@endsection
