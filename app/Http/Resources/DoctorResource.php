<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DoctorResource extends JsonResource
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
            'first_name'     => $this->first_name,
            'last_name'      => $this->last_name,
            'phone'          => $this->phone,
            'email'          => $this->email,
            'is_active'      => (bool) $this->is_active,
            'specialization' => new SpecializationResource($this->whenLoaded('specialization')),
            'created_at'     => $this->created_at?->toDateTimeString(),
        ];
    }
}
