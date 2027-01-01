<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class RescheduleAppointmentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'appointment_at' => 'required|date|after:now', // منع اختيار وقت في الماضي
            'notes'          => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'appointment_at.after' => 'لا يمكن اختيار تاريخ أو وقت في الماضي لإعادة الجدولة.',

            //
        ];
    }
}
