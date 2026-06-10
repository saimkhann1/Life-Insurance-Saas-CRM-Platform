<?php

namespace App\Http\Requests\Api;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateLeadRequest extends FormRequest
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
          'first_name'       => 'sometimes|required|string|max:255',
            'last_name'        => 'sometimes|required|string|max:255',
            'email'            => 'nullable|email|max:255',
            'phone'            => 'nullable|string|max:50',
            'assigned_to'      => 'nullable|exists:users,id',
            'pipeline_id'      => 'sometimes|required|exists:pipelines,id',
            'current_stage_id' => 'sometimes|required|exists:stages,id',
            'custom_fields'    => 'nullable|array',
            'tags'             => 'nullable|array',
            'score'            => 'nullable|integer',
        ];
    }
}
