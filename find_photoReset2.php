<?php
$file = 'resources/views/alumni/index.blade.php';
$html = file_get_contents($file);
$lines = explode("\n", $html);
$found = false;
foreach ($lines as $i => $line) {
    if (strpos($line, 'function openAlumniModal(') !== false) {
        $found = true;
    }
    if ($found && strpos($line, 'photoPreviewCircle') !== false) {
        echo ($i+1) . ": " . rtrim($line) . "\n";
    }
    if ($found && strpos($line, 'function populateForm') !== false) {
        break;
    }
}
?>
