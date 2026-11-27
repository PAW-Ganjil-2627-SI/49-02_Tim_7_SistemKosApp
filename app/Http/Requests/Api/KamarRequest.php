<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class KamarRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, list<string>>
     */
    public function rules(): array
    {
        $required = $this->isMethod('PATCH') ? 'sometimes' : 'required';

        return [
            'tipe_kamar' => [$required, 'string', 'max:100'],
            'ukuran' => [$required, 'string', 'max:50'],
            'harga' => [$required, 'numeric', 'min:0'],
            'fasilitas' => [$required, 'string'],
        ];
    }
}
