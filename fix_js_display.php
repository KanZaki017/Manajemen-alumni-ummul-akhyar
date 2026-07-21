<?php
$file = 'resources/views/admin/index.blade.php';
if (file_exists($file)) {
    $c = file_get_contents($file);
    
    // Replace the style assignments
    $pattern = '/card\.style\.display\s*=\s*\'\'\s*;/';
    $c = preg_replace($pattern, "card.style.setProperty('display', 'flex', 'important');", $c);
    
    $pattern2 = '/card\.style\.display\s*=\s*\'none\'\s*;/';
    $c = preg_replace($pattern2, "card.style.setProperty('display', 'none', 'important');", $c);
    
    file_put_contents($file, $c);
    echo "Fixed JS display logic in admin/index.blade.php\n";
}
?>
