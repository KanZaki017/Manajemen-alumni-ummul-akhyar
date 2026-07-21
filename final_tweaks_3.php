<?php
$content = file_get_contents('resources/views/alumni/index.blade.php');
$content = str_replace('class="btn-modal-action btn-outline-primary"', 'class="btn-modal-action btn-secondary-action"', $content);
file_put_contents('resources/views/alumni/index.blade.php', $content);
echo "btn-outline-primary replaced.";
?>
