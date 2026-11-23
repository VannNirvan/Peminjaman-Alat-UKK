<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Alat;
use App\Models\Kategori;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use App\Models\LogAktivitas;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UkkApplicationTest extends TestCase
{
    /**
     * Test Case 1: Login Multi-Role & Redirects
     */
    public function test_login_multi_role(): void
    {
        // 1. Admin login
        $responseAdmin = $this->post('/login', [
            'username' => 'admin',
            'password' => 'password123',
        ]);
        $responseAdmin->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticated();

        // Logout
        $this->post('/logout');
        $this->assertGuest();

        // 2. Petugas login
        $responsePetugas = $this->post('/login', [
            'username' => 'petugas',
            'password' => 'password123',
        ]);
        $responsePetugas->assertRedirect(route('petugas.dashboard'));
        $this->post('/logout');

        // 3. Peminjam login
        $responsePeminjam = $this->post('/login', [
            'username' => 'peminjam',
            'password' => 'password123',
        ]);
        $responsePeminjam->assertRedirect(route('peminjam.dashboard'));
        $this->post('/logout');

        // 4. Siswa alias login & direct role switching with stale url.intended
        $this->withSession(['url.intended' => route('admin.dashboard')]);
        $responseSiswa = $this->post('/login', [
            'username' => 'siswa',
            'password' => 'password123',
        ]);
        $responseSiswa->assertRedirect(route('peminjam.dashboard'));

        // Switch directly from siswa to petugas without logging out first
        $responseSwitchPetugas = $this->post('/login', [
            'username' => 'petugas',
            'password' => 'password123',
        ]);
        $responseSwitchPetugas->assertRedirect(route('petugas.dashboard'));
        $this->post('/logout');
    }

    /**
     * Test Case 2: Privilege Check (CheckRole Middleware)
     */
    public function test_privilege_check_middleware(): void
    {
        $peminjam = User::where('role', 'peminjam')->first();

        // Peminjam trying to access admin dashboard should be forbidden (403)
        $response = $this->actingAs($peminjam)->get('/admin/dashboard');
        $response->assertStatus(403);

        // Peminjam trying to access petugas approval should be forbidden (403)
        $responsePetugas = $this->actingAs($peminjam)->get('/petugas/persetujuan');
        $responsePetugas->assertStatus(403);
    }

    /**
     * Test Case 3: Approval Peminjaman and Stock Deduction via Trigger
     */
    public function test_approval_peminjaman_and_trigger_stock_deduction(): void
    {
        $peminjam = User::where('role', 'peminjam')->first();
        $petugas = User::where('role', 'petugas')->first();
        $alat = Alat::where('stok_tersedia', '>=', 2)->first() ?? Alat::first();
        if ($alat->stok_tersedia < 2) {
            $alat->update(['stok_tersedia' => 5, 'stok_total' => 5]);
        }

        $stokAwal = $alat->stok_tersedia;

        // Peminjam creates pending loan
        $peminjaman = Peminjaman::create([
            'id_user' => $peminjam->id_user,
            'id_petugas' => null,
            'id_alat' => $alat->id_alat,
            'jumlah_pinjam' => 2,
            'tgl_pinjam' => now()->format('Y-m-d'),
            'tgl_rencana_kembali' => now()->addDays(3)->format('Y-m-d'),
            'status' => 'Pending',
            'keperluan' => 'Uji Coba Otomatisasi UKK',
        ]);

        // Petugas approves
        $response = $this->actingAs($petugas)->post(route('petugas.persetujuan.setujui', $peminjaman->id_peminjaman));
        $response->assertRedirect(route('petugas.persetujuan.index'));

        // Refresh alat & peminjaman
        $alat->refresh();
        $peminjaman->refresh();

        $this->assertEquals('Disetujui', $peminjaman->status);
        $this->assertEquals($petugas->id_user, $peminjaman->id_petugas);
        // Verify trigger trg_after_approve_peminjaman reduced available stock by 2
        $this->assertEquals($stokAwal - 2, $alat->stok_tersedia);
    }

    /**
     * Test Case 4: Database Function fn_hitung_denda
     */
    public function test_database_function_hitung_denda(): void
    {
        // Late 5 days, rate 10000, qty 2 -> total denda should be 100000.00
        $tglRencana = '2026-10-20';
        $tglAktual = '2026-10-25';
        $dendaPerHari = 10000.00;
        $jumlahPinjam = 2;

        $result = DB::select("SELECT fn_hitung_denda(?, ?, ?, ?) as denda", [
            $tglRencana, $tglAktual, $dendaPerHari, $jumlahPinjam
        ]);

        $this->assertEquals(100000.00, (float)$result[0]->denda);

        // Not late -> denda should be 0.00
        $resultOnTime = DB::select("SELECT fn_hitung_denda(?, ?, ?, ?) as denda", [
            '2026-10-25', '2026-10-20', $dendaPerHari, $jumlahPinjam
        ]);
        $this->assertEquals(0.00, (float)$resultOnTime[0]->denda);
    }

    /**
     * Test Case 5: Stored Procedure sp_proses_pengembalian & Trigger Stock Restoration
     */
    public function test_stored_procedure_pengembalian_and_trigger_restoration(): void
    {
        $peminjam = User::where('role', 'peminjam')->first();
        $petugas = User::where('role', 'petugas')->first();
        $alat = Alat::first();

        $stokAwal = $alat->stok_tersedia;

        // Create approved loan directly
        $peminjaman = Peminjaman::create([
            'id_user' => $peminjam->id_user,
            'id_petugas' => $petugas->id_user,
            'id_alat' => $alat->id_alat,
            'jumlah_pinjam' => 1,
            'tgl_pinjam' => '2026-10-01',
            'tgl_rencana_kembali' => '2026-10-05',
            'status' => 'Pending',
            'keperluan' => 'Uji Coba Pengembalian SP',
        ]);

        // Transition to Disetujui so trigger fires
        $peminjaman->status = 'Disetujui';
        $peminjaman->save();

        $alat->refresh();
        $this->assertEquals($stokAwal - 1, $alat->stok_tersedia);

        // Petugas processes return via Controller / Stored Procedure
        $tglKembali = '2026-10-08'; // 3 days late
        $response = $this->actingAs($petugas)->post(route('petugas.pengembalian.store'), [
            'id_peminjaman' => $peminjaman->id_peminjaman,
            'tgl_kembali_aktual' => $tglKembali,
            'kondisi_kembali' => 'Baik',
            'catatan' => 'Barang lengkap sesuai pemeriksaan fisik.',
        ]);

        $response->assertRedirect(route('petugas.pengembalian.index'));

        // Refresh models
        $peminjaman->refresh();
        $alat->refresh();

        // 1. Peminjaman status should be 'Dikembalikan'
        $this->assertEquals('Dikembalikan', $peminjaman->status);

        // 2. Stock should be restored back
        $this->assertEquals($stokAwal, $alat->stok_tersedia);

        // 3. Pengembalian record should exist with calculated denda
        $pengembalian = Pengembalian::where('id_peminjaman', $peminjaman->id_peminjaman)->first();
        $this->assertNotNull($pengembalian);
        $this->assertEquals(3, $pengembalian->terlambat_hari);
        $expectedDenda = 3 * $alat->denda_per_hari * 1;
        $this->assertEquals((float)$expectedDenda, (float)$pengembalian->total_denda);
    }

    /**
     * Test Case 6: Public Landing Page and Modern Auth Page
     */
    public function test_landing_and_login_page_renders_successfully(): void
    {
        $responseLanding = $this->get('/');
        $responseLanding->assertStatus(200);
        $responseLanding->assertSee('Sistem Informasi Peminjaman Inventaris');
        $responseLanding->assertSee('Kelola Peminjaman Alat dengan Lebih Terstruktur');

        $responseLogin = $this->get('/login');
        $responseLogin->assertStatus(200);
        $responseLogin->assertSee('Masuk ke Sistem');
        $responseLogin->assertSee('Akun Uji Coba Evaluasi UKK');
    }
}

