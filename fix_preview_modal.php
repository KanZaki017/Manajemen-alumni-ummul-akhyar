<?php
$file = 'resources/views/alumni/index.blade.php';
$html = file_get_contents($file);

// 1. Change button class
$html = str_replace('class="btn-modal-action btn-danger-action" id="btnDownloadConfirm"', 'class="btn-modal-action btn-primary-action" id="btnDownloadConfirm"', $html);

// 2. Change modal header background
$html = str_replace('justify-content:center; align-items:center; background:#f8fafc;"', 'justify-content:center; align-items:center; background: linear-gradient(135deg, #091e99 0%, #b71c1c 100%);"', $html);

// 3. Change modal header text color
$html = str_replace('font-size: 20px; color:#1a1a1a; text-align:center;">Data Alumni</h5>', 'font-size: 20px; color:#fff; text-align:center;">Data Alumni</h5>', $html);

file_put_contents($file, $html);
echo "Preview Modal styles updated\n";
?>
