<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\RescheduleAppointmentRequest;
use App\Http\Requests\StoreAppointmentRequest;
use App\Http\Requests\UpdateAppointmentRequest;
use App\Http\Resources\AppointmentResource;
use App\Models\Appointment;
use Carbon\Carbon;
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
        $data = $request->validated();

        if (isset($data['status']) && $data['status'] !== $appointment->status) {
            // 1. فحص الانتقال المسموح
            if (!$appointment->canTransitionTo($data['status'])) {
                return response()->json([
                    'message' => "انتقال غير مسموح من الحالة ({$appointment->status}) إلى ({$data['status']})."
                ], 422);
            }

            // 2. فحص قواعد الإلغاء إذا كانت الحالة الجديدة cancelled
            if ($data['status'] === 'cancelled') {
                $cancelCheck = $appointment->canBeCancelled();
                if (!$cancelCheck['allowed']) {
                    return response()->json(['message' => $cancelCheck['reason']], 422);
                }
            }
        }

        $appointment->update($data);
        $appointment->load(['doctor', 'patient']);

        return new AppointmentResource($appointment);
    }

    // دالة مخصصة لإلغاء الموعد
    public function cancel(Appointment $appointment)
    {
        $cancelCheck = $appointment->canBeCancelled();
        if (!$cancelCheck['allowed']) {
            return response()->json(['message' => $cancelCheck['reason']], 422);
        }

        $appointment->update(['status' => 'cancelled']);
        $appointment->load(['doctor', 'patient']);

        return new AppointmentResource($appointment);
    }

    // دالة مخصصة لإعادة جدولة الموعد
    public function reschedule(RescheduleAppointmentRequest $request, Appointment $appointment)
    {
        // 1. التأكد من أن حالة الموعد تسمح بإعادة الجدولة
        $rescheduleCheck = $appointment->canBeRescheduled();
        if (!$rescheduleCheck['allowed']) {
            return response()->json(['message' => $rescheduleCheck['reason']], 422);
        }

        $newTime = Carbon::parse($request->validated()['appointment_at']);

        // 2. التحقق من عدم وجود تعارض لدى الطبيب في الوقت الجديد
        $doctorConflict = Appointment::where('doctor_id', $appointment->doctor_id)
            ->where('id', '!=', $appointment->id)
            ->whereIn('status', ['pending', 'confirmed'])
            ->where('appointment_at', $newTime)
            ->exists();

        if ($doctorConflict) {
            return response()->json([
                'message' => 'الطبيب غير متاح في هذا الوقت؛ يوجد موعد آخر محجوز.'
            ], 422);
        }

        // 3. التحقق من عدم وجود تعارض لدى المريض في الوقت الجديد
        $patientConflict = Appointment::where('patient_id', $appointment->patient_id)
            ->where('id', '!=', $appointment->id)
            ->whereIn('status', ['pending', 'confirmed'])
            ->where('appointment_at', $newTime)
            ->exists();

        if ($patientConflict) {
            return response()->json([
                'message' => 'المريض لديه موعد آخر متعارض في نفس الوقت.'
            ], 422);
        }

        // 4. حفظ سجل التعديلات والوقت السابق
        $history = $appointment->reschedule_history ?? [];
        $history[] = [
            'previous_appointment_at' => $appointment->appointment_at->toDateTimeString(),
            'new_appointment_at'      => $newTime->toDateTimeString(),
            'previous_status'         => $appointment->status,
            'rescheduled_at'          => now()->toDateTimeString(),
        ];

        // 5. تحديث الموعد (وإعادته لـ pending ليوافق عليه الطبيب)
        $appointment->update([
            'appointment_at'     => $newTime,
            'status'             => 'pending',
            'notes'              => $request->validated()['notes'] ?? $appointment->notes,
            'reschedule_history' => $history,
        ]);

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