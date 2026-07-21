<?php
$file = 'resources/views/alumni/index.blade.php';
$content = file_get_contents($file);

preg_match('/\.alumni-modal-container\s*\{[^}]+\}/', $content, $matches);
echo "--- alumni-modal-container ---\n" . ($matches[0] ?? 'NOT FOUND') . "\n\n";

preg_match('/\.modal-profile-area\s*\{[^}]+\}/', $content, $matches);
echo "--- modal-profile-area ---\n" . ($matches[0] ?? 'NOT FOUND') . "\n\n";

preg_match('/(\.photo-upload-section.*?)\.form-section/s', $content, $matches);
echo "--- photo classes ---\n" . ($matches[1] ?? 'NOT FOUND') . "\n\n";

preg_match('/@media\s*\(max-width:\s*768px\)\s*\{\s*\.modal-profile-area\s*\{[^}]+\}\s*\.modal-profile-fields\s*\{[^}]+\}\s*\.modal-details-grid\s*\{[^}]+\}\s*\}/', $content, $matches);
echo "--- mobile media ---\n" . ($matches[0] ?? 'NOT FOUND') . "\n\n";
?>
