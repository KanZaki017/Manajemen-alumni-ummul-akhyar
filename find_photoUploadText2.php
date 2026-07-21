<?php
$file = 'resources/views/alumni/index.blade.php';
$html = file_get_contents($file);
$lines = explode("\n", $html);
foreach ($lines as $i => $line) {
    if (strpos($line, 'photoUploadText') !== false) {
        echo "Line " . ($i+1) . ":\n";
        for ($j = -2; $j <= 2; $j++) {
            echo rtrim($lines[$i+$j]) . "\n";
        }
        echo "------------\n";
    }
}
?>
