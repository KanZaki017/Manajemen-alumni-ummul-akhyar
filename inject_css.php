<?php
$alumniCss = file_get_contents('resources/views/alumni/index.blade.php');
$adminCss = file_get_contents('resources/views/admin/index.blade.php');

// Extract .photo-square css
preg_match('/\.photo-square \{[\s\S]*?\.btn-hapus-foto:hover \{[\s\S]*?\}/', $alumniCss, $matches);
$photoSquareCss = $matches[0] ?? '';

if (!empty($photoSquareCss) && strpos($adminCss, '.photo-square') === false) {
    // Inject it before closing style
    $adminCss = str_replace('</style>', "\n" . $photoSquareCss . "\n</style>", $adminCss);
    file_put_contents('resources/views/admin/index.blade.php', $adminCss);
    echo "CSS injected.";
} else {
    echo "CSS already exists or not found.";
}
?>
