<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\Api\KamarRequest;
use App\Http\Resources\KamarResource;
use App\Models\Kamar;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Symfony\Component\HttpFoundation\Response;

class KamarController extends ApiController
{
    /**
     * Display a paginated listing of rooms.
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $search = $request->string('search')->trim()->toString();

        $kamars = Kamar::query()
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->where(function (Builder $subQuery) use ($search): void {
                    $subQuery->where('tipe_kamar', 'like', "%{$search}%")
                        ->orWhere('ukuran', 'like', "%{$search}%")
                        ->orWhere('fasilitas', 'like', "%{$search}%");
                });
            })
            ->orderByDesc('id')
            ->paginate($this->resolvePerPage($request));

        return KamarResource::collection($kamars);
    }

    /**
     * Store a newly created room.
     */
    public function store(KamarRequest $request): JsonResponse
    {
        $kamar = Kamar::create($request->validated());

        return $this->resourceResponse(
            new KamarResource($kamar),
            'Data kamar berhasil ditambahkan.',
            Response::HTTP_CREATED,
        );
    }

    /**
     * Display the specified room.
     */
    public function show(Kamar $kamar): KamarResource
    {
        return new KamarResource($kamar);
    }

    /**
     * Update the specified room.
     */
    public function update(KamarRequest $request, Kamar $kamar): JsonResponse
    {
        $kamar->update($request->validated());

        return $this->resourceResponse(
            new KamarResource($kamar->fresh()),
            'Data kamar berhasil diperbarui.',
        );
    }

    /**
     * Remove the specified room.
     */
    public function destroy(Kamar $kamar): JsonResponse
    {
        $kamar->delete();

        return response()->json([
            'message' => 'Data kamar berhasil dihapus.',
        ]);
    }
}
