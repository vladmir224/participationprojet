<?php

use App\Models\User;

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

foreach (User::all() as $user) {
    echo "Email: " . $user->email . " | Role: " . $user->role . PHP_EOL;
}
