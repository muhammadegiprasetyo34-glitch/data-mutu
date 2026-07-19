<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Kuesioner;
use App\Models\Pertanyaan;
use App\Models\PilihanPertanyaan;
use App\Models\PeriodeEvaluasi;
use Illuminate\Support\Facades\DB;

DB::statement("ALTER TABLE pertanyaan MODIFY teks_pertanyaan TEXT");
DB::statement("ALTER TABLE pertanyaan MODIFY tipe_pertanyaan VARCHAR(50)");

DB::beginTransaction();
try {
    $periode = PeriodeEvaluasi::latest('id')->first();
    if (!$periode) {
        die("Tidak ada periode evaluasi.\n");
    }

    $kuesioner = Kuesioner::create([
        'periode_id' => $periode->id,
        'judul_kuesioner' => 'Kuesioner Evaluasi Penerimaan Mahasiswa Baru dan PKKMB Tahun 2025',
        'jenis_evaluasi' => 'PMB & PKKMB',
        'metode_hitung' => 'csi',
        'status' => 'aktif'
    ]);

    $urutan = 1;

    function addQ($k, &$urutan, $tipe, $teks, $pilihans = []) {
        $p = Pertanyaan::create([
            'kuesioner_id' => $k->id,
            'teks_pertanyaan' => $teks,
            'tipe_pertanyaan' => $tipe,
            'skala_max' => 0,
            'urutan' => $urutan++
        ]);
        if (!empty($pilihans)) {
            $p_urutan = 1;
            foreach ($pilihans as $pil) {
                PilihanPertanyaan::create([
                    'pertanyaan_id' => $p->id,
                    'teks_pilihan' => $pil['t'],
                    'bobot' => $pil['b'],
                    'urutan' => $p_urutan++
                ]);
            }
        }
    }

    $intro = "Selamat datang dan selamat bergabung di keluarga besar Universitas Metamedia!\nDalam rangka upaya peningkatan kualitas berkelanjutan, kami dari Lembaga Penjaminan Mutu (LPM) memohon kesediaan Saudara/i, Bapak/Ibu untuk mengisi kuesioner ini. Tujuan kuesioner ini adalah untuk mengevaluasi pengalaman Saudara/i, Bapak/Ibu selama proses penerimaan mahasiswa baru (PMB) dan kegiatan Pengenalan Kehidupan Kampus bagi Mahasiswa Baru (PKKMB) 2025.\nMasukan Saudara/i sangat berharga sebagai acuan perbaikan di tahun-tahun berikutnya.\n\nBeberapa hal yang perlu diperhatikan:\n1. Pengisian kuesioner ini akan memakan waktu sekitar 5-7 menit.\n2. Seluruh jawaban yang Saudara/i berikan akan digunakan untuk keperluan evaluasi internal universitas.\n\nMohon kesediaan Saudara/i untuk mengisi seluruh pertanyaan dengan jujur. Terima kasih banyak atas partisipasi dan kontribusi Anda untuk kemajuan Universitas Metamedia.\n\nSalam,\nLembaga Penjaminan Mutu (LPM)\nUniversitas Metamedia";
    addQ($kuesioner, $urutan, 'judul_bagian', $intro);
    
    addQ($kuesioner, $urutan, 'judul_bagian', 'A. PROFIL RESPONDEN');
    
    addQ($kuesioner, $urutan, 'pilihan_ganda', '1. Program Studi Saudara/i, Bapak/Ibu:', [
        ['t'=>'Sistem Informasi', 'b'=>0],
        ['t'=>'Bisnis Digital', 'b'=>0],
        ['t'=>'Informatika', 'b'=>0],
        ['t'=>'Desain Komunikasi Visual', 'b'=>0],
        ['t'=>'Manajemen Ritel', 'b'=>0],
        ['t'=>'Pendidikan Teknologi Informasi', 'b'=>0]
    ]);

    addQ($kuesioner, $urutan, 'pilihan_ganda', '2. Apa aktivitas utama Saudara/i, Bapak/Ibu sebelum mendaftar di Universitas Metamedia?', [
        ['t'=>'Lulusan SMA/SMK Sederajat (baru lulus)', 'b'=>0],
        ['t'=>'Sudah Bekerja / Karyawan', 'b'=>0],
        ['t'=>'Lulusan Diploma (D1/D2/D3)', 'b'=>0],
        ['t'=>'Lainnya', 'b'=>0]
    ]);

    addQ($kuesioner, $urutan, 'teks_singkat', '3. Mohon informasikan Kota/Kabupaten dan Provinsi asal domisili Saudara/i, Bapak/Ibu:');

    addQ($kuesioner, $urutan, 'judul_bagian', 'B. EVALUASI PROSES PENERIMAAN MAHASISWA BARU (PMB)');

    addQ($kuesioner, $urutan, 'checkbox', '4. Apa alasan utama Saudara/i, Bapak/Ibu memilih Universitas Metamedia? (Boleh memilih lebih dari satu)', [
        ['t'=>'Kualitas Reputasi/Akreditasi Universitas dan Program Studi', 'b'=>0],
        ['t'=>'Biaya kuliah yang terjangkau', 'b'=>0],
        ['t'=>'Lokasi kampus yang strategis', 'b'=>0],
        ['t'=>'Fasilitas kampus yang lengkap', 'b'=>0],
        ['t'=>'Rekomendasi dari teman/ Alumni', 'b'=>0],
        ['t'=>'Prospek karir setelah lulus', 'b'=>0],
        ['t'=>'Keinginan/rekomendasi Orang tua', 'b'=>0],
        ['t'=>'Sesuai dengan minat dan kemampuan akademik saya', 'b'=>0],
        ['t'=>'lainnya', 'b'=>0]
    ]);

    addQ($kuesioner, $urutan, 'checkbox', '5. Dari mana Saudara/i, Bapak/Ibu mendapatkan informasi paling dominan tentang Universitas Metamedia? (Pilih semua yang sesuai)', [
        ['t'=>'Instagram', 'b'=>0],
        ['t'=>'TikTok', 'b'=>0],
        ['t'=>'Facebook', 'b'=>0],
        ['t'=>'Website Resmi', 'b'=>0],
        ['t'=>'Kunjungan Tim promosi Universitas Metamedia', 'b'=>0],
        ['t'=>'Guru BK di sekolah', 'b'=>0],
        ['t'=>'Orang Tua/keluarga', 'b'=>0],
        ['t'=>'Teman/kk kelas', 'b'=>0],
        ['t'=>'Alumni', 'b'=>0],
        ['t'=>'Iklan online', 'b'=>0],
        ['t'=>'lainnya', 'b'=>0]
    ]);

    addQ($kuesioner, $urutan, 'pilihan_ganda', '6. Universitas Metamedia adalah pilihan saya yang ke:', [
        ['t'=>'Pertama', 'b'=>0],
        ['t'=>'Kedua', 'b'=>0],
        ['t'=>'Ketiga atau lainnya', 'b'=>0]
    ]);

    $likertOptions = [
        ['t'=>'Sangat Setuju', 'b'=>5],
        ['t'=>'Setuju', 'b'=>4],
        ['t'=>'Cukup', 'b'=>3],
        ['t'=>'Tidak Setuju', 'b'=>2],
        ['t'=>'Sangat Tidak Setuju', 'b'=>1],
    ];

    addQ($kuesioner, $urutan, 'pilihan_ganda', '7. Seberapa setuju Saudara/i, Bapak/Ibu dengan pernyataan berikut: "Informasi mengenai syarat dan alur pendaftaran di website sangat jelas."', $likertOptions);
    addQ($kuesioner, $urutan, 'pilihan_ganda', '8. Seberapa setuju Saudara/i, Bapak/Ibu dengan pernyataan berikut: "Alur pendaftaran online (pembuatan akun hingga unggah dokumen) mudah diikuti."', $likertOptions);
    addQ($kuesioner, $urutan, 'pilihan_ganda', '9. Seberapa setuju Saudara/i, Bapak/Ibu dengan pernyataan berikut: "Panitia PMB sangat responsif dan membantu saat saya bertanya."', $likertOptions);
    addQ($kuesioner, $urutan, 'teks', '10. Jika Saudara/i, Bapak/Ibu mengalami kendala selama proses pendaftaran, mohon jelaskan secara singkat di bagian mana Saudara/i, Bapak/Ibu menemukan kesulitan tersebut.');

    addQ($kuesioner, $urutan, 'judul_bagian', 'C. EVALUASI KEGIATAN PKKMB 2025');

    $puasOptions = [
        ['t'=>'Sangat Puas', 'b'=>5],
        ['t'=>'Puas', 'b'=>4],
        ['t'=>'Cukup Puas', 'b'=>3],
        ['t'=>'Tidak Puas', 'b'=>2],
        ['t'=>'Sangat Tidak Puas', 'b'=>1],
    ];
    addQ($kuesioner, $urutan, 'pilihan_ganda', '11. Secara keseluruhan, seberapa puaskah Saudara/i, Bapak/Ibu dengan rangkaian acara PKKMB 2025?', $puasOptions);

    addQ($kuesioner, $urutan, 'teks', '12. Jika Saudara/i, Bapak/Ibu menjawab "Tidak Puas" atau "Sangat Tidak Puas", Mohon jelaskan secara singkat hal apa yang membuat Saudara/i kurang puas dengan penyelenggaraan PKKMB 2025?');
    addQ($kuesioner, $urutan, 'teks', '13. Dari semua materi yang disampaikan selama PKKMB, materi manakah yang menurut Saudara/i, Bapak/Ibu paling bermanfaat? Jelaskan mengapa.');
    addQ($kuesioner, $urutan, 'teks', '14. Siapa Pemateri yang paling menarik dalam penyampaian materi? Jelaskan mengapa.');
    addQ($kuesioner, $urutan, 'teks', '15. Materi manakah yang penyampaiannya perlu ditingkatkan agar lebih menarik dan mudah dipahami? (Mohon sebutkan materi dan berikan masukan Saudara/i, Bapak/Ibu. Kosongkan jika tidak ada).');

    addQ($kuesioner, $urutan, 'pilihan_ganda', '16. Menurut Saudara/i, Bapak/Ibu, berapa durasi ideal penyampaian materi Pengenalan Kehidupan Kampus Mahasiswa Baru (PKKMB)', [
        ['t'=>'30 Menit', 'b'=>0],
        ['t'=>'45 Menit', 'b'=>0],
        ['t'=>'60 Menit', 'b'=>0],
        ['t'=>'90 Menit', 'b'=>0]
    ]);

    addQ($kuesioner, $urutan, 'checkbox', '17. Apa manfaat yang Saudara/i, Bapak/Ibu rasakan dari Acara Pengenalan Kehidupan Kampus Mahasiswa Baru (PKKMB) 2025 ini? (Boleh memilih lebih dari satu)', [
        ['t'=>'Lebih memahami peraturan dan kehidupan akademik di kampus', 'b'=>0],
        ['t'=>'Mendapatkan teman baru dari berbagai program studi', 'b'=>0],
        ['t'=>'Mengenal para dosen, staf, dan pimpinan universitas', 'b'=>0],
        ['t'=>'Meningkatkan rasa semangat dan motivasi untuk memulai kuliah', 'b'=>0],
        ['t'=>'Mengetahui fasilitas dan layanan kemahasiswaan yang ada', 'b'=>0],
        ['t'=>'Lainnya', 'b'=>0]
    ]);

    addQ($kuesioner, $urutan, 'teks', '18. Mohon berikan saran atau masukan Saudara/i, Bapak/Ibu agar kegiatan PKKMB di tahun mendatang bisa menjadi lebih baik lagi.');

    addQ($kuesioner, $urutan, 'judul_bagian', 'Terima Kasih! Masukan Saudara/i, Bapak/Ibu sangat berarti untuk kemajuan Universitas Metamedia.');

    DB::commit();
    echo "BERHASIL! ID Kuesioner: " . $kuesioner->id . "\n";
} catch (\Exception $e) {
    DB::rollback();
    echo "GAGAL: " . $e->getMessage() . "\n";
}
