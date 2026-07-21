<?php
$file = 'resources/views/dashboard.blade.php';

if (file_exists($file)) {
    $c = file_get_contents($file);
    
    $oldCss = <<<CSS
        .custom-table th {
            font-size: 0.85rem;
            font-weight: 700;
            color: #000;
            padding-bottom: 16px;
            border-bottom: 1px solid #eee;
            text-align: left;
        }

        .custom-table td {
            padding: 12px 0;
            font-size: 0.9rem;
            color: #333;
            border-bottom: 1px solid #f8f9fa;
        }
CSS;
    $newCss = <<<CSS
        .custom-table th {
            font-size: 0.85rem;
            font-weight: 700;
            color: #000;
            padding-bottom: 16px;
            border-bottom: 1px solid #eee;
            text-align: center;
        }

        .custom-table td {
            padding: 12px 0;
            font-size: 0.9rem;
            color: #333;
            border-bottom: 1px solid #f8f9fa;
            text-align: center;
        }
CSS;
    $c = str_replace($oldCss, $newCss, $c);
    file_put_contents($file, $c);
}
echo "CSS modified.\n";
?>
