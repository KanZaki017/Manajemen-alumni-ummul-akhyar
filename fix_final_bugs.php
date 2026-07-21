<?php
$fileBlade = 'resources/views/alumni/index.blade.php';
$contentBlade = file_get_contents($fileBlade);

// 1. Change modal backdrop class
$contentBlade = str_replace(
    '<div class="alumni-modal-backdrop" id="previewModalBackdrop"',
    '<div class="preview-modal-backdrop" id="previewModalBackdrop"',
    $contentBlade
);

// 2. Add CSS
$cssToAdd = <<<CSS
    .preview-modal-backdrop {
        display: none;
        position: fixed;
        top: 0; left: 0;
        width: 100%; height: 100%;
        background: rgba(0,0,0,0.5);
        z-index: 2000;
        align-items: center;
        justify-content: center;
    }
    .preview-modal-backdrop.open {
        display: flex;
    }

CSS;
$contentBlade = str_replace(
    '<style>',
    '<style>' . "\n" . $cssToAdd,
    $contentBlade
);

// 3. Change JS openPreviewModal
$contentBlade = str_replace(
    "document.getElementById('previewModalBackdrop').style.display = 'flex';",
    "document.getElementById('previewModalBackdrop').classList.add('open');",
    $contentBlade
);

// 4. Change JS closePreviewModal
$contentBlade = str_replace(
    "document.getElementById('previewModalBackdrop').style.display = 'none';",
    "document.getElementById('previewModalBackdrop').classList.remove('open');",
    $contentBlade
);

file_put_contents($fileBlade, $contentBlade);
echo "Blade updated.\n";


$fileController = 'app/Http/Controllers/AlumniController.php';
$contentController = file_get_contents($fileController);

$oldCode = <<<PHP
        \$query = \$export->query()->get();
        \$data = [];
        foreach (\$query as \$alumni) {
            \$data[] = \$export->map(\$alumni);
        }
PHP;

$newCode = <<<PHP
        \$alumniData = \App\Models\Alumni::where('angkatan', \$angkatan)
            ->orderBy('nama', 'asc')
            ->get();
        \$data = [];
        foreach (\$alumniData as \$alumni) {
            \$data[] = \$export->map(\$alumni);
        }
PHP;

$contentController = str_replace($oldCode, $newCode, $contentController);
file_put_contents($fileController, $contentController);
echo "Controller updated.\n";
?>
