<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Housekeeper;
use App\Models\Kamar;
use App\Models\Penghuni;
use App\Models\Aset;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Seed default Administrator User
        $user = User::firstOrCreate(
            ['email' => 'admin@kos.com'],
            [
                'name' => 'Administrator Kos',
                'password' => Hash::make('password'),
            ]
        );

        // Also ensure test@example.com exists
        User::firstOrCreate(
            ['email' => 'user@kos.com'],
            [
                'name' => 'Test User',
                'password' => Hash::make('password'),
            ]
        );

        // Seed sample Kamar
        if (Kamar::count() === 0) {
            Kamar::create([
                'tipe_kamar' => 'Reguler Single',
                'ukuran'     => '3 x 4 m',
                'harga'      => 850000,
                'fasilitas'  => 'Kasur Single, Lemari Pakaian, Meja Belajar, Kamar Mandi Dalam, WiFi',
            ]);

            Kamar::create([
                'tipe_kamar' => 'VIP AC',
                'ukuran'     => '4 x 5 m',
                'harga'      => 1500000,
                'fasilitas'  => 'AC 1 PK, Kasur Queen Size, Smart TV, Water Heater, Kamar Mandi Dalam, Kulkas Mini, WiFi',
            ]);

            Kamar::create([
                'tipe_kamar' => 'Deluxe Suite',
                'ukuran'     => '4 x 6 m',
                'harga'      => 1800000,
                'fasilitas'  => 'AC, Balkon Pribadi, Kasur Queen, Meja Kerja Luas, Lemari 3 Pintu, Kamar Mandi Dalam, Water Heater, WiFi',
            ]);
        }

        // Seed sample Housekeepers
        if (Housekeeper::count() === 0) {
            Housekeeper::create([
                'nama'            => 'Bambang Sudibyo',
                'nomor_telepon'   => '081234567891',
                'alamat'          => 'Jl. Sukabirus No. 12, Dayeuhkolot, Bandung',
                'tugas_harian'    => 'Pembersihan Koridor Lantai 1 & Pembuangan Sampah Harian',
                'area_penanganan' => 'Lantai 1 & Parkiran Depan',
                'status'          => 'Aktif',
            ]);

            Housekeeper::create([
                'nama'            => 'Siti Aminah',
                'nomor_telepon'   => '082198765432',
                'alamat'          => 'Jl. Radio No. 45, Palasari, Bandung',
                'tugas_harian'    => 'Pembersihan Dapur Bersama & Koridor Lantai 2',
                'area_penanganan' => 'Lantai 2 & Dapur Bersama',
                'status'          => 'Aktif',
            ]);
        }

        // Seed sample Penghuni
        if (Penghuni::count() === 0) {
            Penghuni::create([
                'nama'        => 'Ahmad Fauzi',
                'ktp'         => '3204123456780001',
                'pekerjaan'   => 'Mahasiswa Telkom University',
                'hp'          => '085712345678',
                'kamar'       => 'Kamar #1 (Reguler Single)',
                'kd_nama'     => 'H. Mulyono',
                'kd_hubungan' => 'Orang Tua',
                'kd_hp'       => '081298765411',
            ]);

            Penghuni::create([
                'nama'        => 'Dian Sastro',
                'ktp'         => '3204987654320002',
                'pekerjaan'   => 'Software Engineer',
                'hp'          => '087812349988',
                'kamar'       => 'Kamar #2 (VIP AC)',
                'kd_nama'     => 'Setyowati',
                'kd_hubungan' => 'Saudara Kandung',
                'kd_hp'       => '081387654322',
            ]);
        }

        // Seed sample Aset
        if (Aset::count() === 0) {
            Aset::create([
                'kode'              => 'AST-1001',
                'nama_barang'       => 'AC Split 1 PK',
                'kategori'          => 'Elektronik',
                'merek'             => 'Daikin Inverter',
                'jumlah'            => 2,
                'lokasi'            => 'Kamar VIP',
                'kondisi'           => 'Baik',
                'tanggal_pengadaan' => now()->toDateString(),
                'catatan'           => 'Dipasang di Kamar VIP dan terawat rutin servis 3 bulan sekali.',
            ]);

            Aset::create([
                'kode'              => 'AST-1002',
                'nama_barang'       => 'Dispenser Air Panas & Dingin',
                'kategori'          => 'Elektronik',
                'merek'             => 'Miyako Galon Bawah',
                'jumlah'            => 1,
                'lokasi'            => 'Dapur Bersama',
                'kondisi'           => 'Baik',
                'tanggal_pengadaan' => now()->toDateString(),
                'catatan'           => 'Untuk fasilitas bersama penghuni kos.',
            ]);

            Aset::create([
                'kode'              => 'AST-1003',
                'nama_barang'       => 'Meja & Kursi Santai Lobi',
                'kategori'          => 'Furnitur',
                'merek'             => 'Informa',
                'jumlah'            => 4,
                'lokasi'            => 'Lobi Utama',
                'kondisi'           => 'Baik',
                'tanggal_pengadaan' => now()->toDateString(),
                'catatan'           => 'Satu set kursi dan meja tamu di lobi kos.',
            ]);
        }
    }
}
