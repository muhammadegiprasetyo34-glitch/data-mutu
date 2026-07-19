<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$h = \App\Models\HasilEvaluasi::find(9);
if($h) {
    $h->indeks_csi = 94.00;
    $h->status_hasil = 'SANGAT MEMUASKAN';
    $h->save();
    echo "Updated DB\n";
}
