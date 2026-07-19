<?php
App\Models\Pertanyaan::where('kuesioner_id', 19)->where('urutan', '>', 1)->delete();
$p = App\Models\Pertanyaan::where('kuesioner_id', 19)->first();
if ($p) {
    $p->teks_pertanyaan = 'Bagaimana penilaian Anda terhadap kinerja karyawan ini?';
    $p->save();
}
echo "Selesai";
