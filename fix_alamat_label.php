<?php
$file = 'resources/views/alumni/index.blade.php';
$html = file_get_contents($file);
$html = str_replace('<label>Alamat Siswa</label>', '<label>Alamat</label>', $html);
file_put_contents($file, $html);
echo "Alamat Siswa updated\n";
?>
