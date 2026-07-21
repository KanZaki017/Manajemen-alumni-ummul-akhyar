<?php
$file = 'resources/views/dashboard.blade.php';
$content = file_get_contents($file);

// 1. Remove opacity: 0 from .dashboard-card
$content = preg_replace('/(\.dashboard-card\s*\{[^}]*?)(\s*opacity:\s*0;)([^}]*?\})/', '$1$3', $content);

// 2. Update fadeUp
$oldFadeUp = <<<CSS
        @keyframes fadeUp {
            from { transform: translateY(30px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
CSS;

$newFadeUp = <<<CSS
        @keyframes fadeUp {
            from { transform: translateY(15px); }
            to { transform: translateY(0); }
        }
CSS;
$content = str_replace($oldFadeUp, $newFadeUp, $content);

// 3. Update fadeUpMobile
$oldFadeUpMobile = <<<CSS
        @keyframes fadeUpMobile {
            from { transform: translateY(15px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
CSS;

$newFadeUpMobile = <<<CSS
        @keyframes fadeUpMobile {
            from { transform: translateY(10px); }
            to { transform: translateY(0); }
        }
CSS;
$content = str_replace($oldFadeUpMobile, $newFadeUpMobile, $content);

// 4. Remove opacity: 0; from .mobile-delay-*
for ($i = 0; $i <= 4; $i++) {
    $content = str_replace(
        ".mobile-delay-{$i} { animation: fadeUpMobile 0.5s ease-out forwards; animation-delay: 0.{$i}s; opacity: 0; }",
        ".mobile-delay-{$i} { animation: fadeUpMobile 0.5s ease-out forwards; animation-delay: 0.{$i}s; }",
        $content
    );
    // Handle the 0s case
    if ($i === 0) {
        $content = str_replace(
            ".mobile-delay-0 { animation: fadeUpMobile 0.5s ease-out forwards; animation-delay: 0s; opacity: 0; }",
            ".mobile-delay-0 { animation: fadeUpMobile 0.5s ease-out forwards; animation-delay: 0s; }",
            $content
        );
    }
}

file_put_contents($file, $content);
echo "Opacity removed successfully.\n";
?>
