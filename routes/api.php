<?php

use App\Http\Controllers\Api\AppointmentController;
use App\Http\Controllers\Api\DoctorController;
use App\Http\Controllers\Api\MedicalServiceController;
use App\Http\Controllers\Api\PatientController;
use App\Http\Controllers\Api\SpecializationController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::apiResource('specializations', SpecializationController::class);
Route::apiResource('doctors', DoctorController::class);
Route::apiResource('patients', PatientController::class);
Route::apiResource('appointments', AppointmentController::class);

Route::patch('appointments/{appointment}/cancel', [AppointmentController::class, 'cancel']);
Route::patch('appointments/{appointment}/reschedule', [AppointmentController::class, 'reschedule']);

Route::get('medical-services/trashed', [MedicalServiceController::class, 'trashed']);
Route::patch('medical-services/{id}/restore', [MedicalServiceController::class, 'restore']);
Route::delete('medical-services/{id}/force-delete', [MedicalServiceController::class, 'forceDelete']);
Route::apiResource('medical-services', MedicalServiceController::class);