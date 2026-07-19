<?php
require 'vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$correctList = [
    "Ade Irma Suryani, M.Kom.",
    "Amuharnis, M.Kom.",
    "Arief Rahmadian Aswin, M.Kom.",
    "Defiariany, M.Kom.",
    "Arman, M.Kom.",
    "Dr. Rajab, M.Pd.",
    "Dr. Rusli Saputra, M.Kom.",
    "Dr. Sri Restu Ningsih, M.Kom.",
    "Dr. Wahyudi, S.Kom., M.Sc.",
    "Dr. Yopi Eka Anroni, M.E.",
    "Elizamiharti, M.H.",
    "Gusrino Yanto, M.Kom.",
    "Heru Saputra, M.Kom., CITSA, CAIM",
    "Ilfa Stephane, M.Si.",
    "Ilham Tri Maulana, M.Pd.T., HCIA., MTCNA.",
    "Ir. Muhammad Amrin Lubis, M.Sc.",
    "M. Dahniel, SE., MM.",
    "Monanda Rio Meta, M.Pd.T.",
    "Nency Extise Putri, M.Kom.",
    "Rahimullaily, M.Si.",
    "Rahmadini Darwas, M.MSI",
    "Ratih Purwasih, M.Hum.",
    "Rifa Turaina, M.Kom.",
    "Sari Puspita, M.Si.",
    "Sotar, M.A.",
    "Suardinata, M.Kom.",
    "Yessy Prima Putri, M.Hum.",
    "Zainul Efendy, M.Kom."
];

$k = \App\Models\Kuesioner::find(49);
if ($k) {
    $k->daftar_dosen = implode("\n", $correctList);
    $k->save();
    echo "Fixed Kuesioner ID 49!\n";
} else {
    echo "Kuesioner ID 49 not found\n";
}
