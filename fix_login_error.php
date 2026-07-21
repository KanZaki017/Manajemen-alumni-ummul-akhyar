<?php
$file = 'resources/views/auth/login.blade.php';
$c = file_get_contents($file);
$errorBlock = "\n                @if (session('error'))\n                    <div class=\"alert alert-danger border-0 rounded-4 p-3 mb-4 shadow-sm\" role=\"alert\" style=\"background-color: #FFF5F5; color: #C53030;\">\n                        <p class=\"mb-0 small fw-semibold\"><i class=\"bi bi-exclamation-circle-fill me-2\"></i>{{ session('error') }}</p>\n                    </div>\n                @endif\n";
$c = preg_replace('/@if\s*\(\s*session\(\'success\'\)\s*\)/', $errorBlock . "$0", $c);
file_put_contents($file, $c);
echo "Added session error block\n";
?>
