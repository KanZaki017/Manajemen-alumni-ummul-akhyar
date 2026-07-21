<?php
$file = 'resources/views/layouts/partials/sidebar.blade.php';

if (file_exists($file)) {
    $c = file_get_contents($file);
    
    // 1. Revert .avatar-container
    $oldContainer = <<<CSS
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
    $newContainer = <<<CSS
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
        transition: transform 0.3s ease, width var(--transition-sidebar), height var(--transition-sidebar), border-width var(--transition-sidebar);
    }
CSS;
    $c = str_replace($oldContainer, $newContainer, $c);
    
    // 2. Revert .avatar-initial
    $oldInitial = '.avatar-initial { font-size: 2.2rem; font-weight: 800; color: #ffffff; }';
    $newInitial = '.avatar-initial { font-size: 2rem; font-weight: 800; color: #3f3f3f; }';
    $c = str_replace($oldInitial, $newInitial, $c);
    
    // 3. Fix inline style in HTML that breaks the flexbox centering
    $c = str_replace('style="cursor: pointer; display: block; position: relative;"', 'style="cursor: pointer; position: relative;"', $c);

    file_put_contents($file, $c);
}
echo "Avatar styling reverted and centering fixed.\n";
?>
