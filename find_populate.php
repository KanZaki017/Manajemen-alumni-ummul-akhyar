<?php
$file = 'resources/views/alumni/index.blade.php';
$html = file_get_contents($file);
$lines = explode("\n", $html);
$found = false;
foreach ($lines as $i => $line) {
    if (strpos($line, 'function populateForm(') !== false) {
        $found = true;
    }
    if ($found && strpos($line, 'if (data.foto_profil)') !== false) {
        for ($j = -2; $j <= 20; $j++) {
            echo ($i+1+$j) . ": " . rtrim($lines[$i+$j]) . "\n";
        }
        break;
    }
}
?>
