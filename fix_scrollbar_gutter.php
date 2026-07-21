<?php
$files = [
    'resources/views/dashboard.blade.php',
    'resources/views/alumni/index.blade.php',
    'resources/views/admin/index.blade.php'
];

foreach ($files as $file) {
    if (file_exists($file)) {
        $c = file_get_contents($file);
        
        // Let's use regex to replace the .main-content block.
        // It typically looks like:
        // .main-content {
        //     flex: 1;
        //     display: flex;
        //     flex-direction: column;
        //     min-height: 100vh;
        //     overflow-y: auto;
        // }
        // We want to replace whatever is between .main-content { and } with the new styles.
        // Or to be safe, just search for 'overflow-y: auto;' inside .main-content block.
        
        $pattern = '/\.main-content\s*\{[^\}]*overflow-y\s*:\s*auto;[^\}]*\}/is';
        
        $newCss = <<<CSS
.main-content {
        flex: 1;
        display: flex;
        flex-direction: column;
        min-height: 100vh;
        overflow-y: scroll;      /* ganti dari auto ke scroll, supaya lebar konsisten */
        width: calc(100% + 8px); /* lebih lebar 8px dari container induk */
        padding-right: 8px;      /* kompensasi supaya ISI di dalamnya tidak ikut geser */
        box-sizing: border-box;
    }
CSS;

        if (preg_match($pattern, $c)) {
            $c = preg_replace($pattern, $newCss, $c);
            file_put_contents($file, $c);
            echo "Updated \$file\n";
        } else {
            echo "Pattern not found in \$file\n";
        }
    } else {
        echo "Missing \$file\n";
    }
}
?>
