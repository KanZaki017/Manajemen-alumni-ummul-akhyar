<?php
$content = file_get_contents('resources/views/admin/index.blade.php');

$newCss = <<<CSS

        /* === NEW GRID LAYOUT FOR ADMIN === */
        .desktop-cards {
            display: grid !important;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)) !important;
            gap: 24px !important;
            padding: 24px !important;
        }

        .alumni-card {
            background: rgba(255, 255, 255, 0.85) !important;
            backdrop-filter: blur(10px) !important;
            border: 1px solid rgba(255, 255, 255, 0.5) !important;
            border-radius: 16px !important;
            display: flex !important;
            flex-direction: column !important;
            align-items: center !important;
            text-align: center !important;
            padding: 28px 24px !important;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05) !important;
            position: relative !important;
            animation: rowFadeIn 0.3s ease both !important;
            transition: transform 0.25s ease, box-shadow 0.25s ease !important;
            margin-top: 0 !important;
        }
        
        .alumni-card:hover {
            transform: translateY(-5px) !important;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1) !important;
        }
CSS;

$content = str_replace('</style>', $newCss . "\n</style>", $content);
file_put_contents('resources/views/admin/index.blade.php', $content);
echo "CSS overridden successfully.\n";
?>
