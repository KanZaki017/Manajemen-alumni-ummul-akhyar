<?php
$file = 'resources/views/auth/login.blade.php';

if (file_exists($file)) {
    $c = file_get_contents($file);
    
    // 1. Remove the btn-panduan-trigger from the media query
    $oldCss = <<<CSS
            .btn-panduan-trigger {
                position: fixed;
                bottom: 1.5rem;
                left: 50%;
                transform: translateX(-50%);
                z-index: 1999;
                white-space: nowrap;
            }
CSS;
    // Normalize newlines
    $c = str_replace("\r\n", "\n", $c);
    $oldCss = str_replace("\r\n", "\n", $oldCss);
    
    $c = str_replace($oldCss, "", $c);
    
    // 2. Move the .guide-popover out of .branding-side
    // Find the popover block
    $patternPopover = '/(\s*<!-- Custom Glassmorphic Popover inside Right Side -->\s*<div class="guide-popover".*?<\/div>)\s*<\/section>/s';
    
    if (preg_match($patternPopover, $c, $matches)) {
        $popoverHtml = $matches[1];
        
        // Remove it from inside the section
        $c = preg_replace($patternPopover, "\n          </section>\n\n" . $popoverHtml, $c);
        
        file_put_contents($file, $c);
        echo "Popover moved and CSS reverted successfully.\n";
    } else {
        echo "Error: Popover HTML not found or regex failed.\n";
    }
}
?>
