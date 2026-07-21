<?php
$content = file_get_contents('resources/views/admin/index.blade.php');
$content = str_replace('<input type="password" name="password" id="inputPassword"', '<input type="text" name="password" id="inputPassword"', $content);
file_put_contents('resources/views/admin/index.blade.php', $content);
echo "Password type changed in admin.";
?>
