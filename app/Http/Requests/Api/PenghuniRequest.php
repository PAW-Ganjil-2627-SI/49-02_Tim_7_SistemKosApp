<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PenghuniRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, list<mixed>>
     */
    public function rules(): array
    {
        $required = $this->isMethod('PATCH') ? 'sometimes' : 'required';

        return [
            'nama' => [$required, 'string', 'max:150'],
            'ktp' => [
                $required,
                'string',
                'digits:16',
                Rule::unique('penghunis', 'ktp')->ignore($this->route('penghuni')),
            ],
            'pekerjaan' => [$required, 'string', 'max:100'],
            'hp' => [$required, 'string', 'max:20'],
            'kamar' => ['nullable', 'string', 'max:50'],
            'kd_nama' => [$required, 'string', 'max:150'],
            'kd_hubungan' => [
                $required,
                Rule::in(['Orang Tua', 'Saudara Kandung', 'Wali', 'Lainnya']),
            ],
            'kd_hp' => [$required, 'string', 'max:20'],
        ];
    }
}
