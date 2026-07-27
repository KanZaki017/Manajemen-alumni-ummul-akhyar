<?php
$file = 'resources/views/auth/login.blade.php';
$html = file_get_contents($file);

$oldCss = <<<EOT
        .form-control-custom {
            background-color: transparent !important;
            border: none !important;
            border-bottom: 2px solid #E2E8F0 !important;
            border-radius: 0 !important;
            padding: 0.75rem 0 !important;
            font-size: 1rem !important;
            color: #2D3748 !important;
            box-shadow: none !important;
            transition: border-color 0.25s ease !important;
            width: 100%;
        }

        .form-control-custom:focus {
            background-color: transparent !important;
            outline: none !important;
            box-shadow: none !important;
            border-bottom: 2px solid var(--gradient-end) !important;
        }

        /* Error States */
        .form-control-custom.is-invalid {
            border-bottom: 2px solid #E53E3E !important;
            box-shadow: none !important;
        }
EOT;

$newCss = <<<EOT
        .form-control-custom {
            background-color: #f8fafc !important;
            border: 1.5px solid #e2e8f0 !important;
            border-radius: 12px !important;
            padding: 14px 20px !important;
            font-size: 1rem !important;
            color: #2D3748 !important;
            width: 100%;
            transition: border-color 0.2s ease, box-shadow 0.2s ease !important;
        }

        .form-control-custom:focus {
            background-color: #ffffff !important;
            outline: none !important;
            border-color: #091e99 !important;
            box-shadow: 0 0 0 3px rgba(9, 30, 153, 0.15) !important;
        }

        /* Error States */
        .form-control-custom.is-invalid {
            border-color: #E53E3E !important;
        }
EOT;

$html = str_replace($oldCss, $newCss, $html);
file_put_contents($file, $html);
echo "CSS Updated\n";
?>
