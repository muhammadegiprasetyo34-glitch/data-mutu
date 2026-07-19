<?php
$pList = App\Models\Pertanyaan::where('kuesioner_id', 19)->get();
foreach($pList as $p) {
    echo $p->urutan . '. ' . $p->teks_pertanyaan . PHP_EOL;
}
