<?php
foreach([9, 30, 31, 38] as $id) {
    echo $id . ' = ' . (App\Models\Responden::find($id)->nama_lengkap ?? 'null') . PHP_EOL;
}
