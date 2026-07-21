<?php
$file = 'resources/views/dashboard.blade.php';
$content = file_get_contents($file);

// Ensure we only remove it from .header block, not from somewhere else if it exists.
// A safe way is to find .header { ... } and remove the line inside it.
// Or simply str_replace if it's uniquely formatted, but let's be careful.
$content = preg_replace(
    '/( \.header\s*\{[^}]*?)\s*animation:\s*fadeDown\s+0\.3s\s+ease-out\s+forwards\s*;/s',
    '$1',
    $content
);

file_put_contents($file, $content);
echo "Animation fadeDown removed from .header\n";
?>
