<?php

namespace App\Http\Controllers;

use App\Models\Kamar;
use App\Models\Penghuni;
use App\Models\Housekeeper;
use App\Models\Aset;

class DashboardController extends Controller
{
    public function index()
    {
        $totalKamar = Kamar::count();
        $totalPenghuni = Penghuni::count();
        $totalHousekeeper = Housekeeper::count();
        $housekeeperAktif = Housekeeper::where('status', 'Aktif')->count();

        $totalAset = Aset::sum('jumlah') ?? 0;
        $asetRusakAtauCukup = Aset::whereIn('kondisi', ['Rusak', 'Cukup'])->count();
        $asetListPerluPerhatian = Aset::whereIn('kondisi', ['Rusak', 'Cukup'])->latest('id')->take(5)->get();

        $kamarList = Kamar::orderBy('id', 'desc')->take(6)->get();
        $penghuniTerbaru = Penghuni::latest()->take(5)->get();
        $housekeeperList = Housekeeper::take(5)->get();

        // Estimasi potensi pendapatan bulanan dari seluruh kamar
        $potensiPendapatan = Kamar::sum('harga') ?? 0;

        // Jumlah penghuni yang telah dialokasikan kamar
        $penghuniBerKamar = Penghuni::whereNotNull('kamar')->where('kamar', '!=', '')->count();

        return view('dashboard', compact(
            'totalKamar',
            'totalPenghuni',
            'totalHousekeeper',
            'housekeeperAktif',
            'totalAset',
            'asetRusakAtauCukup',
            'asetListPerluPerhatian',
            'kamarList',
            'penghuniTerbaru',
            'housekeeperList',
            'potensiPendapatan',
            'penghuniBerKamar'
        ));
    }
}
