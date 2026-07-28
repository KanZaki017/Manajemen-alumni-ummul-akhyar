<?php
$file = 'resources/views/auth/login.blade.php';
$html = file_get_contents($file);

$oldCss = <<<EOT
        .form-control-custom {
            background-color: #f8fafc !important;
            border: none !important;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08) !important;
            border-radius: 12px !important;
            padding: 14px 20px !important;
            font-size: 1rem !important;
            color: #2D3748 !important;
            width: 100%;
            transition: box-shadow 0.2s ease !important;
        }

        .form-control-custom:focus {
            background-color: #ffffff !important;
            outline: none !important;
            border: none !important;
            box-shadow: 0 4px 12px rgba(9, 30, 153, 0.15) !important;
        }
EOT;

$newCss = <<<EOT
        .form-control-custom {
            background-color: #f8fafc !important;
            border: 1.5px solid transparent !important;
            box-shadow: 0 4px 12px rgba(9, 30, 153, 0.15) !important;
            border-radius: 12px !important;
            padding: 14px 20px !important;
            font-size: 1rem !important;
            color: #2D3748 !important;
            width: 100%;
            transition: border-color 0.2s ease, background-color 0.2s ease !important;
        }

        .form-control-custom:focus {
            background-color: #ffffff !important;
            outline: none !important;
            border: 1.5px solid #091e99 !important;
            box-shadow: 0 4px 12px rgba(9, 30, 153, 0.15) !important;
        }
EOT;

$html = str_replace($oldCss, $newCss, $html);
file_put_contents($file, $html);
echo "CSS Updated\n";
?>
