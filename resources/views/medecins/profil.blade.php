@extends('layouts.app')

@section('title', 'Mon profil')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3>👨‍⚕️ Mon profil médical</h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('medecin.profil.update') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="form-group">
                            <label>Nom complet</label>
                            <input type="text" class="form-control" value="{{ Auth::user()->name }}" disabled>
                        </div>

                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" class="form-control" value="{{ Auth::user()->email }}" disabled>
                        </div>

                        <div class="form-group">
                            <label>Spécialité</label>
                            <input type="text" name="specialite" class="form-control" value="{{ $medecin->specialite ?? '' }}">
                        </div>

                        <div class="form-group">
                            <label>Téléphone</label>
                            <input type="text" name="telephone" class="form-control" value="{{ $medecin->telephone ?? '' }}">
                        </div>

                        <div class="form-group">
                            <label>Adresse</label>
                            <textarea name="adresse" class="form-control" rows="2">{{ $medecin->adresse ?? '' }}</textarea>
                        </div>

                        <button type="submit" class="btn btn-primary">Mettre à jour</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
