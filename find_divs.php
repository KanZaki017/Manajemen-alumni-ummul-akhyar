<?php
$html = file_get_contents('resources/views/alumni/index.blade.php');
if (preg_match('/<div[^>]*class="[^"]*table-outer[^"]*"[^>]*>/is', $html, $matches)) {
    echo "Found table-outer: " . $matches[0] . "\n";
} else {
    echo "table-outer NOT FOUND using regex!\n";
}
if (preg_match('/<div[^>]*class="[^"]*card-list-container[^"]*"[^>]*>/is', $html, $matches)) {
    echo "Found card-list-container: " . $matches[0] . "\n";
}
?>
