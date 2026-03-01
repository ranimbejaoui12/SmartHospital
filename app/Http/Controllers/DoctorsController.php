<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class DoctorsController extends Controller
{
    public function index()
    {
        $doctors = User::where('role', 'DOCTOR')->get();
        return view('doctors.index', compact('doctors'));
    }

    public function create()
    {
        return view('doctors.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'specialty' => 'required',
            'phone' => 'required',
            'email' => 'required|email|unique:users,email',
        ]);

       User::create([
    'name' => $request->name,
    'specialty' => $request->specialty,
    'phone' => $request->phone,
    'email' => $request->email,
    'role' => 'DOCTOR',
    'password' => bcrypt('password123'),
]);

        return redirect()->route('doctors.index')->with('success', 'Doctor added successfully!');
    }

    public function show(User $doctor)
    {
        return view('doctors.show', compact('doctor'));
    }

    public function edit(User $doctor)
    {
        return view('doctors.edit', compact('doctor'));
    }

    public function update(Request $request, User $doctor)
{
    $request->validate([
        'name' => 'required',
        'specialty' => 'required',
        'phone' => 'required',
        'email' => 'required|email|unique:users,email,' . $doctor->id,
    ]);

    $doctor->update($request->only('name', 'specialty', 'phone', 'email'));

    return redirect()->route('doctors.index')->with('success', 'Doctor updated successfully!');
}

    public function destroy(User $doctor)
    {
        $doctor->delete();
        return redirect()->route('doctors.index')->with('success', 'Doctor deleted successfully!');
    }
}
