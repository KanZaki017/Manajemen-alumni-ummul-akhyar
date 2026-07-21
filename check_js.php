<?php
$file = 'resources/views/alumni/index.blade.php';
$content = file_get_contents($file);
$scriptStart = strpos($content, 'function openPreviewModal(angkatan)');
if ($scriptStart !== false) {
    echo substr($content, $scriptStart, 500);
} else {
    echo "Not found";
}
?>
