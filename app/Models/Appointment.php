<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Appointment extends Model
{
    use HasFactory;

    protected $fillable = [
        'doctor_id',
        'patient_id',
        'motivation',
        'date',
        'start_time',
        'end_time',
        'status',
        'user_id',
    ];

    // Le docteur
    public function doctor()
    {
        return $this->belongsTo(User::class, 'doctor_id');
    }

    // Le patient
    public function patient()
    {
        return $this->belongsTo(User::class, 'patient_id');
    }

    // L'utilisateur qui a créé le rendez-vous
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
