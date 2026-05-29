<?php
require 'vendor/autoload.php';
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

// Bootstrap Laravel app
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$user = DB::table('users')->where('email', 'admin@foodportal.test')->first();
if ($user) {
    echo "User found: {$user->email}\n";
    $verified = Hash::check('secret123', $user->password);
    echo $verified ? "Password matches\n" : "Password mismatch\n";
} else {
    echo "User not found\n";
}
?>
