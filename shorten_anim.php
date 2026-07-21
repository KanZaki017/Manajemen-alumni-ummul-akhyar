<?php
$files = [
    'resources/views/alumni/index.blade.php',
    'resources/views/admin/index.blade.php',
    'resources/views/dashboard.blade.php'
];

foreach ($files as $file) {
    if (file_exists($file)) {
        $c = file_get_contents($file);
        
        // Speed up fadeIn
        $c = str_replace('animation: fadeIn 350ms ease both;', 'animation: fadeIn 200ms ease both;', $c);
        $c = str_replace('animation: fadeIn 0.4s ease-out forwards;', 'animation: fadeIn 200ms ease-out both;', $c);
        
        // Speed up filterFadeIn and its delay
        $c = str_replace('animation: filterFadeIn 300ms ease 300ms both;', 'animation: filterFadeIn 200ms ease 100ms both;', $c);
        $c = str_replace('animation: filterFadeIn 300ms ease 320ms both;', 'animation: filterFadeIn 200ms ease 150ms both;', $c);
        
        // Check for general 0.5s or 0.4s animations
        $c = str_replace('animation: fadeUp 0.4s ease-out both;', 'animation: fadeUp 250ms ease-out both;', $c);
        $c = str_replace('animation: fadeUpMobile 0.4s ease-out both;', 'animation: fadeUpMobile 250ms ease-out both;', $c);
        
        file_put_contents($file, $c);
    }
}

echo "Animations shortened.\n";
?>
