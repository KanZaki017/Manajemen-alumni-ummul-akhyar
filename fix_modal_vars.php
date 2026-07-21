<?php
$file = 'resources/views/alumni/index.blade.php';
$content = file_get_contents($file);

// Add missing variable declarations at the top of the main script block
$declarations = <<<JS
<script>
    const modalBackdrop = document.getElementById('alumniModal');
    const alumniForm = document.getElementById('alumniForm');
JS;

$content = str_replace(
    '<script>',
    $declarations,
    $content
);
// Re-replace the first one which is a small inline script and the preview script so we don't break them by duplicate declarations.
// Actually, it's safer to just inject it right before `function openAlumniModal`.

$content = file_get_contents($file); // Reset
$injection = <<<JS
    const modalBackdrop = document.getElementById('alumniModal');
    // window.alumniForm is already implicitly available, but let's make it explicitly defined.
    // However, some functions might declare `const alumniForm` locally. To avoid issues, let's declare it if we need to.
    // Actually the user explicitly said "Tambahkan deklarasi variabel modalBackdrop yang menunjuk ke elemen id="alumniModal"".
    // Let's just add modalBackdrop.

    const modalBackdrop = document.getElementById('alumniModal');
    // Ensure alumniForm exists globally for event listener
    const globalAlumniForm = document.getElementById('alumniForm');
JS;

// Find `function showModalUI` and inject before it
$content = preg_replace(
    '/(\s+)(function showModalUI\(\)\s*\{)/s',
    "$1const modalBackdrop = document.getElementById('alumniModal');$1$2",
    $content
);

// We need to also ensure alumniForm is declared globally if used globally.
// Let's search for `alumniForm.addEventListener` and replace it with `document.getElementById('alumniForm').addEventListener` to be extremely safe.
$content = str_replace(
    "alumniForm.addEventListener('submit', function(e) {",
    "document.getElementById('alumniForm').addEventListener('submit', function(e) {",
    $content
);

file_put_contents($file, $content);
echo "Fixed missing declarations.\n";
?>
