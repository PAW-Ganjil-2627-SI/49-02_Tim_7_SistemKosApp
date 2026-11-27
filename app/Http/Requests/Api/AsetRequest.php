<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AsetRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Support both "nama_barang" and the web-form alias "nama".
     */
    protected function prepareForValidation(): void
    {
        if (! $this->has('nama_barang') && $this->has('nama')) {
            $this->merge([
                'nama_barang' => $this->input('nama'),
            ]);
        }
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
            'nama_barang' => [$required, 'string', 'max:255'],
            'kategori' => [$required, Rule::in(['Elektronik', 'Furnitur', 'Lainnya'])],
            'merek' => ['nullable', 'string', 'max:255'],
            'jumlah' => [$required, 'integer', 'min:1'],
            'lokasi' => ['nullable', 'string', 'max:255'],
            'kondisi' => [$required, Rule::in(['Baik', 'Cukup', 'Rusak'])],
            'tanggal_pengadaan' => ['nullable', 'date'],
            'catatan' => ['nullable', 'string'],
        ];
    }
}
