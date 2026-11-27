<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\Api\HousekeeperRequest;
use App\Http\Resources\HousekeeperResource;
use App\Models\Housekeeper;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Symfony\Component\HttpFoundation\Response;

class HousekeeperController extends ApiController
{
    /**
     * Display a paginated listing of housekeepers.
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $search = $request->string('search')->trim()->toString();
        $status = $request->string('status')->trim()->toString();

        $housekeepers = Housekeeper::query()
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->where(function (Builder $subQuery) use ($search): void {
                    $subQuery->where('nama', 'like', "%{$search}%")
                        ->orWhere('nomor_telepon', 'like', "%{$search}%")
                        ->orWhere('tugas_harian', 'like', "%{$search}%")
                        ->orWhere('area_penanganan', 'like', "%{$search}%");
                });
            })
            ->when($status !== '', function (Builder $query) use ($status): void {
                $query->where('status', $status);
            })
            ->orderByDesc('id')
            ->paginate($this->resolvePerPage($request));

        return HousekeeperResource::collection($housekeepers);
    }

    /**
     * Store a newly created housekeeper.
     */
    public function store(HousekeeperRequest $request): JsonResponse
    {
        $housekeeper = Housekeeper::create($request->validated());

        return $this->resourceResponse(
            new HousekeeperResource($housekeeper),
            'Data housekeeper berhasil ditambahkan.',
            Response::HTTP_CREATED,
        );
    }

    /**
     * Display the specified housekeeper.
     */
    public function show(Housekeeper $housekeeper): HousekeeperResource
    {
        return new HousekeeperResource($housekeeper);
    }

    /**
     * Update the specified housekeeper.
     */
    public function update(HousekeeperRequest $request, Housekeeper $housekeeper): JsonResponse
    {
        $housekeeper->update($request->validated());

        return $this->resourceResponse(
            new HousekeeperResource($housekeeper->fresh()),
            'Data housekeeper berhasil diperbarui.',
        );
    }

    /**
     * Remove the specified housekeeper.
     */
    public function destroy(Housekeeper $housekeeper): JsonResponse
    {
        $housekeeper->delete();

        return response()->json([
            'message' => 'Data housekeeper berhasil dihapus.',
        ]);
    }
}
