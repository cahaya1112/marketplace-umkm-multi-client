<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\User;
use App\Modules\Umkm\Umkm;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

/**
 * FR-ADM-05: Super Admin mengelola akun Admin UMKM.
 * Tabel dibuat sendiri di setUp (sama seperti KeranjangValidationTest)
 * agar tidak bergantung pada migration khusus MySQL/MariaDB.
 */
class PenggunaAdminUmkmTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('pengguna', function (Blueprint $table) {
            $table->increments('id_pengguna');
            $table->string('nama');
            $table->string('email')->unique();
            $table->string('kata_sandi');
            $table->string('peran');
            $table->string('nomor_telepon')->nullable();
            $table->timestamp('email_verified_at')->nullable();
            $table->rememberToken();
        });

        Schema::create('umkm', function (Blueprint $table) {
            $table->increments('id_umkm');
            $table->unsignedInteger('id_pengguna')->unique();
            $table->string('nama');
            $table->text('deskripsi')->nullable();
            $table->string('alamat')->nullable();
            $table->string('id_wilayah_asal')->nullable();
            $table->string('kontak')->nullable();
            $table->string('gambar_logo')->nullable();
            $table->string('status');
        });

        Schema::create('audit_logs', function (Blueprint $table) {
            $table->bigIncrements('id_audit');
            $table->unsignedInteger('id_pengguna');
            $table->string('peran')->nullable();
            $table->unsignedInteger('id_umkm')->nullable();
            $table->string('aksi');
            $table->string('nama_entitas');
            $table->unsignedInteger('id_entitas')->nullable();
            $table->json('data_sebelum')->nullable();
            $table->json('data_sesudah')->nullable();
            $table->string('ip_address')->nullable();
            $table->dateTime('dibuat_pada')->nullable();
        });
    }

    private function buat(string $email, string $peran, string $nama = 'Pengguna'): User
    {
        return User::create([
            'nama' => $nama,
            'email' => $email,
            'kata_sandi' => 'password123',
            'peran' => $peran,
        ]);
    }

    public function test_daftar_admin_umkm_diambil_dari_database(): void
    {
        $superAdmin = $this->buat('sa@example.com', 'SUPER_ADMIN');
        $joko = $this->buat('joko@example.com', 'ADMIN_UMKM', 'Joko');
        Umkm::create(['id_pengguna' => $joko->id_pengguna, 'nama' => 'Rotan Jaya', 'status' => 'AKTIF']);
        $this->buat('reee@example.com', 'ADMIN_UMKM', 'Reee');
        $this->buat('pembeli@example.com', 'PEMBELI', 'Budi');

        $this->actingAs($superAdmin)
            ->get(route('admin.pengguna.index'))
            ->assertOk()
            ->assertSee('Joko')
            ->assertSee('Rotan Jaya')
            ->assertSee('Reee')
            ->assertSee('Belum ada UMKM')
            ->assertDontSee('Budi');
    }

    public function test_super_admin_dapat_menambah_admin_umkm(): void
    {
        $superAdmin = $this->buat('sa@example.com', 'SUPER_ADMIN');

        $this->actingAs($superAdmin)
            ->post(route('admin.pengguna.store'), [
                'nama' => 'Admin Baru',
                'email' => 'Baru@Example.com',
                'kata_sandi' => 'rahasia123',
                'nomor_telepon' => '081234567894',
            ])
            ->assertRedirect(route('admin.pengguna.index'));

        $baru = User::where('email', 'baru@example.com')->firstOrFail();
        $this->assertSame('ADMIN_UMKM', $baru->peran);
        $this->assertSame('081234567894', $baru->nomor_telepon);
        $this->assertTrue(Hash::check('rahasia123', $baru->kata_sandi));

        $log = AuditLog::where('nama_entitas', 'pengguna')->where('aksi', 'CREATE')->firstOrFail();
        $this->assertSame($superAdmin->id_pengguna, $log->id_pengguna);
        $this->assertArrayNotHasKey('kata_sandi', $log->data_sesudah);
    }

    public function test_email_yang_sudah_terdaftar_ditolak(): void
    {
        $superAdmin = $this->buat('sa@example.com', 'SUPER_ADMIN');
        $this->buat('ada@example.com', 'ADMIN_UMKM');

        $this->actingAs($superAdmin)
            ->post(route('admin.pengguna.store'), [
                'nama' => 'Ganda',
                'email' => 'ada@example.com',
                'kata_sandi' => 'rahasia123',
            ])
            ->assertSessionHasErrors('email');

        $this->assertSame(1, User::where('email', 'ada@example.com')->count());
    }

    public function test_hanya_super_admin_yang_boleh_mengakses(): void
    {
        $pembeli = $this->buat('pembeli@example.com', 'PEMBELI');
        $admin = $this->buat('adm@example.com', 'ADMIN_UMKM');

        $this->actingAs($pembeli)->get(route('admin.pengguna.index'))->assertForbidden();
        $this->actingAs($admin)->get(route('admin.pengguna.index'))->assertForbidden();
    }

    public function test_tamu_diarahkan_ke_login(): void
    {
        $this->get(route('admin.pengguna.index'))->assertRedirect(route('login'));
    }

    public function test_admin_tanpa_umkm_dapat_dihapus(): void
    {
        $superAdmin = $this->buat('sa@example.com', 'SUPER_ADMIN');
        $admin = $this->buat('hapus@example.com', 'ADMIN_UMKM');

        $this->actingAs($superAdmin)
            ->delete(route('admin.pengguna.destroy', ['pengguna' => $admin->id_pengguna]))
            ->assertRedirect(route('admin.pengguna.index'));

        $this->assertDatabaseMissing('pengguna', ['email' => 'hapus@example.com']);
        $this->assertDatabaseHas('audit_logs', ['aksi' => 'DELETE', 'nama_entitas' => 'pengguna']);
    }

    public function test_admin_yang_masih_mengelola_umkm_tidak_dapat_dihapus(): void
    {
        $superAdmin = $this->buat('sa@example.com', 'SUPER_ADMIN');
        $admin = $this->buat('punya@example.com', 'ADMIN_UMKM');
        Umkm::create(['id_pengguna' => $admin->id_pengguna, 'nama' => 'Toko A', 'status' => 'AKTIF']);

        $this->actingAs($superAdmin)
            ->delete(route('admin.pengguna.destroy', ['pengguna' => $admin->id_pengguna]))
            ->assertSessionHas('galat');

        $this->assertDatabaseHas('pengguna', ['email' => 'punya@example.com']);
    }

    public function test_pengguna_non_admin_umkm_tidak_dapat_dihapus_lewat_halaman_ini(): void
    {
        $superAdmin = $this->buat('sa@example.com', 'SUPER_ADMIN');
        $pembeli = $this->buat('pembeli@example.com', 'PEMBELI');

        $this->actingAs($superAdmin)
            ->delete(route('admin.pengguna.destroy', ['pengguna' => $pembeli->id_pengguna]))
            ->assertNotFound();

        $this->assertDatabaseHas('pengguna', ['email' => 'pembeli@example.com']);
    }
}