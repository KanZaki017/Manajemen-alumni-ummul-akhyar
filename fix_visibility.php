<?php
$file = 'resources/views/auth/login.blade.php';

if (file_exists($file)) {
    $c = file_get_contents($file);
    
    $oldCss = <<<CSS
            .branding-side {
                display: none; /* Hide branding panel on mobile for cleaner login flow */
            }
CSS;

    $newCss = <<<CSS
            .branding-side {
                display: block; 
                position: static;
                width: 0;
                height: 0;
                flex: none;
                overflow: visible;
                padding: 0;
            }
            .branding-header, .branding-body {
                display: none; /* Hide branding elements but keep container alive for popover */
            }
CSS;

    $c = str_replace("\r\n", "\n", $c);
    $oldCss = str_replace("\r\n", "\n", $oldCss);
    
    if (strpos($c, $oldCss) !== false) {
        $c = str_replace($oldCss, $newCss, $c);
        file_put_contents($file, $c);
        echo "Fixed visibility on mobile.\n";
    } else {
        echo "Error: Could not find target CSS.\n";
    }
}
?>
