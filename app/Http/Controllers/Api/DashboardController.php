<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\AsetResource;
use App\Http\Resources\HousekeeperResource;
use App\Http\Resources\KamarResource;
use App\Http\Resources\PenghuniResource;
use App\Models\Aset;
use App\Models\Housekeeper;
use App\Models\Kamar;
use App\Models\Penghuni;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Return summary statistics and recent records for the dashboard.
     */
    public function index(Request $request): JsonResponse
    {
        $asetPerluPerhatian = Aset::whereIn('kondisi', ['Rusak', 'Cukup'])
            ->latest('id')
            ->take(5)
            ->get();

        $kamarList = Kamar::orderBy('id', 'desc')->take(6)->get();
        $penghuniTerbaru = Penghuni::latest()->take(5)->get();
        $housekeeperList = Housekeeper::take(5)->get();

        return response()->json([
            'data' => [
                'summary' => [
                    'total_kamar' => Kamar::count(),
                    'total_penghuni' => Penghuni::count(),
                    'penghuni_berkamar' => Penghuni::whereNotNull('kamar')
                        ->where('kamar', '!=', '')
                        ->count(),
                    'total_housekeeper' => Housekeeper::count(),
                    'housekeeper_aktif' => Housekeeper::where('status', 'Aktif')->count(),
                    'total_aset' => (int) (Aset::sum('jumlah') ?? 0),
                    'aset_rusak_atau_cukup' => Aset::whereIn('kondisi', ['Rusak', 'Cukup'])->count(),
                    'potensi_pendapatan' => (int) (Kamar::sum('harga') ?? 0),
                ],
                'recent' => [
                    'aset_perlu_perhatian' => AsetResource::collection($asetPerluPerhatian)->resolve($request),
                    'kamar' => KamarResource::collection($kamarList)->resolve($request),
                    'penghuni_terbaru' => PenghuniResource::collection($penghuniTerbaru)->resolve($request),
                    'housekeepers' => HousekeeperResource::collection($housekeeperList)->resolve($request),
                ],
            ],
        ]);
    }
}
