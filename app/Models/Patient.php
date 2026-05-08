<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'first_name', 'last_name', 'birth_date', 'gender',
        'address', 'phone', 'photo', 'medical_history', 'allergies', 'current_treatments'
    ];

    protected $casts = [
        'birth_date' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function rendezVous()
    {
        return $this->hasMany(RendezVous::class);
    }

    public function consultations()
    {
        return $this->hasMany(Consultation::class);
    }

    public function getFullNameAttribute()
    {
        return "{$this->first_name} {$this->last_name}";
    }

    public function getAgeAttribute()
    {
        return $this->birth_date->age;
    }

    public function messages()
    {
    return $this->hasMany(Message::class);
    }
    public function prescriptions()
    {
    return $this->hasMany(Prescription::class);
    }
    public function documents()
    {
    return $this->hasMany(Document::class);
    }
    public function dossierMedical()
    {
        return $this->hasOne(DossierMedical::class);
    }

}
