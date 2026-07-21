<?php
$content = file_get_contents('resources/views/dashboard.blade.php');
$content = preg_replace('/<div class="header-logo-container">[\s\S]*?<\/div>\s*<\/header>/m', '</header>', $content);
file_put_contents('resources/views/dashboard.blade.php', $content);

$content = file_get_contents('resources/views/layouts/partials/top-header.blade.php');
$content = preg_replace('/<div class="header-logo-container">[\s\S]*?<\/div>\s*<div class="header-logo-text">[\s\S]*?<\/div>/m', '', $content);
$content = preg_replace('/<div class="header-logo">\s*<\/div>/m', '', $content);
file_put_contents('resources/views/layouts/partials/top-header.blade.php', $content);
echo "Top-bar logos removed.\n";
?>
