<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DossierMedical extends Model
{
    use HasFactory;

    protected $table = 'dossier_medical';

    protected $fillable = [
        'patient_id',
        'antecedents_medicaux',
        'allergies',
        'traitements_en_cours',
        'groupe_sanguin',
        'assurance_maladie',
        'notes_importantes',
        'vaccinations',
        'hospitalisations'
    ];

    // Relation avec Patient
    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }
}
