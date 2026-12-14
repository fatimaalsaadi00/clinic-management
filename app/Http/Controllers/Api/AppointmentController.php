<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAppointmentRequest;
use App\Http\Requests\UpdateAppointmentRequest;
use App\Http\Resources\AppointmentResource;
use App\Models\Appointment;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $appointments = Appointment::with(['doctor', 'patient'])->get();
        return AppointmentResource::collection($appointments);

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreAppointmentRequest $request)
    {
       $appointment = Appointment::create($request->validated());
        $appointment->load(['doctor', 'patient']);

        return new AppointmentResource($appointment);
    }


    /**
     * Display the specified resource.
     */
    public function show(Appointment $appointment)
    {
         $appointment->load(['doctor', 'patient']);
        return new AppointmentResource($appointment); 
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateAppointmentRequest $request, Appointment $appointment)
    {
        $appointment->update($request->validated());
        $appointment->load(['doctor', 'patient']);
        return new AppointmentResource($appointment);
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Appointment $appointment)
    {
        $appointment->delete();
        return response()->json(['message' => 'Appointment deleted successfully']);
    }
    
}
