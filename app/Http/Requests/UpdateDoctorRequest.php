<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateDoctorRequest extends FormRequest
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
        $id = $this->route('doctor')->id;
        return [
            'specialization_id' => 'sometimes|required|exists:specializations,id',
            'first_name'        => 'sometimes|required|string|max:255',
            'last_name'         => 'sometimes|required|string|max:255',
            'phone'             => 'sometimes|required|string|unique:doctors,phone,' . $id,
            'email'             => 'sometimes|required|email|unique:doctors,email,' . $id,
            'password'          => 'sometimes|required|string|min:6',
            'is_active'         => 'sometimes|boolean', 
        ];
    }
}
