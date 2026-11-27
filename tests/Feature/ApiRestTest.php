<?php

namespace Tests\Feature;

use App\Models\ApiToken;
use App\Models\Aset;
use App\Models\Housekeeper;
use App\Models\Kamar;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ApiRestTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create([
            'email' => 'admin@kos.com',
            'password' => Hash::make('password'),
        ]);
    }

    public function test_protected_endpoints_require_authentication(): void
    {
        $this->getJson('/api/me')->assertUnauthorized();
        $this->getJson('/api/dashboard')->assertUnauthorized();
        $this->getJson('/api/kamar')->assertUnauthorized();
        $this->getJson('/api/penghuni')->assertUnauthorized();
        $this->getJson('/api/housekeepers')->assertUnauthorized();
        $this->getJson('/api/aset')->assertUnauthorized();
    }

    public function test_user_can_login_fetch_profile_and_logout_with_bearer_token(): void
    {
        $this->postJson('/api/login', [
            'email' => 'admin@kos.com',
            'password' => 'wrong-password',
        ])->assertUnauthorized();

        $loginResponse = $this->postJson('/api/login', [
            'email' => 'admin@kos.com',
            'password' => 'password',
            'device_name' => 'postman-test',
        ]);

        $loginResponse->assertOk()
            ->assertJsonStructure([
                'message',
                'data' => [
                    'token',
                    'token_type',
                    'user' => ['id', 'name', 'email'],
                ],
            ]);

        $token = $loginResponse->json('data.token');

        $this->withToken($token)
            ->getJson('/api/me')
            ->assertOk()
            ->assertJsonPath('data.email', 'admin@kos.com');

        $this->withToken($token)
            ->postJson('/api/logout')
            ->assertOk();

        $this->withToken($token)
            ->getJson('/api/me')
            ->assertUnauthorized();
    }

    public function test_expired_token_is_rejected(): void
    {
        $tokenData = ApiToken::createForUser(
            $this->user,
            'expired-token',
            now()->subMinute(),
        );

        $this->withToken($tokenData['plainTextToken'])
            ->getJson('/api/me')
            ->assertUnauthorized();
    }

    public function test_authenticated_user_can_fetch_dashboard_summary(): void
    {
        Kamar::create([
            'tipe_kamar' => 'VIP',
            'ukuran' => '4 x 5 m',
            'harga' => 1500000,
            'fasilitas' => 'AC, WiFi',
        ]);

        Housekeeper::create([
            'nama' => 'Bambang',
            'nomor_telepon' => '081234567890',
            'alamat' => 'Bandung',
            'tugas_harian' => 'Kebersihan Lantai 1',
            'area_penanganan' => 'Lantai 1',
            'status' => 'Aktif',
        ]);

        Aset::create([
            'kode' => 'AST-9001',
            'nama_barang' => 'Kipas Angin',
            'kategori' => 'Elektronik',
            'merek' => 'Miyako',
            'jumlah' => 3,
            'lokasi' => 'Koridor',
            'kondisi' => 'Rusak',
            'tanggal_pengadaan' => now()->toDateString(),
            'catatan' => 'Perlu servis',
        ]);

        $token = ApiToken::createForUser($this->user)['plainTextToken'];

        $this->withToken($token)
            ->getJson('/api/dashboard')
            ->assertOk()
            ->assertJsonPath('data.summary.total_kamar', 1)
            ->assertJsonPath('data.summary.housekeeper_aktif', 1)
            ->assertJsonPath('data.summary.total_aset', 3)
            ->assertJsonPath('data.summary.aset_rusak_atau_cukup', 1)
            ->assertJsonPath('data.summary.potensi_pendapatan', 1500000);
    }

    public function test_kamar_crud_search_and_validation(): void
    {
        $token = ApiToken::createForUser($this->user)['plainTextToken'];

        $this->withToken($token)
            ->postJson('/api/kamar', [])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['tipe_kamar', 'ukuran', 'harga', 'fasilitas']);

        $createResponse = $this->withToken($token)
            ->postJson('/api/kamar', [
                'tipe_kamar' => 'VIP Corner',
                'ukuran' => '4 x 5 m',
                'harga' => 1200000,
                'fasilitas' => 'AC, Kasur Springbed, Kamar Mandi Dalam',
            ]);

        $createResponse->assertCreated()
            ->assertJsonPath('data.tipe_kamar', 'VIP Corner');

        $kamarId = $createResponse->json('data.id');

        $this->withToken($token)
            ->getJson('/api/kamar?search=VIP')
            ->assertOk()
            ->assertJsonCount(1, 'data');

        $this->withToken($token)
            ->getJson("/api/kamar/{$kamarId}")
            ->assertOk()
            ->assertJsonPath('data.harga', 1200000);

        $this->withToken($token)
            ->patchJson("/api/kamar/{$kamarId}", ['harga' => 1350000])
            ->assertOk()
            ->assertJsonPath('data.harga', 1350000);

        $this->withToken($token)
            ->deleteJson("/api/kamar/{$kamarId}")
            ->assertOk();

        $this->withToken($token)
            ->getJson("/api/kamar/{$kamarId}")
            ->assertNotFound();
    }

    public function test_penghuni_crud_and_ktp_uniqueness(): void
    {
        $token = ApiToken::createForUser($this->user)['plainTextToken'];

        $createResponse = $this->withToken($token)
            ->postJson('/api/penghuni', [
                'nama' => 'Rian Firmansyah',
                'ktp' => '3201234567890001',
                'pekerjaan' => 'Web Developer',
                'hp' => '081234567899',
                'kamar' => 'Kamar 102',
                'kd_nama' => 'Bapak Firmansyah',
                'kd_hubungan' => 'Orang Tua',
                'kd_hp' => '081298765431',
            ]);

        $createResponse->assertCreated();
        $penghuniId = $createResponse->json('data.id');

        // Updating the same resident with its own KTP must succeed.
        $this->withToken($token)
            ->putJson("/api/penghuni/{$penghuniId}", [
                'nama' => 'Rian Firmansyah S.Kom',
                'ktp' => '3201234567890001',
                'pekerjaan' => 'Senior Engineer',
                'hp' => '081234567899',
                'kamar' => 'Kamar 201',
                'kd_nama' => 'Bapak Firmansyah',
                'kd_hubungan' => 'Orang Tua',
                'kd_hp' => '081298765431',
            ])
            ->assertOk()
            ->assertJsonPath('data.nama', 'Rian Firmansyah S.Kom');

        // Duplicate KTP for a second resident must fail validation.
        $this->withToken($token)
            ->postJson('/api/penghuni', [
                'nama' => 'Penghuni Kedua',
                'ktp' => '3201234567890001',
                'pekerjaan' => 'Mahasiswa',
                'hp' => '081234560000',
                'kamar' => 'Kamar 103',
                'kd_nama' => 'Ibu Kedua',
                'kd_hubungan' => 'Wali',
                'kd_hp' => '081298760000',
            ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['ktp']);

        $this->withToken($token)
            ->getJson("/api/penghuni/{$penghuniId}")
            ->assertOk()
            ->assertJsonPath('data.kamar', 'Kamar 201');

        $this->withToken($token)
            ->deleteJson("/api/penghuni/{$penghuniId}")
            ->assertOk();

        $this->assertDatabaseMissing('penghunis', ['id' => $penghuniId]);
    }

    public function test_housekeeper_crud_and_status_filter(): void
    {
        $token = ApiToken::createForUser($this->user)['plainTextToken'];

        $createResponse = $this->withToken($token)
            ->postJson('/api/housekeepers', [
                'nama' => 'Joko Susanto',
                'nomor_telepon' => '081234567890',
                'alamat' => 'Jl. Telekomunikasi No. 1',
                'tugas_harian' => 'Pembersihan Koridor Lantai 1',
                'area_penanganan' => 'Lantai 1',
                'status' => 'Aktif',
            ]);

        $createResponse->assertCreated();
        $housekeeperId = $createResponse->json('data.id');

        $this->withToken($token)
            ->getJson('/api/housekeepers?status=Aktif')
            ->assertOk()
            ->assertJsonCount(1, 'data');

        $this->withToken($token)
            ->getJson('/api/housekeepers?status=Cuti')
            ->assertOk()
            ->assertJsonCount(0, 'data');

        $this->withToken($token)
            ->patchJson("/api/housekeepers/{$housekeeperId}", ['status' => 'Cuti'])
            ->assertOk()
            ->assertJsonPath('data.status', 'Cuti');

        $this->withToken($token)
            ->deleteJson("/api/housekeepers/{$housekeeperId}")
            ->assertOk();
    }

    public function test_aset_crud_supports_nama_and_nama_barang(): void
    {
        $token = ApiToken::createForUser($this->user)['plainTextToken'];

        // Create using "nama" alias (matching existing web controller payload).
        $createResponse = $this->withToken($token)
            ->postJson('/api/aset', [
                'nama' => 'Kulkas 2 Pintu',
                'kategori' => 'Elektronik',
                'merek' => 'LG Smart Inverter',
                'jumlah' => 1,
                'lokasi' => 'Dapur Bersama',
                'kondisi' => 'Baik',
                'catatan' => 'Fasilitas umum lantai 1',
            ]);

        $createResponse->assertCreated()
            ->assertJsonPath('data.nama_barang', 'Kulkas 2 Pintu');

        $asetId = $createResponse->json('data.id');

        // Update using "nama_barang" without tanggal_pengadaan.
        $this->withToken($token)
            ->putJson("/api/aset/{$asetId}", [
                'nama_barang' => 'Kulkas 2 Pintu LG',
                'kategori' => 'Elektronik',
                'merek' => 'LG Smart Inverter',
                'jumlah' => 2,
                'lokasi' => 'Dapur Bersama Lantai 1',
                'kondisi' => 'Cukup',
                'catatan' => 'Ditambah 1 unit baru',
            ])
            ->assertOk()
            ->assertJsonPath('data.nama_barang', 'Kulkas 2 Pintu LG')
            ->assertJsonPath('data.jumlah', 2);

        $this->withToken($token)
            ->getJson('/api/aset?kategori=Elektronik&kondisi=Cukup')
            ->assertOk()
            ->assertJsonCount(1, 'data');

        $this->withToken($token)
            ->deleteJson("/api/aset/{$asetId}")
            ->assertOk();

        $this->assertDatabaseMissing('aset', ['id' => $asetId]);
    }
}
