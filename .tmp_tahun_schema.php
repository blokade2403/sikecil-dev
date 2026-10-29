<?php
require __DIR__ . '/vendor/autoload.php';
$app = require __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
echo 'tahun_anggarans columns: ', implode(',', Illuminate\Support\Facades\Schema::getColumnListing('tahun_anggarans')), PHP_EOL;
echo 'fases exists: ', Illuminate\Support\Facades\Schema::hasTable('fases') ? 'yes' : 'no', PHP_EOL;
