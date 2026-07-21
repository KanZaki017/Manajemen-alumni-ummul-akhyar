<?php
$file = 'resources/views/auth/login.blade.php';
$html = file_get_contents($file);

// Remove HTML button
$html = preg_replace('/<!-- Close Button -->\s*<button type="button" class="popover-close-btn" id="close-popover-btn"[^>]*>\s*<i class="bi bi-x-lg"><\/i>\s*<\/button>/i', '', $html);

// Remove JS const
$html = preg_replace('/const btnClose = document\.getElementById\(\'close-popover-btn\'\);\s*/i', '', $html);

// Remove JS event listener
$html = preg_replace('/\/\/\s*Click listener for Close Button\s*btnClose\.addEventListener\(\'click\', function \(e\) \{\s*e\.stopPropagation\(\);\s*closePopover\(\);\s*\}\);/i', '', $html);

file_put_contents($file, $html);
echo "Close button removed\n";
?>
