<?php

namespace App\Filament\Admin\Resources\VisitResource\Api\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateVisitRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
			'appointment_id' => 'required',
			'patient_id' => 'required',
			'doctor_id' => 'required',
			'department_id' => 'required',
			'visit_date' => 'required',
			'status' => 'required',
			'complaint' => 'required|string'
		];
    }
}
