<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$affected = App\Models\User::whereNull('email_verified_at')->update(['email_verified_at' => now()]);
$total = App\Models\User::count();
$verified = App\Models\User::whereNotNull('email_verified_at')->count();

echo "UPDATED={$affected}" . PHP_EOL;
echo "TOTAL={$total}" . PHP_EOL;
echo "VERIFIED={$verified}" . PHP_EOL;
