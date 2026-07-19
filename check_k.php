<?php
foreach(App\Models\Kuesioner::all() as $k) {
    echo $k->id . ' - ' . $k->jenis_evaluasi . ' (Karyawan ID: ' . ($k->karyawan_id ?? 'null') . ')' . PHP_EOL;
}
