<?php

use App\Models\User;

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$user = User::where('email', 'admin@admin.com')->first();
if ($user) {
    $user->role = 'admin';
    $user->save();
    echo "Rôle admin mis à jour pour " . $user->email . PHP_EOL;
} else {
    echo "Utilisateur admin@admin.com introuvable" . PHP_EOL;
}
