<?php
$html = file_get_contents('resources/views/alumni/index.blade.php');
if (preg_match_all('/<style>(.*?)<\/style>/is', $html, $matches)) {
    foreach($matches[1] as $i => $css) {
        file_put_contents("alumni_style_$i.css", $css);
    }
}
?>
