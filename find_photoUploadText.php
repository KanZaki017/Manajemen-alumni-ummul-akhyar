<?php
$file = 'resources/views/alumni/index.blade.php';
$html = file_get_contents($file);
$lines = explode("\n", $html);
foreach ($lines as $i => $line) {
    if (strpos($line, 'photoUploadText') !== false) {
        echo ($i+1) . ": " . trim($line) . "\n";
    }
}
?>
