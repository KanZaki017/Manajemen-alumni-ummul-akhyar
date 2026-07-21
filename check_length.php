<?php
$html = file_get_contents('resources/views/alumni/index.blade.php');
if (preg_match('/<div class="content-area">(.*?)<\/div><!-- \/content-area -->/is', $html, $matches)) {
    echo "content-area length: " . strlen($matches[1]) . "\n";
}
?>
