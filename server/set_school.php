<?php
// Sekali pakai: isi asal sekolah anak magang yang kolomnya berisi email.
require __DIR__.'/../vendor/autoload.php';
$app = require __DIR__.'/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
$n = App\Models\User::where('email', 'rafamuhammadirawan@gmail.com')->update(['school' => 'SMKN 1 TANGERANG']);
echo "diubah: $n\n";
