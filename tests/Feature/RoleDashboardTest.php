<?php

namespace Tests\Feature;

use App\Http\Middleware\EnsureSupabaseRole;
use App\Http\Middleware\EnsureSupabaseSession;
use Tests\TestCase;

class RoleDashboardTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutMiddleware([
            EnsureSupabaseSession::class,
            EnsureSupabaseRole::class,
        ]);
    }

    public function test_login_page_uses_email_and_does_not_preselect_account_credentials(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertSee('type="email"', false)
            ->assertSee('name="email"', false)
            ->assertDontSee('name="role"', false)
            ->assertDontSee('value="********"', false);
    }

    public function test_teacher_dashboard_is_rendered_as_an_interactive_page(): void
    {
        $this->get('/guru')
            ->assertOk()
            ->assertSeeText('Selamat datang, Bu Rina Marlina, S.Pd.')
            ->assertDontSeeText('STATUS TUGAS AKTIF')
            ->assertDontSeeText('Piket Shift Pagi')
            ->assertDontSeeText('POS PENGAWASAN')
            ->assertDontSeeText('Gerbang Barat & Lobi BK')
            ->assertDontSeeText('Aktivitas Saya Hari Ini')
            ->assertDontSeeText('Aksi Cepat Guru Piket')
            ->assertDontSee('<th>Status</th>', false)
            ->assertSee('guru-dashboard-columns-wide')
            ->assertSee('data-filter-table', false)
            ->assertDontSee('<img', false)
            ->assertSee('guru/catat-keterlambatan')
            ->assertSee('guru/periksa-barang')
            ->assertSee('guru/riwayat-pelaporan-osis')
            ->assertSee('guru/riwayat-pelanggaran');
    }

    public function test_teacher_navigation_opens_the_corresponding_pages(): void
    {
        $pages = [
            '/guru/catat-keterlambatan' => 'Catat Keterlambatan Siswa',
            '/guru/periksa-barang' => 'Pemeriksaan Barang Bawaan Siswa',
            '/guru/riwayat-pelaporan-osis' => 'Riwayat Pelaporan dari OSIS',
            '/guru/riwayat-pelanggaran' => 'Riwayat Pelanggaran Siswa',
        ];

        foreach ($pages as $url => $heading) {
            $this->get($url)
                ->assertOk()
                ->assertSeeText($heading)
                ->assertSeeText('Menu utama')
                ->assertDontSee('<img', false);
        }

        $this->get('/guru/verifikasi-laporan')
            ->assertOk()
            ->assertSeeText('Riwayat Pelaporan dari OSIS')
            ->assertDontSeeText('Verifikasi Semua');
    }

    public function test_lateness_page_does_not_show_direct_action_fields(): void
    {
        $this->get('/guru/catat-keterlambatan')
            ->assertOk()
            ->assertDontSeeText('Keterlambatan Terbaru')
            ->assertSee('guru-lateness-layout-wide')
            ->assertSee('name="category_id"', false)
            ->assertSee('name="occurred_at"', false)
            ->assertDontSee('Tindakan langsung')
            ->assertDontSee('late-action')
            ->assertDontSee('Tindak Lanjut')
            ->assertDontSee('Teguran lisan')
            ->assertDontSee('Surat pengantar piket')
            ->assertDontSee('Hubungi wali kelas')
            ->assertDontSee('Literasi mushola');
    }

    public function test_admin_navigation_opens_the_violation_trends_page(): void
    {
        $this->get('/admin')
            ->assertOk()
            ->assertSeeText('Selamat datang, Admin')
            ->assertDontSee('<th>Status</th>', false)
            ->assertDontSeeText('Aktivitas Verifikasi')
            ->assertSee('href="'.route('admin.trends').'"', false)
            ->assertSee('href="'.route('login').'"', false)
            ->assertSeeText('Kembali ke Login')
            ->assertSeeText('Pilih peran: Admin')
            ->assertSeeText('Tren Pelanggaran')
            ->assertDontSeeText('Catat Keterlambatan')
            ->assertDontSeeText('Periksa Barang Bawaan')
            ->assertDontSeeText('Verifikasi Laporan');

        $this->get('/admin/tren-pelanggaran')
            ->assertOk()
            ->assertSeeText('Tren & Statistik Pelanggaran Siswa')
            ->assertSeeText('Matriks Rekapitulasi Pelanggaran Bulanan')
            ->assertSeeText('Proporsi Kategori')
            ->assertSee('class="nav-item active"', false)
            ->assertDontSee('<img', false);
    }

    public function test_osis_dashboard_is_available(): void
    {
        $this->get('/osis')
            ->assertOk()
            ->assertSeeText('Dashboard OSIS')
            ->assertDontSeeText('Terverifikasi')
            ->assertDontSeeText('Menunggu Tinjauan')
            ->assertDontSeeText('Ditolak / Perlu Revisi')
            ->assertSee('osis-summary-layout')
            ->assertSeeText('Panduan Pemeriksaan OSIS')
            ->assertSee('inspection-form-wide');
    }
}
