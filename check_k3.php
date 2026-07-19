<?php
foreach(App\Models\Kuesioner::where('judul_kuesioner', 'like', '%sss%')->orWhere('judul_kuesioner', 'like', '%Tendik%')->get() as $k) {
    echo $k->id . ' - ' . $k->judul_kuesioner . ' - status: ' . $k->status . ' - periode_id: ' . $k->periode_id . ' - karyawan_id: ' . $k->karyawan_id . PHP_EOL;
}
