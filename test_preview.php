<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

$response = $kernel->handle(
    $request = Illuminate\Http\Request::create(
        '/alumni/export-preview?angkatan=2025', 'GET'
    )
);

echo "Status: " . $response->getStatusCode() . "\n";
echo substr($response->getContent(), 0, 500);
?>
