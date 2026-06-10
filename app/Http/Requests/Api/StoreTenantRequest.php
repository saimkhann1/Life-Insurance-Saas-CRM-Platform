<?php

namespace App\Http\Requests\Api;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreTenantRequest extends FormRequest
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
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:tenants,email',
            'phone' => 'nullable|string',

            // Optional Admin Ki Validation (Agar email bheji hai toh rules chalenge)
            'admin_email' => 'nullable|required_with:admin_name|email|unique:users,email',
            'admin_name' => 'nullable|string|max:255',
            'admin_password' => 'nullable|string|min:8',
        ];
    }
}
