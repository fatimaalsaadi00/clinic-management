<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AppointmentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'             => $this->id,
            'appointment_at' => $this->appointment_at,
            'status'         => $this->status,
            'notes'          => $this->notes,
            'reschedule_history' => $this->reschedule_history ?? [],
            'doctor'         => new DoctorResource($this->whenLoaded('doctor')),
            'patient'        => new PatientResource($this->whenLoaded('patient')),
            'created_at'     => $this->created_at?->toDateTimeString(),
        ];
    }
}
