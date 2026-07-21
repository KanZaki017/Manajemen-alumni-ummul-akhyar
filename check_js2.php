<?php
$file = 'resources/views/alumni/index.blade.php';
$content = file_get_contents($file);
$pos = strpos($content, 'let currentPreviewAngkatan = null;');
if ($pos !== false) {
    echo substr($content, $pos - 50, 1000);
}
?>
