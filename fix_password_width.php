<?php
$file = 'resources/views/admin/index.blade.php';
$html = file_get_contents($file);
$html = str_replace('<div class="form-group full-width">'."\n".'                                <label>Password</label>', '<div class="form-group">'."\n".'                                <label>Password</label>', $html);
$html = str_replace("<div class=\"form-group full-width\">\r\n                                <label>Password</label>", "<div class=\"form-group\">\r\n                                <label>Password</label>", $html);
file_put_contents($file, $html);
echo "Removed full-width from password\n";
?>
