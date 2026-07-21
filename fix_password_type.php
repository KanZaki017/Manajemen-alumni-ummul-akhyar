<?php
$content = file_get_contents('resources/views/alumni/index.blade.php');
$content = str_replace('<input type="password" name="password" id="form_password"', '<input type="text" name="password" id="form_password"', $content);
file_put_contents('resources/views/alumni/index.blade.php', $content);
echo "Password type changed.";
?>
