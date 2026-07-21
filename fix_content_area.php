<?php
$files = [
    'resources/views/alumni/index.blade.php',
    'resources/views/admin/index.blade.php'
];

foreach ($files as $file) {
    if (file_exists($file)) {
        $c = file_get_contents($file);
        
        // Remove flex properties from .content-area
        $c = preg_replace(
            '/\.content-area\s*\{[^\}]*\}/i',
            ".content-area {\n    padding: 18px 20px 16px;\n}",
            $c
        );
        
        file_put_contents($file, $c);
        echo "Fixed content-area in $file\n";
    }
}
?>
