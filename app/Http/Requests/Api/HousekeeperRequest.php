<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class HousekeeperRequest extends FormRequest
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
            'nama' => [$required, 'string', 'max:255'],
            'nomor_telepon' => [$required, 'string', 'max:15'],
            'alamat' => [$required, 'string'],
            'tugas_harian' => [$required, 'string', 'max:255'],
            'area_penanganan' => [$required, 'string', 'max:255'],
            'status' => [$required, Rule::in(['Aktif', 'Cuti', 'Nonaktif'])],
        ];
    }
}
