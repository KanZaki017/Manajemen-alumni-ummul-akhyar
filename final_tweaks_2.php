<?php
$content = file_get_contents('resources/views/alumni/index.blade.php');

// 1. FIX MODAL FOOTER BUTTONS
$oldModalCss = <<<CSS
        .btn-modal-action {
            padding: 10px 20px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            border: none;
            transition: all 0.2s;
        }

        .btn-secondary-action {
            background: #e2e8f0;
            color: #475569;
        }
CSS;

$newModalCss = <<<CSS
        .alumni-modal-footer .btn-modal-action {
            flex: 1;
            justify-content: center;
        }
        
        .btn-modal-action {
            padding: 10px 20px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            border: none;
            transition: all 0.2s;
        }

        .btn-secondary-action {
            background: transparent;
            color: #334155;
            border: 1px solid rgba(0,0,0,0.2);
        }
CSS;
$content = str_replace($oldModalCss, $newModalCss, $content);


// 2. FIX TABLE-OUTER VERTICAL BOX
$oldTableOuterCss = <<<CSS
        .table-outer {
            flex: 1;
            display: flex;
            flex-direction: column;
            background: #fff;
            border-radius: 10px;
            /* FIX: use 'clip' not 'hidden' so sticky works but dropdowns from filter-bar (above) still show */
            overflow: hidden;
            min-height: 0;
            box-shadow: 0 2px 12px rgba(0,0,0,0.08);
            position: relative;
            z-index: 1; /* lower than filter-bar */
            animation: filterFadeIn 300ms ease 300ms both;
        }
CSS;

$newTableOuterCss = <<<CSS
        .table-outer {
            flex: 1;
            display: flex;
            flex-direction: column;
            background: transparent;
            /* FIX: use 'clip' not 'hidden' so sticky works but dropdowns from filter-bar (above) still show */
            overflow: hidden;
            min-height: 0;
            position: relative;
            z-index: 1; /* lower than filter-bar */
            animation: filterFadeIn 300ms ease 300ms both;
        }
CSS;
$content = str_replace($oldTableOuterCss, $newTableOuterCss, $content);

file_put_contents('resources/views/alumni/index.blade.php', $content);
echo "Final tweaks applied.";
?>
