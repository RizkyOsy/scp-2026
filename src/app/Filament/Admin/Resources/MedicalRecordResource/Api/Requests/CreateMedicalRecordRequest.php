<?php

namespace App\Filament\Admin\Resources\MedicalRecordResource\Api\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateMedicalRecordRequest extends FormRequest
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
			'visit_id' => 'required',
			'doctor_id' => 'required',
			'subjective' => 'required|string',
			'objective' => 'required|string',
			'assessment' => 'required|string',
			'plan' => 'required|string',
			'diagnosis' => 'required',
			'action' => 'required|string',
			'status' => 'required'
		];
    }
}
