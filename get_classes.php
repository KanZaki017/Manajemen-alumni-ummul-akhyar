<?php
$html = file_get_contents('resources/views/alumni/index.blade.php');
if (preg_match('/<div class="content-area">(.*?)<\/div><!-- \/content-area -->/is', $html, $matches)) {
    $content = $matches[1];
    preg_match_all('/<div\s+class="([^"]+)"[^>]*>/is', $content, $divs);
    foreach($divs[1] as $d) {
        echo $d . "\n";
    }
}
?>
