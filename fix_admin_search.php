<?php
$content = file_get_contents('resources/views/admin/index.blade.php');
$search = "@include('layouts.partials.top-header', ['searchRoute' => 'kelola-admin.index', 'pageTitle' => 'Manajemen Admin', 'pageSubtitle' => 'Kelola hak akses administrator sistem alumni Ummul Akhyar.'])";
$replace = "@include('layouts.partials.top-header', ['searchRoute' => 'kelola-admin.index', 'pageTitle' => 'Manajemen Admin', 'pageSubtitle' => 'Kelola hak akses administrator sistem alumni Ummul Akhyar.', 'searchPlaceholder' => 'Cari nama, username...'])";
$content = str_replace($search, $replace, $content);
file_put_contents('resources/views/admin/index.blade.php', $content);
echo "Admin index updated for search placeholder.";
?>
