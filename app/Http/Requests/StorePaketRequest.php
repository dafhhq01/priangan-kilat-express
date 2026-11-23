<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use App\Services\Telepon;

class StorePaketRequest extends FormRequest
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
            'pelanggan_id' => ['required', 'exists:pelanggans,id'],
            'penerima_nama' => ['required', 'string', 'max:100'],
            'penerima_telepon' => [
                'required',
                'string',
                function (string $attribute, mixed $value, \Closure $fail) {
                    if (! Telepon::valid((string) $value)) {
                        $fail('Nomor telepon penerima tidak valid (harus diawali 08/+62/62 dan 10–13 digit angka).');
                    }
                },
            ],
            'penerima_alamat' => ['required', 'string', 'max:255'],
            'kota_tujuan' => ['required', 'string', 'max:100'],
            'berat_kg' => ['required', 'numeric', 'min:0.01'],
            'panjang_cm' => ['nullable', 'numeric', 'min:0.1', 'max:1000'],
            'lebar_cm' => ['nullable', 'numeric', 'min:0.1', 'max:1000'],
            'tinggi_cm' => ['nullable', 'numeric', 'min:0.1', 'max:1000'],
            'layanan' => ['required', 'in:reguler,express'],
            'nilai_cod' => ['nullable', 'integer', 'min:0'],
            'pakai_asuransi' => ['nullable', 'boolean'],
            'nilai_barang' => ['nullable', 'integer', 'min:0', 'required_if:pakai_asuransi,1'],
            'zona_manual' => ['nullable', 'in:1,2,3'],
        ];
    }
}
