<?php
// 1. Update dashboard.blade.php
$file = 'resources/views/dashboard.blade.php';
if (file_exists($file)) {
    $c = file_get_contents($file);
    
    // .main-content (remove width and padding-right)
    $patternMain = '/\.main-content\s*\{[^\}]*overflow-y\s*:\s*scroll;[^\}]*\}/is';
    $newMain = <<<CSS
.main-content {
        flex: 1;
        display: flex;
        flex-direction: column;
        min-height: 100vh;
        overflow-y: scroll;
    }
CSS;
    if (preg_match($patternMain, $c)) {
        $c = preg_replace($patternMain, $newMain, $c);
    }
    
    // .content-area desktop
    $c = preg_replace('/(\.content-area\s*\{\s*)padding:\s*32px;/is', '$1padding: 32px 40px 32px 32px;', $c);
    
    // .content-area mobile
    $c = preg_replace('/(\.content-area\s*\{\s*)padding:\s*24px 16px;/is', '$1padding: 24px 24px 24px 16px;', $c);
    
    file_put_contents($file, $c);
    echo "Updated dashboard.blade.php\n";
}

// 2. Update alumni/index.blade.php
$file = 'resources/views/alumni/index.blade.php';
if (file_exists($file)) {
    $c = file_get_contents($file);
    $c = preg_replace('/width:\s*calc\([^)]+\);\s*/is', '', $c); // just remove all width: calc(100% + 8px); 
    // it was only added by us in the previous step
    file_put_contents($file, $c);
    echo "Updated alumni/index.blade.php\n";
}

// 3. Update admin/index.blade.php
$file = 'resources/views/admin/index.blade.php';
if (file_exists($file)) {
    $c = file_get_contents($file);
    $c = preg_replace('/width:\s*calc\([^)]+\);\s*/is', '', $c);
    file_put_contents($file, $c);
    echo "Updated admin/index.blade.php\n";
}
?>
