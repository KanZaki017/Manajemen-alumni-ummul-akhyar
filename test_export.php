<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

try {
    $export = new \App\Exports\AlumniPerAngkatanExport('2025');
    $title = $export->title();
    $headings = $export->headings();
    $query = $export->query()->get();
    $data = [];
    foreach ($query as $alumni) {
        $data[] = $export->map($alumni);
    }
    echo "Success! Extracted " . count($data) . " rows.\n";
} catch (\Exception $e) {
    echo "Error: " . $e->getMessage() . "\n" . $e->getTraceAsString();
}
?>
