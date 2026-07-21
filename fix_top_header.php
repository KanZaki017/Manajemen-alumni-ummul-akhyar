<?php
$content = file_get_contents('resources/views/layouts/partials/top-header.blade.php');
$content = str_replace('placeholder="Cari Nama, Angkatan, atau Jenis Kelamin..."', 'placeholder="{{ $searchPlaceholder ?? \'Cari Nama, Angkatan, atau Jenis Kelamin...\' }}"', $content);
file_put_contents('resources/views/layouts/partials/top-header.blade.php', $content);
echo "Top header updated.";
?>
