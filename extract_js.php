<?php
$file = 'resources/views/alumni/index.blade.php';
$content = file_get_contents($file);

// Find script tags
preg_match_all('/<script>(.*?)<\/script>/s', $content, $matches);
foreach ($matches[1] as $index => $script) {
    if (strpos($script, 'function populateForm') !== false) {
        file_put_contents("script_to_review.js", $script);
        echo "Extracted script block $index to script_to_review.js\n";
    }
}
?>
