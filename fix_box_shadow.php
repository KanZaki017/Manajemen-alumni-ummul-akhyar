<?php
$alumni = 'resources/views/alumni/index.blade.php';
$c = file_get_contents($alumni);

$c = preg_replace('/(\.btn-floating-hapus\s*\{[^}]*?box-shadow:[^;]*?)rgba\(\s*9\s*,\s*30\s*,\s*153\s*,\s*0\.4\s*\)/is', '$1rgba(183, 28, 28, 0.4)', $c);

file_put_contents($alumni, $c);
echo "Box-shadow fixed.\n";
?>
