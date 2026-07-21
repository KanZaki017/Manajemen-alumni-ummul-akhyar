<?php
$file = 'resources/views/layouts/app.blade.php';

if (file_exists($file)) {
    $c = file_get_contents($file);
    
    // Fix scrollbar CSS to be extremely robust
    $oldCss = <<<CSS
        /* Auto-hide Scrollbar for all elements */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }
        ::-webkit-scrollbar-track {
            background: transparent;
        }
        ::-webkit-scrollbar-thumb {
            background-color: transparent;
            border-radius: 10px;
        }
        body.is-scrolling ::-webkit-scrollbar-thumb,
        ::-webkit-scrollbar-thumb:hover {
            background-color: rgba(183, 28, 28, 0.5);
        }
        body.is-scrolling ::-webkit-scrollbar-thumb:hover {
            background-color: rgba(183, 28, 28, 0.8);
        }
CSS;
    $newCss = <<<CSS
        /* Auto-hide Scrollbar for all elements */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }
        ::-webkit-scrollbar-track {
            background: transparent !important;
        }
        ::-webkit-scrollbar-thumb {
            background-color: rgba(183, 28, 28, 0) !important;
            border-radius: 10px;
        }
        body.is-scrolling ::-webkit-scrollbar-thumb,
        ::-webkit-scrollbar-thumb:hover {
            background-color: rgba(183, 28, 28, 0.5) !important;
        }
        body.is-scrolling ::-webkit-scrollbar-thumb:active,
        ::-webkit-scrollbar-thumb:active {
            background-color: rgba(183, 28, 28, 0.8) !important;
        }
CSS;
    $c = str_replace($oldCss, $newCss, $c);
    
    // Also, look for page transition animations to shorten
    // The main content might have an animation? Let's check.
    
    file_put_contents($file, $c);
}
echo "Scrollbar logic updated with !important.\n";
?>
