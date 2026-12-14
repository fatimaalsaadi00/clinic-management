<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdatePatientRequest extends FormRequest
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
        $id = $this->route('patient')->id;
        return [
            'first_name'    => 'sometimes|required|string|max:255',
            'last_name'     => 'sometimes|required|string|max:255',
            'phone'         => 'sometimes|required|string|unique:patients,phone,' . $id,
            'email'         => 'nullable|email|unique:patients,email,' . $id,
            'password'      => 'sometimes|required|string|min:6',
            'date_of_birth' => 'nullable|date',
            'gender'        => 'nullable|string|in:male,female',
            'address'       => 'nullable|string',

        ];
    }
}
