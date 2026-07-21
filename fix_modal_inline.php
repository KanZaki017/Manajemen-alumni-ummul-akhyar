<?php
$fileBlade = 'resources/views/alumni/index.blade.php';
$contentBlade = file_get_contents($fileBlade);

// 1. Remove inline style from the modal backdrop
$contentBlade = preg_replace(
    '/<div class="preview-modal-backdrop" id="previewModalBackdrop" style="[^"]+">/',
    '<div class="preview-modal-backdrop" id="previewModalBackdrop">',
    $contentBlade
);

// 2. We need to check how many times `.preview-modal-backdrop` is defined.
// To do it safely, we can extract all CSS rules matching it, remove them all except one, or just put it in the main <style> block and delete the rest.
// Wait, the user mentioned they are at lines 16, 1012, and 1767. That means my previous `str_replace` might have appended it multiple times.
// Let's remove ALL `.preview-modal-backdrop` definitions and insert just ONE at the very first `<style>` tag.

// Remove all exact blocks:
$cssToRemove = <<<CSS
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

// Let's use a regex to aggressively strip any `.preview-modal-backdrop { ... }` blocks to be safe.
$contentBlade = preg_replace('/\.preview-modal-backdrop\s*\{[^}]+\}/s', '', $contentBlade);
$contentBlade = preg_replace('/\.preview-modal-backdrop\.open\s*\{[^}]+\}/s', '', $contentBlade);

// Add it once after the very first <style> tag.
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
            display: flex !important;
        }
CSS;

$contentBlade = preg_replace('/<style>/', "<style>\n" . $cssToAdd, $contentBlade, 1);

file_put_contents($fileBlade, $contentBlade);
echo "Blade inline style removed and CSS consolidated.\n";
?>
