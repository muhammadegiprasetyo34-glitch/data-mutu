<?php
require 'vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$kuesioners = \App\Models\Kuesioner::whereNotNull('daftar_dosen')->get();
foreach ($kuesioners as $k) {
    $parts = array_filter(array_map('trim', explode(',', $k->daftar_dosen)));
    $dosenOptions = [];
    foreach ($parts as $part) {
        if (count($dosenOptions) > 0 && preg_match('/^(M\.|S\.|B\.|A\.|Ph\.D|A\.Md\.|D\.)/i', $part)) {
            $dosenOptions[count($dosenOptions) - 1] .= ', ' . $part;
        } else {
            $dosenOptions[] = $part;
        }
    }
    $newDaftar = implode("\n", $dosenOptions);
    if ($newDaftar !== $k->daftar_dosen) {
        $k->daftar_dosen = $newDaftar;
        $k->save();
        echo "Updated Kuesioner ID " . $k->id . "\n";
    }
}
