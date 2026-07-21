<?php
$file = 'resources/views/admin/index.blade.php';
$content = file_get_contents($file);

preg_match('/\.alumni-modal-container\s*\{[^}]+\}/', $content, $matches);
echo "--- alumni-modal-container ---\n" . ($matches[0] ?? 'NOT FOUND') . "\n\n";

preg_match('/\.modal-profile-area\s*\{[^}]+\}/', $content, $matches);
echo "--- modal-profile-area ---\n" . ($matches[0] ?? 'NOT FOUND') . "\n\n";

preg_match('/\.photo-square\s*\{[^}]+\}/', $content, $matches);
echo "--- photo-square ---\n" . ($matches[0] ?? 'NOT FOUND') . "\n\n";

preg_match('/\.form-grid\s*\{[^}]+\}/', $content, $matches);
echo "--- form-grid ---\n" . ($matches[0] ?? 'NOT FOUND') . "\n\n";

preg_match('/@media\s*\(max-width:\s*768px\)\s*\{\s*\.alumni-modal-container\s*\{[^}]+\}\s*\}/', $content, $matches);
echo "--- mobile media ---\n" . ($matches[0] ?? 'NOT FOUND') . "\n\n";
?>
