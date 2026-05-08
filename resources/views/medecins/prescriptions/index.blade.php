@extends('layouts.app')

@section('title', 'Mes prescriptions')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <h3>💊 Mes prescriptions</h3>
        </div>
        <div class="card-body">
            @if(isset($prescriptions) && $prescriptions->count() > 0)
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Patient</th>
                                <th>Médicaments</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($prescriptions as $prescription)
                            <tr>
                                <td>{{ $prescription->created_at->format('d/m/Y') }}</td>
                                <td>{{ $prescription->patient->user->name }}</td>
                                <td>{{ Str::limit($prescription->medicaments, 50) }}</td>
                                <td>
                                    <span class="badge {{ $prescription->est_active ? 'bg-success' : 'bg-secondary' }}">
                                        {{ $prescription->est_active ? 'Active' : 'Terminée' }}
                                    </span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                {{ $prescriptions->links() }}
            @else
                <p>Aucune prescription</p>
            @endif
        </div>
    </div>
</div>
@endsection
