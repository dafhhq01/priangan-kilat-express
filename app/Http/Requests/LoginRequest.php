<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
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
            'identitas' => 'required|string',
            'password' => 'required|string'
        ];
    }

    public function messages(): array
    {
        return [
            'identitas.required' => ':attribute wajib diisi.',
            'password.required' => ':attribute wajib diisi',
        ];        
    }

    public function attributes(): array
    {
        return [
            'identitas' => 'Email atau Kode Kurir',
            'password' => 'Password'
        ];
    }
}
