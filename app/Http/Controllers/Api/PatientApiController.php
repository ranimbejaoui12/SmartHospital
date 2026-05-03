<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Patient;
use Illuminate\Support\Facades\Hash;
use App\Enums\UserRoles;
use Illuminate\Support\Facades\Auth;

class PatientApiController extends Controller
{
    // ===== REGISTER PATIENT =====
    public function signup(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'lastname' => 'required|string|max:255',
            'username' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',

        ]);

        $user = User::create([
            'name' => $validated['name'],
            'lastname' => $validated['lastname'],
            'username' => $validated['username'],
            'phone' => $validated['phone'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => UserRoles::PATIENT,

        ]);

        $patient = Patient::create([
            'user_id' => $user->id,
            'name' => $user->name,
            'lastname' => $user->lastname,
            'username' => $user->username,
            'phone' => $user->phone,
            'email' => $user->email,
            'doctor_id' => $request->doctor_id ?? null, // لازم doctor_id باش يربطو
            ]);

        return response()->json([
            'message' => 'Patient registered successfully',
            'user' => $user,
            'patient' => $patient
        ], 201);
    }

    // ===== LOGIN PATIENT =====
    public function login(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string|min:6',
        ]);

        $user = User::where('email', $validated['email'])
                    ->where('role', UserRoles::PATIENT)
                    ->first();

        if (!$user || !Hash::check($validated['password'], $user->password)) {
            return response()->json(['message' => 'Invalid credentials'], 401);
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => 'Patient logged in successfully',
            'user' => $user,
            'patient' => $user->patient,
            'access_token' => $token,
            'token_type' => 'Bearer'
        ], 200);
    }

    // ===== GET LOGGED-IN PATIENT INFO =====
    public function me(Request $request)
    {
        $patient = Auth::user()->patient;
        return response()->json($patient);
    }

    // ===== GET ALL PATIENTS FOR LOGGED-IN DOCTOR =====
    public function index()
    {
        $doctor = Auth::user();

        if ($doctor->role !== UserRoles::DOCTOR) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        // patients المرتبطين بال doctor
        //$patients = Patient::all();
        //$patients = Patient::where('doctor_id', $doctor->id)->get();
        $patients = User::where('role', UserRoles::PATIENT->value)->get();
        return response()->json($patients, 200);
    }
    public function updateNotes(Request $request, $id)
    {
        $doctor = Auth::user();

        // ✅ vérifier que c'est bien un doctor
        if ($doctor->role !== UserRoles::DOCTOR) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        // ✅ trouver le patient
        $patient = User::find($id);
        if (!$patient) {
            return response()->json(['message' => 'Patient not found'], 404);
        }

        // ✅ mettre à jour la note
        $patient->notes = $request->notes;
        $patient->save();

        return response()->json([
            'message' => 'Notes updated',
            'notes' => $patient->notes
        ], 200);
    }
}
