<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

$tables = DB::select('SHOW TABLES');
echo "=== Tables in database ===" . PHP_EOL;
foreach ($tables as $t) {
    $v = get_object_vars($t);
    echo array_values($v)[0] . PHP_EOL;
}

// Check migrations table structure
echo PHP_EOL . "=== Migrations table content ===" . PHP_EOL;
try {
    $migrations = DB::select('SELECT * FROM migrations');
    foreach ($migrations as $m) {
        echo $m->migration . ' (batch ' . $m->batch . ')' . PHP_EOL;
    }
} catch (\Exception $e) {
    echo "Error: " . $e->getMessage() . PHP_EOL;
}
