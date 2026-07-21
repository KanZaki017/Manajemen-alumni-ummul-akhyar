<?php
$content = file_get_contents('resources/views/layouts/partials/top-header.blade.php');
$content = str_replace('@if(Auth::user()->foto_profil ?? false)', '@if(!empty(Auth::user()->foto_profil))', $content);
file_put_contents('resources/views/layouts/partials/top-header.blade.php', $content);
echo "Top header fixed.";
?>
