<?php

namespace App\Http\Resources;

use App\Models\Housekeeper;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Housekeeper
 */
class HousekeeperResource extends JsonResource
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
            'nomor_telepon' => $this->nomor_telepon,
            'alamat' => $this->alamat,
            'tugas_harian' => $this->tugas_harian,
            'area_penanganan' => $this->area_penanganan,
            'status' => $this->status,
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}
