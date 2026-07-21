<?php
$file = 'resources/views/admin/index.blade.php';

if (file_exists($file)) {
    $c = file_get_contents($file);
    
    $pattern = '/<span style="font-size:2rem; font-weight:800; color:#6b7280;">\s*\{\{\s*strtoupper\(substr\(\$a->nama,\s*0,\s*1\)\)\s*\}\}\s*<\/span>/is';
    
    $newHtml = '<i class="bi bi-person-fill" style="font-size: 36px; color: #888;"></i>';
    
    $c = preg_replace($pattern, $newHtml, $c);

    file_put_contents($file, $c);
}
echo "Admin avatar initial replaced with icon.\n";
?>
