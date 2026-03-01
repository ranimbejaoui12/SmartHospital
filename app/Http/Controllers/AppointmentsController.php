<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\User;
use App\Enums\UserRoles;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AppointmentsController extends Controller
{
    public function index()
    {
        $appointments = Appointment::with(['doctor', 'patient', 'user'])->get();
        return view('appointments.index', compact('appointments'));
    }

    public function create()
    {
        // Récupérer les utilisateurs selon leur rôle
        $doctors = User::where('role', UserRoles::DOCTOR)->get();
        $patients = User::where('role', UserRoles::PATIENT)->get();

        return view('appointments.create', compact('doctors', 'patients'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'motivation' => 'required|string',
            'date' => 'required|date',
            'start_time' => 'required',
            'end_time' => 'required',
            'doctor_id' => 'required|exists:users,id',
            'patient_id' => 'required|exists:users,id',
        ]);

        Appointment::create([
            'doctor_id' => $request->doctor_id,
            'patient_id' => $request->patient_id,
            'motivation' => $request->motivation,
            'date' => $request->date,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
            'user_id' => auth()->id(),
        ]);

        return redirect()->route('appointments.index')
                         ->with('success', 'Appointment created successfully!');
    }

    public function edit(Appointment $appointment)
    {
        $doctors = User::where('role', UserRoles::DOCTOR)->get();
        $patients = User::where('role', UserRoles::PATIENT)->get();

        return view('appointments.edit', compact('appointment', 'doctors', 'patients'));
    }

    public function update(Request $request, Appointment $appointment)
    {
        $request->validate([
            'motivation' => 'required|string',
            'date' => 'required|date',
            'start_time' => 'required',
            'end_time' => 'required',
            'doctor_id' => 'required|exists:users,id',
            'patient_id' => 'required|exists:users,id',
        ]);

        $appointment->update([
            'doctor_id' => $request->doctor_id,
            'patient_id' => $request->patient_id,
            'motivation' => $request->motivation,
            'date' => $request->date,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
        ]);

        return redirect()->route('appointments.index')
                         ->with('success', 'Appointment updated successfully!');
    }

    public function destroy(Appointment $appointment)
    {
        $appointment->delete();

        return redirect()->route('appointments.index')
                         ->with('success', 'Appointment deleted successfully!');
    }
    public function calendar()
{
    $appointments = Appointment::all();

    $events = [];

    foreach ($appointments as $appointment) {
        $events[] = [
            'title' => 'Appointment',
            'start' => $appointment->date,
            'color' => 'red',
            'url' => route('appointments.byDate', $appointment->date),
        ];
    }

    return view('appointments.calendar', compact('events'));
}
public function updateStatus(Request $request, $id)
    {
        // Trouver le rendez-vous
        $appointment = Appointment::findOrFail($id);

        // Valider que le status est correct
        $request->validate([
            'status' => 'required|in:pending,confirmed,canceled',
        ]);

        // Mettre à jour le status
        $appointment->status = $request->status;
        $appointment->save();

        // Rediriger avec un message
        return redirect()->back()->with('success', 'Appointment status updated!');
    }
public function byDate($date)
{
    $appointments = Appointment::where('date', $date)->get();

    return view('appointments.by-date', compact('appointments', 'date'));
}
}