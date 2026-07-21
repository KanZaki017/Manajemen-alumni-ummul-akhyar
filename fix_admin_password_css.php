<?php
$file = 'resources/views/admin/index.blade.php';
if (file_exists($file)) {
    $c = file_get_contents($file);
    $c = str_replace(
        "padding:0; line-height:1; z-index:10;\">",
        "padding:0; line-height:1; z-index:10; display:flex; align-items:center; justify-content:center; width:24px; height:24px;\">",
        $c
    );
    file_put_contents($file, $c);
}
echo "CSS tweaked.\n";
?>
