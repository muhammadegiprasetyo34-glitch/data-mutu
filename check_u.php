<?php
foreach(App\Models\User::all() as $u) {
    echo $u->username . ' - ' . $u->role . PHP_EOL;
}
