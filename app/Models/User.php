<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use App\Enums\UserRoles;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    // ======================
    // FILLABLE
    // ======================
    protected $fillable = [
        'name',
        'lastname',
        'username',
        'email',
        'password',
        'image',
        'phone',
        'role',
        'status',
        'specialty',
    ];

    // ======================
    // HIDDEN
    // ======================
    protected $hidden = [
        'password',
        'remember_token',
    ];

    // ======================
    // CASTS
    // ======================
    protected $casts = [
        'email_verified_at' => 'datetime',
        'role' => UserRoles::class,
    ];

    // ======================
    // DOCTOR PROFILE
    // ======================
    public function doctor()
    {
        return $this->hasOne(Doctor::class);
    }

    // ======================
    // PATIENT PROFILE
    // ======================
    public function patient()
    {
        return $this->hasOne(Patient::class);
    }

    // ======================
    // APPOINTMENTS (AS DOCTOR)
    // ======================
    public function doctorAppointments()
    {
        return $this->hasMany(Appointment::class, 'doctor_id');
    }

    // ======================
    // APPOINTMENTS (AS PATIENT)
    // ======================
    public function patientAppointments()
    {
        return $this->hasMany(Appointment::class, 'patient_id');
    }

    // ======================
    // PRESCRIPTIONS (PATIENT)
    // ======================
    public function prescriptions()
    {
        return $this->hasMany(Prescription::class, 'patient_id');
    }

    // ======================
    // SCANS (PATIENT)
    // ======================
    public function scans()
    {
        return $this->hasMany(Scan::class, 'patient_id');
    }

    // ======================
    // ORIENTATION LETTERS
    // ======================
    public function orientationLtrs()
    {
        return $this->hasMany(OrientationLetter::class, 'user_id');
    }

    // ======================
    // OPTIONAL: GET APPOINTMENTS
    // ======================
    public function appointments()
    {
        return $this->role === UserRoles::DOCTOR
            ? $this->doctorAppointments()
            : $this->patientAppointments();
    }
}