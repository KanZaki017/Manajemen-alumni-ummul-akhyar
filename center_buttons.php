<?php
$file = 'resources/views/layouts/partials/delete-modal.blade.php';

if (file_exists($file)) {
    $c = file_get_contents($file);
    
    // Change justify-content from flex-end to center
    $oldCss = <<<CSS
/* FOOTER */
.modal-footer-custom {
    padding: 16px 24px;
    border-top: 1px solid #e2e8f0;
    background: #f8fafc;
    display: flex;
    justify-content: flex-end;
    gap: 12px;
}
CSS;
    $newCss = <<<CSS
/* FOOTER */
.modal-footer-custom {
    padding: 16px 24px;
    border-top: 1px solid #e2e8f0;
    background: #f8fafc;
    display: flex;
    justify-content: center;
    gap: 12px;
}
CSS;
    $c = str_replace($oldCss, $newCss, $c);
    
    file_put_contents($file, $c);
}
echo "Buttons centered.\n";
?>
