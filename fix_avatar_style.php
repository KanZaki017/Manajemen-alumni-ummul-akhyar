<?php
$file = 'resources/views/layouts/partials/sidebar.blade.php';

if (file_exists($file)) {
    $c = file_get_contents($file);
    
    // Update .avatar-container
    $oldContainer = <<<CSS
    .avatar-container {
        width: 90px;
        height: 90px;
        border-radius: 50%;
        border: 1px solid #fff;
        overflow: hidden;
        background: rgba(239, 246, 247, 1);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        /* FIX: animasi disederhanakan mengikuti versi dashboard (cuma transform) supaya hover lebih mulus,
           transisi ukuran (untuk mode mini-sidebar tablet) tetap dipertahankan terpisah */
        transition: transform 0.3s ease, width var(--transition-sidebar), height var(--transition-sidebar), border-width var(--transition-sidebar);
    }
CSS;
    $newContainer = <<<CSS
    .avatar-container {
        width: 90px;
        height: 90px;
        border-radius: 50%;
        border: 3px solid var(--avatar-border);
        overflow: hidden;
        background: rgba(255, 255, 255, 0.15);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        transition: transform 0.3s ease, 
                    width var(--transition-sidebar), 
                    height var(--transition-sidebar), 
                    border-width var(--transition-sidebar);
    }
CSS;
    $c = str_replace($oldContainer, $newContainer, $c);
    
    // Update .avatar-initial
    $c = preg_replace('/\.avatar-initial\s*\{\s*font-size:\s*2rem;\s*font-weight:\s*800;\s*color:\s*#[0-9a-fA-F]+;\s*\}/', '.avatar-initial { font-size: 2.2rem; font-weight: 800; color: #ffffff; }', $c);
    
    // Ensure .avatar-wrapper has display: inline-block
    $oldWrapper = <<<CSS
    /* --- Profile Badge --- */
    .avatar-wrapper {
        position: relative;
    }
CSS;
    $newWrapper = <<<CSS
    /* --- Profile Badge --- */
    .avatar-wrapper {
        position: relative;
        display: inline-block;
    }
CSS;
    if (strpos($c, $oldWrapper) !== false) {
        $c = str_replace($oldWrapper, $newWrapper, $c);
    } else {
        // Fallback
        $c = str_replace('.avatar-wrapper {', '.avatar-wrapper { display: inline-block;', $c);
    }

    file_put_contents($file, $c);
}
echo "Avatar styling updated.\n";
?>
