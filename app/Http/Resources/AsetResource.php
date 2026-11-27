<?php

namespace App\Http\Resources;

use App\Models\Aset;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Aset
 */
class AsetResource extends JsonResource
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
            'kode' => $this->kode,
            'nama_barang' => $this->nama_barang,
            'kategori' => $this->kategori,
            'merek' => $this->merek,
            'jumlah' => (int) $this->jumlah,
            'lokasi' => $this->lokasi,
            'kondisi' => $this->kondisi,
            'tanggal_pengadaan' => $this->tanggal_pengadaan,
            'catatan' => $this->catatan,
        ];
    }
}
