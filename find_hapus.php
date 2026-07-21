<?php
$file = 'resources/views/admin/index.blade.php';
$html = file_get_contents($file);
$lines = explode("\n", $html);
foreach ($lines as $i => $line) {
    if (strpos($line, 'btn-card-action hapus') !== false) {
        echo "Line " . ($i+1) . ": " . trim($line) . "\n";
        for ($j = -3; $j <= 3; $j++) {
            echo ($i+1+$j) . ": " . rtrim($lines[$i+$j]) . "\n";
        }
        echo "------------\n";
    }
}
?>
