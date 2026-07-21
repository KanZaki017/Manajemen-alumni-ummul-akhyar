<?php
$content = file_get_contents('resources/views/layouts/app.blade.php');

$content = preg_replace(
    '/--primary-gradient: linear-gradient\(135deg, #4f46e5 0%, #7c3aed 100%\);/',
    '--primary-gradient: linear-gradient(135deg, #B71C1C 0%, #8B1515 100%);',
    $content
);

$content = preg_replace(
    '/rgba\(124, 58, 237, 0\.25\)/',
    'rgba(183, 28, 28, 0.25)',
    $content
);

$content = preg_replace(
    '/rgba\(124, 58, 237, 0\.35\)/',
    'rgba(183, 28, 28, 0.35)',
    $content
);

file_put_contents('resources/views/layouts/app.blade.php', $content);
echo "Primary gradient updated to red.\n";
?>
