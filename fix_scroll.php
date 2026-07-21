<?php
$files = [
    'resources/views/alumni/index.blade.php',
    'resources/views/admin/index.blade.php'
];

foreach ($files as $file) {
    if (file_exists($file)) {
        $c = file_get_contents($file);
        
        // Fix main-content
        $c = preg_replace(
            '/\.main-content\s*\{([^\}]*)overflow:\s*hidden;/i',
            '.main-content {${1}overflow-y: auto; -webkit-overflow-scrolling: touch;',
            $c
        );
        
        // Fix content-area (remove overflow-y and min-height if present)
        $c = preg_replace(
            '/\.content-area\s*\{([^\}]*)overflow-y:\s*auto;?\s*(min-height:\s*0;?\s*)?/i',
            '.content-area {${1}/* removed overflow-y for better mobile scroll */ ',
            $c
        );
        
        file_put_contents($file, $c);
        echo "Fixed $file\n";
    }
}
?>
