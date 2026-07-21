<?php
$file = 'resources/views/alumni/index.blade.php';
$content = file_get_contents($file);
$pos = strpos($content, '<script>');
// Get all scripts to check for syntax errors
preg_match_all('/<script>(.*?)<\/script>/s', $content, $matches);
echo "Found " . count($matches[0]) . " scripts.\n";
?>
