<?php
$filterContent = file_get_contents('resources/views/layouts/partials/filter-bar.blade.php');

// Extract the Export Dropdown
preg_match('/(@if\(Auth::user\(\)->isAdmin\(\)\)\s*<div class="dropdown-wrap" id="dropExportWrap">[\s\S]*?<\/div>\s*@endif)/', $filterContent, $matches);
if (count($matches) > 0) {
    $exportHTML = $matches[1];
    
    // Remove it from current location (filter-right)
    $filterContent = str_replace($exportHTML, '', $filterContent);
    
    // Insert it into filter-left
    $filterContent = preg_replace('/(<div class="filter-left">)/', "$1\n" . $exportHTML, $filterContent);
    
    file_put_contents('resources/views/layouts/partials/filter-bar.blade.php', $filterContent);
    echo "Moved Export Dropdown to filter-left.\n";
} else {
    echo "Could not find Export Dropdown.\n";
}
?>
