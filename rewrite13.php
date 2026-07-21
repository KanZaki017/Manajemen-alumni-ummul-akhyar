<?php
$content = file_get_contents('resources/views/alumni/index.blade.php');

$css_pattern = '/\.card-zone-4 \{\s*display: flex;\s*flex-direction: row;\s*width: 100%;\s*justify-content: flex-end;\s*border-top: 1px solid #eee;\s*padding-top: 12px;\s*gap: 8px;\s*\}/';

$new_css = <<<'CSS'
.card-zone-4 {
                display: flex;
                flex-direction: column;
                width: 100%;
                border-top: 1px solid #eee;
                padding-top: 12px;
                gap: 8px;
            }
CSS;

if (preg_match($css_pattern, $content)) {
    $content = preg_replace($css_pattern, $new_css, $content);
} else {
    echo "CSS pattern not found!\n";
}

file_put_contents('resources/views/alumni/index.blade.php', $content);
echo "Mobile buttons stacked vertically.";
?>
