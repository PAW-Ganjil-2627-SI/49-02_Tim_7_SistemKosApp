<?php

namespace App\Http\Resources;

use App\Models\Penghuni;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Penghuni
 */
class PenghuniResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'nama' => $this->nama,
            'ktp' => $this->ktp,
            'pekerjaan' => $this->pekerjaan,
            'hp' => $this->hp,
            'kamar' => $this->kamar,
            'kd_nama' => $this->kd_nama,
            'kd_hubungan' => $this->kd_hubungan,
            'kd_hp' => $this->kd_hp,
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}
