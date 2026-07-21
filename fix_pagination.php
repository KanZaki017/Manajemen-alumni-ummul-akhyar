<?php
$content = file_get_contents('resources/views/alumni/index.blade.php');

$oldPaginationStart = '        /* ===== PAGINATION ===== */';
$oldPaginationEnd = '        /* ===== ALUMNI FORM MODAL ===== */';

// Use a regex to replace everything between these two markers
$pattern = '/' . preg_quote($oldPaginationStart, '/') . '[\s\S]*?' . preg_quote($oldPaginationEnd, '/') . '/';

$newPagination = <<<CSS
        /* ===== PAGINATION ===== */
        .pagination-bar {
            background: transparent;
            border: none;
            padding: 16px 20px 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            gap: 10px;
            flex-wrap: wrap;
        }

        .pagination-bar .page-item {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            border: 1px solid #cbd5e1;
            background: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13.5px;
            font-weight: 700;
            color: #475569;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.2s ease;
            box-shadow: 0 2px 4px rgba(0,0,0,0.02);
        }

        .pagination-bar .page-item:hover,
        .pagination-bar .page-item.active {
            background: #dc3545;
            color: #fff;
            border-color: #dc3545;
            box-shadow: 0 4px 12px rgba(220, 53, 69, 0.35);
            transform: translateY(-2px);
        }

        .pagination-bar .page-arrow {
            background: #fff;
            border: 1px solid #cbd5e1;
            color: #475569;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.2s ease;
            box-shadow: 0 2px 4px rgba(0,0,0,0.02);
        }

        .pagination-bar .page-arrow:hover { 
            background: #f1f5f9; 
            color: #1e293b;
        }
        .pagination-bar .page-arrow.disabled { 
            opacity: 0.5; 
            pointer-events: none; 
            background: transparent;
            border-color: #e2e8f0;
        }

        /* ===== ALUMNI FORM MODAL ===== */
CSS;

$content = preg_replace($pattern, $newPagination, $content);

file_put_contents('resources/views/alumni/index.blade.php', $content);
echo "Pagination replaced successfully.";
?>
