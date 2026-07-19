<?php
require 'vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$kuesioners = \App\Models\Kuesioner::whereNotNull('daftar_dosen')->get();
foreach ($kuesioners as $k) {
    echo "ID: " . $k->id . "\n" . $k->daftar_dosen . "\n---\n";
}
