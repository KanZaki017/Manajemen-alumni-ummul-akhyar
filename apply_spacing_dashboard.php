<?php
$dashboard = 'resources/views/dashboard.blade.php';
$c = file_get_contents($dashboard);

$c = str_replace('padding: 30px 24px 24px;', 'padding: 32px 24px 24px;', $c);
$c = str_replace('padding: 2rem;', 'padding: 32px;', $c);
$c = str_replace('padding: 1.5rem;', 'padding: 24px;', $c);
$c = str_replace('margin: 1rem 0;', 'margin: 16px 0;', $c);
$c = str_replace('padding: 0.75rem 0;', 'padding: 12px 0;', $c);
$c = str_replace('padding: 2rem 0 !important;', 'padding: 32px 0 !important;', $c);
$c = str_replace('padding: 0.8rem 0;', 'padding: 16px 0;', $c); // 0.8rem is roughly 12.8px, 16px is better for spacing
$c = str_replace('padding: 1rem 1.5rem;', 'padding: 16px 24px;', $c);
$c = str_replace('padding: 1.5rem 1rem;', 'padding: 24px 16px;', $c);
$c = str_replace('margin-left: -1rem;', 'margin-left: -16px;', $c);
$c = str_replace('margin-right: -1rem;', 'margin-right: -16px;', $c);
$c = str_replace('padding-bottom: 1rem;', 'padding-bottom: 16px;', $c);
$c = str_replace('gap: 1.5rem;', 'gap: 24px;', $c);
$c = str_replace('gap: 1rem;', 'gap: 16px;', $c);
$c = str_replace('margin-top: 1.5rem;', 'margin-top: 24px;', $c);
$c = str_replace('margin-bottom: 1.5rem;', 'margin-bottom: 24px;', $c);

file_put_contents($dashboard, $c);
echo "Dashboard spacing applied.\n";
?>
