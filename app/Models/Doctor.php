<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Doctor extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'specialty',
        'phone',
    ];

    // ================= RELATION TO USER =================
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // ================= APPOINTMENTS =================
    public function appointments()
    {
        return $this->hasMany(Appointment::class, 'doctor_id', 'id');
    }

    // ================= LEAVE REQUESTS =================
    public function leaveRequests()
    {
        return $this->hasMany(LeaveRequest::class, 'doctor_id', 'id');
    }

    // ================= ATTESTATIONS =================
    public function attestations()
    {
        return $this->hasMany(Attestation::class, 'doctor_id', 'id');
    }

    // ================= IMPORTANT: NOTIFICATIONS CHANNEL =================
    public function routeNotificationForBroadcast()
    {
        // ⚠️ لازم يكون نفس channel في Laravel Echo / Pusher
        return 'doctor.' . $this->user_id;
    }
}
