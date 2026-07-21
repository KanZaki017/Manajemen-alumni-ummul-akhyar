<?php
$html = file_get_contents('resources/views/alumni/index.blade.php');
if (preg_match('/<div class="table-outer.*?">/is', $html, $matches, PREG_OFFSET_CAPTURE)) {
    echo "Found table-outer at offset: " . $matches[0][1] . "\n";
    echo substr($html, $matches[0][1] - 100, 200) . "\n";
} else {
    echo "table-outer NOT FOUND!\n";
}
?>
