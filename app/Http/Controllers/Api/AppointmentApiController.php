<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\User;
use Illuminate\Http\Request;

class AppointmentApiController extends Controller
{
    /**
     * Get appointments for the authenticated doctor
     */
    public function index()
    {
        $doctorId = auth()->id();
        
        $appointments = Appointment::with(['patient']) // assure toi que Patient relation existe
            ->where('doctor_id', $doctorId)
            ->orderBy('date', 'desc')
            ->orderBy('start_time', 'asc')
            ->get();
            
        return response()->json([
            'success' => true,
            'data' => $appointments
        ]);
    }

    /**
     * Get appointments for a specific doctor (admin only)
     */
    public function getDoctorAppointments($doctorId)
    {
        if (auth()->user()->role !== 'admin') {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized access'
            ], 403);
        }

        $appointments = Appointment::with(['patient'])
            ->where('doctor_id', $doctorId)
            ->orderBy('date', 'desc')
            ->orderBy('start_time', 'asc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $appointments
        ]);
    }

    /**
     * Get all doctors with their appointment counts (admin only)
     */
    public function getDoctorsWithAppointments()
    {
        if (auth()->user()->role !== 'admin') {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized access'
            ], 403);
        }

        $doctors = User::where('role', 'doctor')
            ->withCount(['doctorAppointments as appointments_count' => function ($query) {
                $query->where('date', '>=', now());
            }])
            ->get();

        return response()->json([
            'success' => true,
            'data' => $doctors
        ]);
    }
    /*public function getAllAppointments()
{
    $appointments = Appointment::with(['patient', 'doctor'])
        ->orderBy('date', 'desc')
        ->orderBy('start_time', 'asc')
        ->get();

    return response()->json([
        'success' => true,
        'count' => $appointments->count(),
        'data' => $appointments
    ]);
}*/
public function updateStatus(Request $request, $id)
{
    $request->validate([
        'status' => 'required|in:pending,confirmed,cancelled,completed,rejected'
    ]);

    $appointment = Appointment::findOrFail($id);

    $appointment->status = $request->status;
    $appointment->save();

    return response()->json([
        'success' => true,
        'message' => 'Appointment updated successfully',
        'data' => $appointment
    ]);
}
}