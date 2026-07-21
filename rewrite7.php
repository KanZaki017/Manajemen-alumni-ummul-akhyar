<?php
$content = file_get_contents('resources/views/alumni/index.blade.php');

// Ensure card-list-container has exactly 8px top margin
$content = preg_replace('/\.card-list-container \{[\s\S]*?\}/', '.card-list-container { display: flex; flex-direction: column; gap: 12px; overflow-y: auto; padding-bottom: 80px; flex: 1; margin-top: 8px; }', $content);

file_put_contents('resources/views/alumni/index.blade.php', $content);
echo "Padding fixed";
?>
