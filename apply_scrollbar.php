<?php
$files = [
    'resources/views/dashboard.blade.php',
    'resources/views/alumni/index.blade.php',
    'resources/views/admin/index.blade.php'
];

$cssString = <<<CSS

    /* Auto-hide Scrollbar untuk seluruh halaman */
    ::-webkit-scrollbar {
        width: 8px;
        height: 8px;
    }
    ::-webkit-scrollbar-track {
        background: transparent !important;
    }
    ::-webkit-scrollbar-thumb {
        background-color: rgba(0, 0, 0, 0) !important;
        border-radius: 10px;
    }
    body.is-scrolling ::-webkit-scrollbar-thumb,
    ::-webkit-scrollbar-thumb:hover {
        background-color: rgba(0, 0, 0, 0.25) !important;
    }
    body.is-scrolling ::-webkit-scrollbar-thumb:active,
    ::-webkit-scrollbar-thumb:active {
        background-color: rgba(0, 0, 0, 0.4) !important;
    }
</style>
CSS;

$jsString = <<<JS

    <script>
        // Global Auto-hide scrollbar logic
        let globalScrollTimeout;
        document.addEventListener('scroll', function ( event ) {
            clearTimeout(globalScrollTimeout);
            document.body.classList.add('is-scrolling');
            globalScrollTimeout = setTimeout(function() {
                document.body.classList.remove('is-scrolling');
            }, 800);
        }, true);
    </script>
</body>
JS;

foreach ($files as $file) {
    if (file_exists($file)) {
        $c = file_get_contents($file);
        
        // Ensure not duplicating
        if (strpos($c, 'body.is-scrolling ::-webkit-scrollbar-thumb') === false) {
            // Replace the LAST </style> tag in the <head> to inject CSS
            // Or just append it right before </head> if </style> isn't easy to reliably target,
            // but </style> is standard. Let's use preg_replace for the last </style>
            $c = preg_replace('/<\/style>(?!.*<\/style>)/is', $cssString, $c, 1);
        }
        
        if (strpos($c, 'globalScrollTimeout') === false) {
            // Append right before </body>
            $c = str_replace('</body>', $jsString, $c);
        }
        
        file_put_contents($file, $c);
        echo "Updated \$file\n";
    } else {
        echo "Missing \$file\n";
    }
}
?>
