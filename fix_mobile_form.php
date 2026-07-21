<?php
$file = 'resources/views/admin/index.blade.php';
$html = file_get_contents($file);

// Remove the old form-grid override
$html = str_replace('.form-grid { grid-template-columns: 1fr; }', '', $html);

// Add the new CSS to the bottom media query
$newMediaCss = "
/* Mobile specific adjustments for modal layout */
@media (max-width: 768px) {
    .modal-profile-area { 
        grid-template-columns: 1fr; 
        justify-items: center; 
        text-align: left; 
    }
    .photo-upload-section {
        margin-bottom: 16px;
    }
    .form-grid {
        grid-template-columns: 1fr 1fr;
        gap: 12px;
    }
    .form-group label {
        font-size: 12px;
    }
    .form-control {
        padding: 8px 12px;
        font-size: 13px;
    }
}
";
// Replace the old block at the bottom
$oldMediaCss = "/* Mobile specific adjustments for modal layout */
@media (max-width: 768px) {
    .modal-profile-area { 
        grid-template-columns: 1fr; 
        justify-items: center; 
        text-align: left; 
    }
    .photo-upload-section {
        margin-bottom: 16px;
    }
}";
$html = str_replace($oldMediaCss, trim($newMediaCss), $html);

file_put_contents($file, $html);
echo "Updated CSS for mobile form-grid\n";
?>
