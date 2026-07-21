<?php
$file = 'resources/views/alumni/index.blade.php';
$html = file_get_contents($file);
$lines = explode("\n", $html);
$found = false;
foreach ($lines as $i => $line) {
    if (strpos($line, 'function openAlumniModal(') !== false) {
        $found = true;
    }
    if ($found && strpos($line, 'document.getElementById(\'inputFotoProfil\')') !== false) {
        for ($j = -5; $j <= 10; $j++) {
            echo ($i+1+$j) . ": " . rtrim($lines[$i+$j]) . "\n";
        }
        break;
    }
}
?>
