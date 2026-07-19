<?php
$kuesioners = App\Models\Kuesioner::all();
foreach($kuesioners as $k) {
    echo $k->id . ' - ' . $k->judul_kuesioner . ': ' . $k->pertanyaan()->count() . PHP_EOL;
}
