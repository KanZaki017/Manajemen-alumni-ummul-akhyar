<?php
$file = 'resources/views/alumni/index.blade.php';
$html = file_get_contents($file);
$lines = explode("\n", $html);
foreach ($lines as $i => $line) {
    if (strpos($line, 'function openAlumniModal(') !== false) {
        for ($j = 0; $j <= 40; $j++) {
            echo ($i+1+$j) . ": " . rtrim($lines[$i+$j]) . "\n";
        }
        break;
    }
}
?>
