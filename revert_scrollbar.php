<?php
// Function to clean up the scrollbar CSS and JS
function cleanScrollbarAssets($c) {
    // Remove the CSS block we added
    $cssPattern = '/\/\* Auto-hide Scrollbar untuk seluruh halaman \*\/.*?<\/style>/is';
    $c = preg_replace($cssPattern, '</style>', $c);
    
    // Remove the JS block we added
    $jsPattern = '/<script>\s*\/\*? Global Auto-hide scrollbar logic.*?(?=\s*<\/body>)/is';
    // Wait, the exact JS block starts with <script>\s*// Global Auto-hide scrollbar logic... and ends with </script>\s*</body>
    $jsPattern2 = '/<script>\s*\/\/\s*Global Auto-hide scrollbar logic.*?<\/script>\s*(?=<\/body>)/is';
    $c = preg_replace($jsPattern2, '', $c);
    
    return $c;
}

// 1. Revert dashboard.blade.php
$file = 'resources/views/dashboard.blade.php';
if (file_exists($file)) {
    $c = file_get_contents($file);
    
    $c = cleanScrollbarAssets($c);
    
    // Revert .main-content
    $mainContentPattern = '/\.main-content\s*\{[^\}]*overflow-y\s*:\s*scroll;[^\}]*\}/is';
    $mainContentOriginal = <<<CSS
.main-content {
        flex: 1;
        display: flex;
        flex-direction: column;
        min-height: 100vh;
        overflow-y: auto;
    }
CSS;
    $c = preg_replace($mainContentPattern, $mainContentOriginal, $c);
    
    // Revert desktop .content-area padding
    $c = preg_replace('/(\.content-area\s*\{\s*)padding:\s*32px 40px 32px 32px;/is', '$1padding: 32px;', $c);
    
    // Revert mobile .content-area padding
    $c = preg_replace('/(\.content-area\s*\{\s*)padding:\s*24px 24px 24px 16px;/is', '$1padding: 24px 16px;', $c);
    
    file_put_contents($file, $c);
    echo "Reverted dashboard.blade.php\n";
}

// 2. Revert alumni/index.blade.php
$file = 'resources/views/alumni/index.blade.php';
if (file_exists($file)) {
    $c = file_get_contents($file);
    
    $c = cleanScrollbarAssets($c);
    
    // Revert .content-area padding and overflow
    $contentAreaPattern = '/\.content-area\s*\{[^\}]*overflow-y\s*:\s*scroll;[^\}]*padding:\s*18px 28px 16px 20px;[^\}]*\}/is';
    $contentAreaOriginal = <<<CSS
.content-area {
            flex: 1;
            display: flex;
            flex-direction: column;
            overflow-y: auto;
            padding: 18px 20px 16px;
            gap: 14px;
        }
CSS;
    $c = preg_replace($contentAreaPattern, $contentAreaOriginal, $c);
    
    file_put_contents($file, $c);
    echo "Reverted alumni/index.blade.php\n";
}

// 3. Revert admin/index.blade.php
$file = 'resources/views/admin/index.blade.php';
if (file_exists($file)) {
    $c = file_get_contents($file);
    
    $c = cleanScrollbarAssets($c);
    
    // Revert .table-scroll-container
    $tableScrollPattern = '/\.table-scroll-container\s*\{[^\}]*overflow-y\s*:\s*scroll;[^\}]*padding-right:\s*8px;[^\}]*\}/is';
    $tableScrollOriginal = <<<CSS
.table-scroll-container {
            flex: 1;
            overflow: auto;
            position: relative;
        }
CSS;
    $c = preg_replace($tableScrollPattern, $tableScrollOriginal, $c);
    
    // Revert .card-list-container
    $cardListPattern = '/\.card-list-container\s*\{[^\}]*overflow-y\s*:\s*scroll;[^\}]*padding-right:\s*8px;[^\}]*\}/is';
    $cardListOriginal = <<<CSS
.card-list-container { display: flex; flex-direction: column; gap: 12px; overflow-y: auto; padding-bottom: 80px; flex: 1; margin-top: 8px; }
CSS;
    $c = preg_replace($cardListPattern, $cardListOriginal, $c);
    
    file_put_contents($file, $c);
    echo "Reverted admin/index.blade.php\n";
}
?>
