<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAppointmentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'business_id' => 'required|exists:businesses,id',
            'service_id' => 'required|exists:services,id',
            'staff_id' => 'required|exists:staff,id',
            'start_time' => 'required|date|after:now',
            'notes' => 'nullable|string|max:500',
        ];
    }

    /**
     * Get custom error messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'business_id.required' => 'Please select a business.',
            'business_id.exists' => 'The selected business is invalid.',
            'service_id.required' => 'Please select a service.',
            'service_id.exists' => 'The selected service is invalid.',
            'staff_id.required' => 'Please select a staff member.',
            'staff_id.exists' => 'The selected staff member is invalid.',
            'start_time.required' => 'Please select an appointment time.',
            'start_time.date' => 'Please provide a valid date and time.',
            'start_time.after' => 'The appointment must be scheduled for a future date and time.',
            'notes.max' => 'Notes cannot exceed 500 characters.',
        ];
    }
}