<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserFormRequest;
use App\Http\Requests\UserUpdateFormRequest;
use App\Models\User;
use App\Enums\UserRoles;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UsersController extends Controller
{
    /**
     * Display a listing of all users
     */
    public function index()
    {
        $users = User::all(); // liste kol users
        return view('users.index', ['users' => $users]);
    }

    /**
     * Display a listing of patients (role = PATIENT)
     */
    public function patientsList()
    {
        $patients = User::where('role', UserRoles::PATIENT->value)
                        ->orderBy('lastname')
                        ->get();
        return view('users.patients', ['patients' => $patients]);
    }

    /**
     * Display a listing of doctors (role = DOCTOR)
     */
    public function doctorsList()
    {
        $doctors = User::where('role', UserRoles::DOCTOR->value)
                       ->orderBy('lastname')
                       ->get();
        return view('users.doctors', ['doctors' => $doctors]);
    }

    /**
     * Find doctors by query (AJAX)
     */
    public function findByQuery(Request $request)
    {
        $result = User::select('id', DB::raw("CONCAT(users.name,' ',users.lastname) as text"))
            ->where('role', UserRoles::DOCTOR->value)
            ->where(function($query) {
                $query->where('lastname', 'LIKE', '%' . request('queryTerm') . '%')
                      ->orWhere('name', 'LIKE', '%' . request('queryTerm') . '%');
            })
            ->get();

        return response()->json($result);
    }

    /**
     * Show form for creating new user
     */
    public function create()
    {
        return view('users.create'); // form creation user
    }

    /**
     * Store new user
     */
    public function store(UserFormRequest $request)
    {
        $validated = $request->validated();

        // ⚡ Hash password
        $validated['password'] = Hash::make($validated['password']);

        // ⚡ Force role if not present
        if(!isset($validated['role'])) {
            $validated['role'] = UserRoles::PATIENT->value; // default = patient
        }

        // ⚡ Create user
        $user = User::create($validated);

        return redirect()
            ->route('users.index')
            ->with('success', 'User created! username: ' . $user->username);
    }

    /**
     * Show form for editing user
     */
    public function edit(User $user)
    {
        return view('users.edit', ['user' => $user]);
    }

    /**
     * Update user
     */
    public function update(UserUpdateFormRequest $request, User $user)
    {
        $validated = $request->validated();

        // ⚡ Hash password if present
        if(isset($validated['password']) && $validated['password']) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']); // don't update password if empty
        }

        $user->update($validated);

        return redirect()
            ->route('users.index')
            ->with('success', 'User updated! username: ' . $user->username);
    }

    /**
     * Delete user
     */
    public function destroy(User $user)
    {
        $user->delete();
        return redirect()
            ->route('users.index')
            ->with('success', 'User deleted!');
    }
}
