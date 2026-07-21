<?php
$alumniFile = 'resources/views/alumni/index.blade.php';
$adminFile = 'resources/views/admin/index.blade.php';

$alumniContent = file_get_contents($alumniFile);
$adminContent = file_get_contents($adminFile);

// 1. Extract photo CSS from alumni
$pattern = '/(\.modal-profile-area\s*\{.*?\.btn-floating-hapus:hover\s*\{[^}]+\})/s';
if (preg_match($pattern, $alumniContent, $matches)) {
    $photoCSS = $matches[1];
} else {
    echo "Could not extract photo CSS from alumni\n";
    exit(1);
}

// 2. Fix max-width
$adminContent = preg_replace('/(\.alumni-modal-container\s*\{[^}]*max-width:\s*)480px/', '${1}1000px', $adminContent);

// 3. Replace old photo CSS in admin with the new one
// Old one starts with .photo-square and ends at .btn-hapus-foto:hover { ... }
$oldPhotoPattern = '/\.photo-square\s*\{.*?\.btn-hapus-foto:hover\s*\{[^}]+\}/s';
$adminContent = preg_replace($oldPhotoPattern, $photoCSS, $adminContent);

// 4. Add mobile media query for modal-profile-area and form-grid
$mobileCSS = <<<CSS
            .modal-profile-area { grid-template-columns: 1fr; justify-items: center; text-align: left; }
            .form-grid { grid-template-columns: 1fr; }
CSS;

// Find the first @media (max-width: 768px) and inject inside it.
// The easiest way is to replace `@media (max-width: 768px) {` with `@media (max-width: 768px) {\n` + `$mobileCSS`
$adminContent = preg_replace('/@media\s*\(max-width:\s*768px\)\s*\{/', "@media (max-width: 768px) {\n" . $mobileCSS . "\n", $adminContent, 1);

file_put_contents($adminFile, $adminContent);
echo "Admin CSS updated successfully.\n";
?>
