<?php

namespace App\Filament\Admin\Resources\PatientResource\Api\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreatePatientRequest extends FormRequest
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
			'user_id' => 'required',
			'mr_number' => 'required',
			'nik' => 'required',
			'name' => 'required',
			'dob' => 'required|date',
			'gender' => 'required',
			'phone' => 'required',
			'address' => 'required|string'
		];
    }
}
