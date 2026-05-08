<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Prescription extends Model
{
    use HasFactory;

    protected $fillable = [
        'patient_id', 'medecin_id', 'consultation_id', 'prescription_date',
        'medications', 'instructions', 'observations', 'validity_days'
    ];

    protected $casts = [
        'prescription_date' => 'date',
        'medications' => 'array',
    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function medecin()
    {
        return $this->belongsTo(Medecin::class);
    }

    public function consultation()
    {
        return $this->belongsTo(Consultation::class);
    }

    public function getFormattedMedicationsAttribute()
    {
        if (is_array($this->medications)) {
            return $this->medications;
        }
        return json_decode($this->medications, true) ?? [];
    }
}
