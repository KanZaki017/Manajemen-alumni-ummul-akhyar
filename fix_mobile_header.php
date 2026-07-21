<?php
$file = 'resources/views/layouts/partials/top-header.blade.php';
$html = file_get_contents($file);

// Remove logo from mobile header
$logoHtml = '    <div class="header-logo">
        <img src="{{ asset(\'images/Logo UA Revisi.png\') }}" 
            alt="Logo Ummul Akhyar" 
            style="width:32px; height:32px; object-fit:contain;">
    </div>';
$html = str_replace($logoHtml, '', $html);

// Add max-width and margin-left to mobile-search-wrap
$oldSearchWrap = '.mobile-search-wrap {
    flex: 1;
    display: none;
    min-width: 0;
}';
$newSearchWrap = '.mobile-search-wrap {
    flex: 1;
    display: none;
    min-width: 0;
    max-width: 280px;
    margin-left: auto;
}';
$html = str_replace($oldSearchWrap, $newSearchWrap, $html);

file_put_contents($file, $html);
echo "Header updated\n";
?>
