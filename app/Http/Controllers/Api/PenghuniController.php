<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\Api\PenghuniRequest;
use App\Http\Resources\PenghuniResource;
use App\Models\Penghuni;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Symfony\Component\HttpFoundation\Response;

class PenghuniController extends ApiController
{
    /**
     * Display a paginated listing of residents.
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $search = $request->string('search')->trim()->toString();
        $kamar = $request->string('kamar')->trim()->toString();

        $penghunis = Penghuni::query()
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->where(function (Builder $subQuery) use ($search): void {
                    $subQuery->where('nama', 'like', "%{$search}%")
                        ->orWhere('ktp', 'like', "%{$search}%")
                        ->orWhere('pekerjaan', 'like', "%{$search}%")
                        ->orWhere('hp', 'like', "%{$search}%")
                        ->orWhere('kamar', 'like', "%{$search}%");
                });
            })
            ->when($kamar !== '', function (Builder $query) use ($kamar): void {
                $query->where('kamar', $kamar);
            })
            ->latest()
            ->paginate($this->resolvePerPage($request));

        return PenghuniResource::collection($penghunis);
    }

    /**
     * Store a newly created resident.
     */
    public function store(PenghuniRequest $request): JsonResponse
    {
        $penghuni = Penghuni::create($request->validated());

        return $this->resourceResponse(
            new PenghuniResource($penghuni),
            'Data penghuni berhasil ditambahkan.',
            Response::HTTP_CREATED,
        );
    }

    /**
     * Display the specified resident.
     */
    public function show(Penghuni $penghuni): PenghuniResource
    {
        return new PenghuniResource($penghuni);
    }

    /**
     * Update the specified resident.
     */
    public function update(PenghuniRequest $request, Penghuni $penghuni): JsonResponse
    {
        $penghuni->update($request->validated());

        return $this->resourceResponse(
            new PenghuniResource($penghuni->fresh()),
            'Data penghuni berhasil diperbarui.',
        );
    }

    /**
     * Remove the specified resident.
     */
    public function destroy(Penghuni $penghuni): JsonResponse
    {
        $penghuni->delete();

        return response()->json([
            'message' => 'Data penghuni berhasil dihapus.',
        ]);
    }
}
