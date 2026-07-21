<?php
$file = 'resources/views/alumni/index.blade.php';
if (file_exists($file)) {
    $c = file_get_contents($file);
    
    // Add min-height: 0 to .content-area
    $pattern = '/(\.content-area\s*\{\s*flex:\s*1;\s*display:\s*flex;\s*flex-direction:\s*column;\s*overflow-y:\s*auto;)/is';
    $c = preg_replace($pattern, '$1 min-height: 0;', $c);
    
    file_put_contents($file, $c);
    echo "Fixed scrolling in alumni/index.blade.php\n";
}
?>
