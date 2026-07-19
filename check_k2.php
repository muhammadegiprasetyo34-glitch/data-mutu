<?php
foreach(App\Models\Kuesioner::whereIn('id', [29,30])->get() as $k) {
    echo $k->id . ' - status: ' . $k->status . ', periode_id: ' . $k->periode_id . PHP_EOL;
}
