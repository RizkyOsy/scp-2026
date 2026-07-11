<?php

namespace App\Filament\Admin\Resources\VitalSignResource\Api\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateVitalSignRequest extends FormRequest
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
			'blood_pressure' => 'required',
			'temperature' => 'required|numeric',
			'pulse' => 'required',
			'weight' => 'required|numeric',
			'height' => 'required|numeric',
			'initial_complaint' => 'required|string'
		];
    }
}
