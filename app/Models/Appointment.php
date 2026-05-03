<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Enums\UserRoles;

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

    // ======================
    // DOCTOR RELATION
    // ======================
    public function doctor()
    {
        return $this->belongsTo(User::class, 'doctor_id');
    }

    // ======================
    // PATIENT RELATION
    // ======================
    public function patient()
    {
        return $this->belongsTo(User::class, 'patient_id');
    }

    // ======================
    // CREATED BY USER
    // ======================
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}