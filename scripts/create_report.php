<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Report;

$report = Report::create([
    'title' => 'script-test',
    'description' => 'created by script',
    'type' => 'pothole',
    'latitude' => 0,
    'longitude' => 0,
]);

echo "Inserted report ID: " . ($report->id ?? 'null') . "\n";
