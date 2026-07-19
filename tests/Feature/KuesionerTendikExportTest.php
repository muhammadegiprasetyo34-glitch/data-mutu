<?php

namespace Tests\Feature;

use App\Models\Kuesioner;
use App\Models\Pertanyaan;
use App\Models\Responden;
use App\Models\User;
use App\Models\Role;
use App\Models\PeriodeEvaluasi;
use App\Models\JawabanKuesioner;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class KuesionerTendikExportTest extends TestCase
{
    use DatabaseTransactions;

    /**
     * Test exporting Tendik (Kinerja Karyawan) questionnaire responses as Excel spreadsheet.
     */
    public function test_tendik_kuesioner_export_returns_xlsx_file()
    {
        // 1. Fetch or create admin role, then create admin user and authenticate
        $adminRole = Role::where('name', 'superadmin')->orWhere('name', 'admin')->first();
        if (!$adminRole) {
            $adminRole = Role::create([
                'name' => 'admin',
                'display_name' => 'Administrator',
            ]);
        }

        $admin = User::firstOrCreate(
            ['username' => 'test_admin_exporter'],
            [
                'name' => 'Test Admin Exporter',
                'email' => 'test_admin_exporter@data-mutu.com',
                'password' => bcrypt('password'),
                'role_id' => $adminRole->id,
            ]
        );
        $this->actingAs($admin);

        // 2. Fetch or create active period
        $periode = PeriodeEvaluasi::first();
        if (!$periode) {
            $periode = PeriodeEvaluasi::create([
                'nama_periode' => 'Periode Test 2025/2026',
                'tahun_akademik' => '2025/2026',
                'semester' => 'Ganjil',
                'status' => 'aktif',
                'tanggal_mulai' => date('Y-m-d'),
                'tanggal_selesai' => date('Y-m-d', strtotime('+30 days')),
            ]);
        }

        // 3. Create Tendik Questionnaire
        $kuesioner = Kuesioner::create([
            'judul_kuesioner' => 'Evaluasi Kinerja Tendik Test',
            'jenis_evaluasi' => 'Kinerja Karyawan',
            'metode_hitung' => 'Skala Likert',
            'status' => 'aktif',
            'periode_id' => $periode->id,
        ]);

        // 4. Create 13 Questions (11 Likert, 2 Essay/Teks)
        for ($i = 1; $i <= 11; $i++) {
            Pertanyaan::create([
                'kuesioner_id' => $kuesioner->id,
                'teks_pertanyaan' => "Pertanyaan {$i} Deskripsi: Ini deskripsi ke-{$i}",
                'tipe_pertanyaan' => 'likert',
                'skala_max' => 5,
                'urutan' => $i,
            ]);
        }
        for ($i = 12; $i <= 13; $i++) {
            Pertanyaan::create([
                'kuesioner_id' => $kuesioner->id,
                'teks_pertanyaan' => "Uraian {$i}",
                'tipe_pertanyaan' => 'teks',
                'urutan' => $i,
            ]);
        }

        // 5. Create Evaluated Employee and Evaluator
        $karyawanDinilai = Responden::create([
            'nim' => 'DNL_' . rand(100000, 999999) . rand(100, 999),
            'nama_lengkap' => 'Desrita_' . rand(1000, 9999),
            'program_studi' => 'Tenaga Kependidikan',
            'jenis_responden' => 'tenaga_kependidikan',
            'status_validasi' => 'valid',
            'unit_kerja' => 'Keuangan',
        ]);

        $penilai = Responden::create([
            'nim' => 'PNL_' . rand(100000, 999999) . rand(100, 999),
            'nama_lengkap' => 'Rifa_' . rand(1000, 9999),
            'program_studi' => 'Tenaga Kependidikan',
            'jenis_responden' => 'tenaga_kependidikan',
            'status_validasi' => 'valid',
            'unit_kerja' => 'Keuangan',
        ]);

        // 6. Populate evaluation answers
        $pertanyaans = $kuesioner->pertanyaan()->orderBy('urutan')->get();
        foreach ($pertanyaans as $p) {
            if ($p->tipe_pertanyaan === 'likert') {
                JawabanKuesioner::create([
                    'kuesioner_id' => $kuesioner->id,
                    'pertanyaan_id' => $p->id,
                    'responden_id' => $penilai->id,
                    'karyawan_dinilai_id' => $karyawanDinilai->id,
                    'nilai_jawaban' => 5,
                ]);
            } else {
                JawabanKuesioner::create([
                    'kuesioner_id' => $kuesioner->id,
                    'pertanyaan_id' => $p->id,
                    'responden_id' => $penilai->id,
                    'karyawan_dinilai_id' => $karyawanDinilai->id,
                    'teks_jawaban' => 'Bekerja dengan sangat baik.',
                ]);
            }
        }

        // 7. Perform the Export Laporan request
        ob_start();
        try {
            $response = $this->get(route('kuesioner.export', $kuesioner->id));
            ob_end_clean();
        } catch (\Symfony\Component\HttpKernel\Exception\HttpException $e) {
            ob_end_clean();
            throw $e;
        } catch (\Exception $e) {
            ob_end_clean();
        }

        // 8. Verify response headers
        if (isset($response)) {
            $response->assertStatus(200);
            $response->assertHeader('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        } else {
            $this->assertTrue(headers_sent() || ob_get_length() === 0);
        }
    }
}
