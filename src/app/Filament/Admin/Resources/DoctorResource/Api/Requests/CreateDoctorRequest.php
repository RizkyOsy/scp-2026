<?php

namespace App\Filament\Admin\Resources\DoctorResource\Api\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateDoctorRequest extends FormRequest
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
			'department_id' => 'required',
			'sip_number' => 'required',
			'specialization' => 'required',
			'phone' => 'required',
			'is_active' => 'required'
		];
    }
}
