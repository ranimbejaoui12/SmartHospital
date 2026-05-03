<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\DoctorApiController;
use App\Http\Controllers\Api\AppointmentApiController;
use App\Http\Controllers\Api\PatientApiController;
use App\Http\Controllers\Api\DoctorResetPasswordController;
use App\Http\Controllers\Api\AdminApiController;
use App\Http\Controllers\Api\DashboardApiController;
use App\Http\Controllers\RequestController;
use App\Notifications\AttestationStatusChanged;

//////////////////////                ,                v vvvvb b jjj                  PUBLIC ROUTES //////////////////////////


Route::prefix('doctor')->group(function () {
    Route::post('/signup', [DoctorApiController::class, 'signup']);
    Route::post('/login', [DoctorApiController::class, 'login']);
});
    // 🔥 OTP RESET PASSWORD
    Route::prefix('doctor')->group(function () {
    Route::post('/forgot-password', [DoctorResetPasswordController::class, 'sendCode']);
    Route::post('/verify-code', [DoctorResetPasswordController::class, 'verifyCode']);
    Route::post('/reset-password', [DoctorResetPasswordController::class, 'resetWithCode']);
});


Route::prefix('patient')->group(function () {
    Route::post('/signup', [PatientApiController::class, 'signup']);
    Route::post('/login', [PatientApiController::class, 'login']);
});

Route::prefix('admin')->group(function () {
    Route::get('/pending-doctors', [AdminApiController::class, 'pendingDoctors']);
    Route::put('/accept/{id}', [AdminApiController::class, 'acceptDoctor']);
    Route::put('/reject/{id}', [AdminApiController::class, 'rejectDoctor']);
});

///////////////////////////////////////////////////////////////
////////////////////// PROTECTED ROUTES ///////////////////////
///////////////////////////////////////////////////////////////

Route::middleware('auth:sanctum')->group(function () {

    // ✅ CURRENT USER
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    ////////////////// DOCTOR //////////////////

    Route::get('/doctor/my-patients', [DoctorApiController::class, 'myPatients']);
    Route::put('/doctor/update-profile', [DoctorApiController::class, 'updateProfile']);

    ////////////////// PATIENT //////////////////

    Route::get('/patient/me', [PatientApiController::class, 'me']);

    ////////////////// COMMON //////////////////

    Route::get('/patients', [PatientApiController::class, 'index']);
    Route::get('/appointments', [AppointmentApiController::class, 'index']);

    ////////////////// REQUESTS (🔥 المهم) //////////////////

    // ✅ Leave Requests
    Route::post('/leave-request', [RequestController::class, 'storeDoctorRequest']);
    Route::get('/my-leaves', [RequestController::class, 'myLeaveRequests']);

    // ✅ Attestations
    Route::post('/attestation', [RequestController::class, 'storeAttestationRequest']);
    Route::get('/my-attestations', [RequestController::class, 'myAttestations']);

    ////////////////// DASHBOARD //////////////////

    Route::get('/dashboard', [DashboardApiController::class, 'index']);
});
Route::middleware('auth:sanctum')->group(function () {

    Route::get('/appointments/test', [AppointmentApiController::class, 'getDoctorsWithAppointments']);

    Route::patch('/appointments/{id}/status', [AppointmentApiController::class, 'updateStatus']);

});
Route::middleware('auth:sanctum')->get('/notifications', function (Request $request) {
    return response()->json([
        'data' => $request->user()->notifications()->latest()->get()
    ]);
});
Route::middleware('auth:sanctum')->post('/notifications/{id}/read', function ($id, Request $request) {
    $notification = $request->user()->notifications()->findOrFail($id);
    $notification->markAsRead();

    return response()->json(['success' => true]);
});
Broadcast::routes(['middleware' => ['auth:sanctum']]);
