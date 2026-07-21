<?php
$alumni = 'resources/views/alumni/index.blade.php';
$c = file_get_contents($alumni);

$c = str_replace('background:#B71C1C; border:none; color:white;', 'background:#D4AF37; border:none; color:#000;', $c);
$c = str_replace('background: #B71C1C; border: none; color: white;', 'background: #D4AF37; border: none; color: #000;', $c);
$c = str_replace('background:#B71C1C; color:white;', 'background:#D4AF37; color:#000;', $c);

file_put_contents($alumni, $c);
echo "Button text color replaced.\n";
?>
