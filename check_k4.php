<?php
foreach(App\Models\Kuesioner::where('jenis_evaluasi','Kinerja Karyawan')->get() as $k) { 
    echo $k->id . ' - ' . $k->judul_kuesioner . ' - Pertanyaan: ' . $k->pertanyaan->count() . PHP_EOL; 
}
