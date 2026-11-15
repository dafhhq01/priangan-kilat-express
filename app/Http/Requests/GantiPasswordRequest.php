<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class GantiPasswordRequest extends FormRequest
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
            'password_lama' => 'required|string|current_password',
            'password' => 'required|string|min:8|confirmed|different:password_lama'
        ];
    }

    public function messages(): array
    {
        return [
            'password_lama:required' => ':attribute wajib diisi',
            'password_lama:current_password' => ':attribute password tidak cocok dengan password saat ini',
            'password:required' => ':attribute wajib diisi',
            'password:min' => ':attribute minimal harus :min karakter',
            'password:confirted' => 'Konfirmasi :attribute tidak cocok',
            'password:different' => ":attribute harus berbeda dari password lama"
        ];
    }

    public function attributes(): array
    {
        return [
            'password_lama' => 'Password lama',
            'password' => 'Password baru'
        ];
    }
}
