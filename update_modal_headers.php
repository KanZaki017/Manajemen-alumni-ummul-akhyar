<?php
$files = [
    'resources/views/alumni/index.blade.php',
    'resources/views/admin/index.blade.php'
];

foreach ($files as $file) {
    if (!file_exists($file)) continue;
    $content = file_get_contents($file);

    // Replace background
    $content = str_replace("background: #C8E1F1;", "background: #8A97CC;", $content);
    // Replace border
    $content = str_replace("border: 2px solid #C8E1F1;", "border: 2px solid #8A97CC;", $content);

    // Make text colors readable
    $content = str_replace("color: #03105B;", "color: #ffffff;", $content);
    $content = str_replace("background: #f0f0f0;", "background: rgba(255, 255, 255, 0.2);", $content);

    file_put_contents($file, $content);
}

echo "Modal headers updated to Navy pastel with white text.\n";
?>
