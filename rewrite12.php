<?php
$content = file_get_contents('resources/views/alumni/index.blade.php');

$css_pattern = '/@media \(max-width: 768px\) \{[\s\S]*?\}\s*\}/m';

$new_css = <<<'CSS'
@media (max-width: 768px) {
            .alumni-card {
                display: flex;
                flex-direction: column;
                gap: 16px;
                padding: 16px;
            }
            .card-top-row {
                display: grid;
                grid-template-columns: 60px 1fr;
                gap: 16px;
                width: 100%;
            }
            .card-avatar-new {
                grid-column: 1 / 2;
                grid-row: 1 / 2;
                width: 60px;
                height: 60px;
                font-size: 24px;
            }
            .card-zone-2 {
                grid-column: 2 / 3;
                grid-row: 1 / 2;
            }
            .card-zone-3 {
                grid-column: 1 / 3;
                width: 100%;
            }
            .card-zone-4 {
                display: flex;
                flex-direction: row;
                width: 100%;
                justify-content: flex-end;
                border-top: 1px solid #eee;
                padding-top: 12px;
                gap: 8px;
            }
            .btn-card-action {
                padding: 8px 16px;
                width: auto;
            }
        }
CSS;

if (preg_match($css_pattern, $content)) {
    $content = preg_replace($css_pattern, $new_css, $content);
} else {
    echo "CSS pattern not found!\n";
}

file_put_contents('resources/views/alumni/index.blade.php', $content);
echo "Mobile CSS tweaked.";
?>
