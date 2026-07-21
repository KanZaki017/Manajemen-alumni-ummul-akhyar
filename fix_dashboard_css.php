<?php
$file = 'resources/views/dashboard.blade.php';

if (file_exists($file)) {
    $c = file_get_contents($file);
    
    // 1. Update flex properties for both sections
    $oldCss = <<<CSS
        .bar-chart-section {
            flex: 0 0 65%;
            padding-right: 2rem;
            border-right: 1px solid #eee;
        }

        .summary-section {
            flex: 0 0 35%;
            padding-left: 2rem;
        }
CSS;
    $newCss = <<<CSS
        .bar-chart-section {
            flex: 1 1 65%;
            min-width: 0;
            padding-right: 2rem;
            border-right: 1px solid #eee;
        }

        .summary-section {
            flex: 1 1 35%;
            min-width: 0;
            padding-left: 2rem;
        }
CSS;
    $c = str_replace($oldCss, $newCss, $c);
    
    // 2. Insert new breakpoint before @media (max-width: 768px)
    $media768 = "@media (max-width: 768px) {";
    $media1100 = <<<CSS
        @media (max-width: 1100px) {
            .bottom-card {
                flex-direction: column;
            }
            .bar-chart-section {
                flex: 1;
                padding-right: 0;
                border-right: none;
                border-bottom: 1px solid #eee;
                padding-bottom: 1.5rem;
                margin-bottom: 24px;
            }
            .summary-section {
                flex: 1;
                padding-left: 0;
            }
        }

        @media (max-width: 768px) {
CSS;
    $c = str_replace($media768, $media1100, $c);
    
    file_put_contents($file, $c);
}
echo "CSS modified.\n";
?>
