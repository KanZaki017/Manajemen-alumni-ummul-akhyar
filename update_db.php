<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;

$user = User::where('username', '22183207032')->first();
if ($user) {
    $user->role = 'super_admin';
    $user->save();
    echo "Updated Dhea Amanda Januareta to super_admin.\n";
} else {
    echo "User not found.\n";
}
?>
