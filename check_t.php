<?php
foreach(App\Models\Responden::where('jenis_responden', 'tenaga_kependidikan')->get() as $r) {
    echo $r->id . ' - ' . $r->nama_lengkap . PHP_EOL;
}
