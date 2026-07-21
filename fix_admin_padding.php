<?php
$file = 'resources/views/admin/index.blade.php';
$c = file_get_contents($file);
$c = preg_replace('/\.content-area\s*\{\s*padding:\s*18px 20px 16px;\s*\}/', ".content-area {\n    padding: 24px;\n}", $c);
file_put_contents($file, $c);
echo "Fixed admin padding\n";
?>
