<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Housekeeper;
use App\Models\Kamar;
use App\Models\Penghuni;
use App\Models\Aset;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KosManagementTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create([
            'email' => 'admin@kos.com',
        ]);
    }

    public function test_authenticated_user_can_access_dashboard(): void
    {
        $response = $this->actingAs($this->user)->get(route('dashboard'));
        $response->assertStatus(200);
        $response->assertSee('Selamat Datang');
        $response->assertSee('Total Unit Kamar');
        $response->assertSee('Total Penghuni');
    }

    public function test_authenticated_user_can_access_housekeepers(): void
    {
        $response = $this->actingAs($this->user)->get(route('housekeepers.index'));
        $response->assertStatus(200);
        $response->assertSee('Manajemen Housekeeper');
    }

    public function test_authenticated_user_can_create_housekeeper(): void
    {
        $payload = [
            'nama'            => 'Joko Susanto',
            'nomor_telepon'   => '081234567890',
            'alamat'          => 'Jl. Telekomunikasi No. 1',
            'tugas_harian'    => 'Pembersihan Koridor Lantai 1',
            'area_penanganan' => 'Lantai 1',
            'status'          => 'Aktif',
        ];

        $response = $this->actingAs($this->user)->post(route('housekeepers.store'), $payload);
        $response->assertRedirect(route('housekeepers.index'));
        $this->assertDatabaseHas('housekeepers', ['nama' => 'Joko Susanto']);
    }

    public function test_authenticated_user_can_manage_kamar(): void
    {
        // 1. Create
        $payload = [
            'tipe_kamar' => 'VIP Corner',
            'ukuran'     => '4 x 5 m',
            'harga'      => 1200000,
            'fasilitas'  => 'AC, Kasur Springbed, Kamar Mandi Dalam',
        ];

        $createResponse = $this->actingAs($this->user)->post(route('kamar.store'), $payload);
        $createResponse->assertRedirect(route('kamar.index'));
        $this->assertDatabaseHas('kamars', ['tipe_kamar' => 'VIP Corner']);

        $kamar = Kamar::where('tipe_kamar', 'VIP Corner')->first();

        // 2. Index
        $indexResponse = $this->actingAs($this->user)->get(route('kamar.index'));
        $indexResponse->assertStatus(200);
        $indexResponse->assertSee('VIP Corner');

        // 3. Update
        $updateResponse = $this->actingAs($this->user)->put(route('kamar.update', $kamar->id), [
            'tipe_kamar' => 'VIP Deluxe Corner',
            'ukuran'     => '4 x 5 m',
            'harga'      => 1350000,
            'fasilitas'  => 'AC, Kasur Springbed, Kamar Mandi Dalam, Smart TV',
        ]);
        $updateResponse->assertRedirect(route('kamar.index'));
        $this->assertDatabaseHas('kamars', ['tipe_kamar' => 'VIP Deluxe Corner']);

        // 4. Delete
        $deleteResponse = $this->actingAs($this->user)->delete(route('kamar.destroy', $kamar->id));
        $deleteResponse->assertRedirect(route('kamar.index'));
        $this->assertDatabaseMissing('kamars', ['id' => $kamar->id]);
    }

    public function test_authenticated_user_can_manage_penghuni(): void
    {
        // 1. Create
        $payload = [
            'nama'        => 'Rian Firmansyah',
            'ktp'         => '3201234567890001',
            'pekerjaan'   => 'Web Developer',
            'hp'          => '081234567899',
            'kamar'       => 'Kamar 102',
            'kd_nama'     => 'Bapak Firmansyah',
            'kd_hubungan' => 'Orang Tua',
            'kd_hp'       => '081298765431',
        ];

        $createResponse = $this->actingAs($this->user)->post(route('penghuni.store'), $payload);
        $createResponse->assertRedirect(route('penghuni.index'));
        $this->assertDatabaseHas('penghunis', ['nama' => 'Rian Firmansyah']);

        $penghuni = Penghuni::where('ktp', '3201234567890001')->first();

        // 2. Index
        $indexResponse = $this->actingAs($this->user)->get(route('penghuni.index'));
        $indexResponse->assertStatus(200);
        $indexResponse->assertSee('Rian Firmansyah');

        // 3. Update
        $updateResponse = $this->actingAs($this->user)->put(route('penghuni.update', $penghuni), [
            'nama'        => 'Rian Firmansyah S.Kom',
            'ktp'         => '3201234567890001',
            'pekerjaan'   => 'Senior Software Engineer',
            'hp'          => '081234567899',
            'kamar'       => 'Kamar 201',
            'kd_nama'     => 'Bapak Firmansyah',
            'kd_hubungan' => 'Orang Tua',
            'kd_hp'       => '081298765431',
        ]);
        $updateResponse->assertRedirect(route('penghuni.index'));
        $this->assertDatabaseHas('penghunis', ['nama' => 'Rian Firmansyah S.Kom']);

        // 4. Delete
        $deleteResponse = $this->actingAs($this->user)->delete(route('penghuni.destroy', $penghuni));
        $deleteResponse->assertRedirect(route('penghuni.index'));
        $this->assertDatabaseMissing('penghunis', ['id' => $penghuni->id]);
    }

    public function test_authenticated_user_can_manage_aset(): void
    {
        // 1. Create
        $payload = [
            'nama'     => 'Kulkas 2 Pintu',
            'kategori' => 'Elektronik',
            'merek'    => 'LG Smart Inverter',
            'jumlah'   => 1,
            'lokasi'   => 'Dapur Bersama',
            'kondisi'  => 'Baik',
            'catatan'  => 'Fasilitas umum lantai 1',
        ];

        $createResponse = $this->actingAs($this->user)->post(route('aset.store'), $payload);
        $createResponse->assertRedirect(route('aset.index'));
        $this->assertDatabaseHas('aset', ['nama_barang' => 'Kulkas 2 Pintu']);

        $aset = Aset::where('nama_barang', 'Kulkas 2 Pintu')->first();

        // 2. Show
        $showResponse = $this->actingAs($this->user)->get(route('aset.show', $aset));
        $showResponse->assertStatus(200);
        $showResponse->assertSee('Kulkas 2 Pintu');

        // 3. Update
        $updateResponse = $this->actingAs($this->user)->put(route('aset.update', $aset), [
            'nama'     => 'Kulkas 2 Pintu LG',
            'kategori' => 'Elektronik',
            'merek'    => 'LG Smart Inverter',
            'jumlah'   => 2,
            'lokasi'   => 'Dapur Bersama Lantai 1',
            'kondisi'  => 'Baik',
            'catatan'  => 'Ditambah 1 unit baru',
        ]);
        $updateResponse->assertRedirect(route('aset.index'));
        $this->assertDatabaseHas('aset', ['nama_barang' => 'Kulkas 2 Pintu LG', 'jumlah' => 2]);

        // 4. Delete
        $deleteResponse = $this->actingAs($this->user)->delete(route('aset.destroy', $aset));
        $deleteResponse->assertRedirect(route('aset.index'));
        $this->assertDatabaseMissing('aset', ['id' => $aset->id]);
    }
}
