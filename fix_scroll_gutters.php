<?php
// Update alumni/index.blade.php
$alumniFile = 'resources/views/alumni/index.blade.php';
if (file_exists($alumniFile)) {
    $c = file_get_contents($alumniFile);
    
    $pattern = '/\.content-area\s*\{[^\}]*overflow-y\s*:\s*auto;[^\}]*\}/is';
    $newCss = <<<CSS
.content-area {
            flex: 1;
            display: flex;
            flex-direction: column;
            overflow-y: scroll;
            padding: 18px 28px 16px 20px; /* added 8px to right padding */
            width: calc(100% + 8px);
            box-sizing: border-box;
            gap: 14px;
        }
CSS;
    if (preg_match($pattern, $c)) {
        $c = preg_replace($pattern, $newCss, $c);
        file_put_contents($alumniFile, $c);
        echo "Updated alumni/index.blade.php\n";
    }
}

// Update admin/index.blade.php
$adminFile = 'resources/views/admin/index.blade.php';
if (file_exists($adminFile)) {
    $c = file_get_contents($adminFile);
    
    // Update .table-scroll-container
    $pattern1 = '/\.table-scroll-container\s*\{[^\}]*overflow\s*:\s*auto;[^\}]*\}/is';
    $newCss1 = <<<CSS
.table-scroll-container {
            flex: 1;
            overflow-y: scroll;
            position: relative;
            width: calc(100% + 8px);
            padding-right: 8px;
            box-sizing: border-box;
        }
CSS;
    if (preg_match($pattern1, $c)) {
        $c = preg_replace($pattern1, $newCss1, $c);
    }
    
    // Update .card-list-container
    $pattern2 = '/\.card-list-container\s*\{[^\}]*overflow-y\s*:\s*auto;[^\}]*\}/is';
    $newCss2 = <<<CSS
.card-list-container { 
            display: flex; 
            flex-direction: column; 
            gap: 12px; 
            overflow-y: scroll; 
            padding-bottom: 80px; 
            flex: 1; 
            margin-top: 8px; 
            width: calc(100% + 8px);
            padding-right: 8px;
            box-sizing: border-box;
        }
CSS;
    if (preg_match($pattern2, $c)) {
        $c = preg_replace($pattern2, $newCss2, $c);
    }
    
    file_put_contents($adminFile, $c);
    echo "Updated admin/index.blade.php\n";
}
?>
