<?php
$file = 'resources/views/alumni/index.blade.php';
$content = file_get_contents($file);

// Find the modal string segment so we ONLY replace inside the preview modal, not the actual alumni modal!
$modalStart = strpos($content, '<div class="preview-modal-backdrop" id="previewModalBackdrop">');
if ($modalStart !== false) {
    $before = substr($content, 0, $modalStart);
    $modalContent = substr($content, $modalStart);

    $replacements = [
        '<div class="alumni-modal-container"' => '<div class="preview-modal-container"',
        '<div class="alumni-modal-header"' => '<div class="preview-modal-header"',
        '<div class="alumni-modal-body"' => '<div class="preview-modal-body"',
        '<div class="alumni-modal-footer"' => '<div class="preview-modal-footer"',
    ];
    
    foreach ($replacements as $old => $new) {
        $modalContent = str_replace($old, $new, $modalContent);
    }
    
    file_put_contents($file, $before . $modalContent);
    echo "Modal classes updated successfully.\n";
} else {
    echo "Modal not found.\n";
}
?>
