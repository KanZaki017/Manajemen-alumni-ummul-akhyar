<?php
$file = 'resources/views/alumni/index.blade.php';
$c = file_get_contents($file);

// 1. Remove the inline styles from the TTL divs
$c = str_replace('style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis;"', '', $c);

// 2. Add flex-wrap: wrap; to .card-info-row
$c = preg_replace('/(\.card-info-row\s*\{\s*display:\s*flex;)/', "$1 flex-wrap: wrap;", $c);

// 3. Add min-width: 0; to .card-info-row > div:last-child
$c = preg_replace('/(\.card-info-row\s*>\s*div:last-child\s*\{\s*flex:\s*1;)/', "$1 min-width: 0;", $c);

file_put_contents($file, $c);
echo "Fixes applied to $file\n";
?>
