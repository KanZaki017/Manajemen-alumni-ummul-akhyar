<?php
$content = file_get_contents('resources/views/alumni/index.blade.php');
$content = str_replace('.table-scroll-container, .table-outer { 
            display: contents; 
        }', '', $content);
file_put_contents('resources/views/alumni/index.blade.php', $content);
echo "display contents removed.";
?>
