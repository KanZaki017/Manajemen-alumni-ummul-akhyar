<?php
$file = 'resources/views/layouts/partials/top-header.blade.php';
$html = file_get_contents($file);

$oldSearchWrap = '.mobile-search-wrap {
    flex: 1;
    display: none;
    min-width: 0;
    max-width: 280px;
    margin-left: auto;
}';
$newSearchWrap = '.mobile-search-wrap {
    flex: 1;
    display: none;
    min-width: 0;
    max-width: 350px;
    margin-left: auto;
}';
$html = str_replace($oldSearchWrap, $newSearchWrap, $html);

// shrink search input font size on mobile just in case
$oldMedia = '@media (max-width: 768px) {
    .mobile-header { display: flex; }
    .top-header { display: none; }
    .mobile-search-wrap { display: block !important; }
}';
$newMedia = '@media (max-width: 768px) {
    .mobile-header { display: flex; }
    .top-header { display: none; }
    .mobile-search-wrap { display: block !important; }
    .search-input { font-size: 12px; padding: 8px 14px; }
}';
$html = str_replace($oldMedia, $newMedia, $html);

file_put_contents($file, $html);
echo "Adjusted search bar\n";
?>
