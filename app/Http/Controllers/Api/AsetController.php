<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\Api\AsetRequest;
use App\Http\Resources\AsetResource;
use App\Models\Aset;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Symfony\Component\HttpFoundation\Response;

class AsetController extends ApiController
{
    /**
     * Display a paginated listing of assets.
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $search = $request->string('search')->trim()->toString();
        $kategori = $request->string('kategori')->trim()->toString();
        $kondisi = $request->string('kondisi')->trim()->toString();

        $asets = Aset::query()
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->where(function (Builder $subQuery) use ($search): void {
                    $subQuery->where('kode', 'like', "%{$search}%")
                        ->orWhere('nama_barang', 'like', "%{$search}%")
                        ->orWhere('merek', 'like', "%{$search}%")
                        ->orWhere('lokasi', 'like', "%{$search}%");
                });
            })
            ->when($kategori !== '', function (Builder $query) use ($kategori): void {
                $query->where('kategori', $kategori);
            })
            ->when($kondisi !== '', function (Builder $query) use ($kondisi): void {
                $query->where('kondisi', $kondisi);
            })
            ->orderByDesc('id')
            ->paginate($this->resolvePerPage($request));

        return AsetResource::collection($asets);
    }

    /**
     * Store a newly created asset with an auto-generated unique code.
     */
    public function store(AsetRequest $request): JsonResponse
    {
        $validated = $request->validated();

        do {
            $kode = 'AST-'.random_int(1000, 9999);
        } while (Aset::where('kode', $kode)->exists());

        $aset = Aset::create([
            'kode' => $kode,
            'nama_barang' => $validated['nama_barang'],
            'kategori' => $validated['kategori'],
            'merek' => $validated['merek'] ?? null,
            'jumlah' => $validated['jumlah'],
            'lokasi' => $validated['lokasi'] ?? null,
            'kondisi' => $validated['kondisi'],
            'tanggal_pengadaan' => $validated['tanggal_pengadaan'] ?? now()->toDateString(),
            'catatan' => $validated['catatan'] ?? null,
        ]);

        return $this->resourceResponse(
            new AsetResource($aset),
            'Data aset berhasil ditambahkan.',
            Response::HTTP_CREATED,
        );
    }

    /**
     * Display the specified asset.
     */
    public function show(Aset $aset): AsetResource
    {
        return new AsetResource($aset);
    }

    /**
     * Update the specified asset.
     */
    public function update(AsetRequest $request, Aset $aset): JsonResponse
    {
        $validated = $request->validated();

        if (array_key_exists('tanggal_pengadaan', $validated) && $validated['tanggal_pengadaan'] === null) {
            unset($validated['tanggal_pengadaan']);
        }

        $aset->update($validated);

        return $this->resourceResponse(
            new AsetResource($aset->fresh()),
            'Data aset berhasil diperbarui.',
        );
    }

    /**
     * Remove the specified asset.
     */
    public function destroy(Aset $aset): JsonResponse
    {
        $aset->delete();

        return response()->json([
            'message' => 'Data aset berhasil dihapus.',
        ]);
    }
}
