<?php
$file = 'resources/views/auth/login.blade.php';

if (file_exists($file)) {
    $c = file_get_contents($file);
    
    $oldCss = <<<CSS
            .branding-side {
                display: none; /* Hide branding panel on mobile for cleaner login flow */
            }
        }
CSS;

    $newCss = <<<CSS
            .branding-side {
                display: none; /* Hide branding panel on mobile for cleaner login flow */
            }

            .guide-popover {
                position: fixed;
                bottom: 0;
                left: 0;
                right: 0;
                width: 100%;
                height: auto;
                max-height: 80vh;
                border-radius: 20px 20px 0 0;
                padding: 1.75rem 1.5rem;
                z-index: 2000;
                overflow-y: auto;
            }

            .btn-panduan-trigger {
                position: fixed;
                bottom: 1.5rem;
                left: 50%;
                transform: translateX(-50%);
                z-index: 1999;
                white-space: nowrap;
            }
        }
CSS;

    // Normalizing newlines to avoid CRLF mismatch on Windows
    $c = str_replace("\r\n", "\n", $c);
    $oldCss = str_replace("\r\n", "\n", $oldCss);
    
    if (strpos($c, $oldCss) !== false) {
        $c = str_replace($oldCss, $newCss, $c);
        file_put_contents($file, $c);
        echo "Mobile CSS for guide popover added.\n";
    } else {
        echo "Error: Target CSS not found. Please check exact spacing.\n";
    }
}
?>
