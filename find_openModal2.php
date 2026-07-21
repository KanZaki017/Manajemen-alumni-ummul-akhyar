<?php
$file = 'resources/views/alumni/index.blade.php';
$html = file_get_contents($file);
$lines = explode("\n", $html);
$found = false;
foreach ($lines as $i => $line) {
    if (strpos($line, 'function openAlumniModal(') !== false) {
        $found = true;
    }
    if ($found && strpos($line, 'if (mode === \'add\')') !== false) {
        for ($j = -10; $j <= 20; $j++) {
            echo ($i+1+$j) . ": " . rtrim($lines[$i+$j]) . "\n";
        }
        break;
    }
}
?>
