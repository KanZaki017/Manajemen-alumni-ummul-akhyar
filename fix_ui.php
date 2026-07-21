<?php
$content = file_get_contents('resources/views/alumni/index.blade.php');

// 1. Revert action button colors in PHP loop
$content = preg_replace('/(class="btn-card-action lihat" style="background:)#D4AF37(;)/', '$1#28a745$2', $content);
$content = preg_replace('/(class="btn-card-action edit" style="background:)#D4AF37(; color:#000;)/', '$1#ffc107$2', $content);
$content = preg_replace('/(class="btn-card-action hapus"[\s\S]*?style="background:)#B71C1C(;)/', '$1#dc3545$2', $content);

// 2. Revert action button colors in JS loop
$content = preg_replace('/(class="btn-card-action lihat" style="background:)#D4AF37(;)/', '$1#28a745$2', $content);
$content = preg_replace('/(class="btn-card-action edit" style="background:)#D4AF37(; color:#000;)/', '$1#ffc107$2', $content);
$content = preg_replace('/(class="btn-card-action hapus"[\s\S]*?style="background:)#B71C1C(;)/', '$1#dc3545$2', $content);

// 3. Fix primary button color (Simpan Data / Perubahan)
$content = preg_replace('/(\.btn-primary-action \{\s*background:\s*)#03105B(;)/', '$1#B71C1C$2', $content);
$content = preg_replace('/(\.btn-primary-action:hover \{\s*background:\s*)#020830(;)/', '$1#8B1515$2', $content);
// Wait, hover for .btn-primary-action might not be #020830, let's just do a generic replace
$content = preg_replace('/(\.btn-primary-action:hover \{\s*background:\s*)[#a-zA-Z0-9]+(;)/', '$1#8B1515$2', $content);

// 4. Update border for secondary action (Tutup/Batal) to a more visible grey
$content = preg_replace('/(border:\s*1px solid\s*)#e2e8f0(;)/', '$1#94a3b8$2', $content);

// 5. Form control (Textboxes) border to white and add box-shadow
$content = preg_replace('/(\.form-control \{\s*[\s\S]*?border:\s*1px solid\s*)#ccc(;\s*border-radius:\s*8px;)/', "$1#fff$2\n            box-shadow: 0 2px 6px rgba(0,0,0,0.08);", $content);

// Also add a subtle focus ring for accessibility
$content = preg_replace('/(\.form-control:focus \{[\s\S]*?border-color:)[^;]+(;)/', '$1#B71C1C$2', $content);

file_put_contents('resources/views/alumni/index.blade.php', $content);

// Update other modals for the darker grey border
$deleteContent = file_get_contents('resources/views/layouts/partials/delete-modal.blade.php');
$deleteContent = preg_replace('/(border:\s*1px solid\s*)#e2e8f0(;)/', '$1#94a3b8$2', $deleteContent);
file_put_contents('resources/views/layouts/partials/delete-modal.blade.php', $deleteContent);

$logoutContent = file_get_contents('resources/views/components/logout-modal.blade.php');
$logoutContent = preg_replace('/(border:\s*1px solid\s*)#e2e8f0(;)/', '$1#94a3b8$2', $logoutContent);
file_put_contents('resources/views/components/logout-modal.blade.php', $logoutContent);

$createContent = file_get_contents('resources/views/alumni/create.blade.php');
if ($createContent) {
    $createContent = preg_replace('/(border:\s*1px solid\s*)#e2e8f0(;)/', '$1#94a3b8$2', $createContent);
    file_put_contents('resources/views/alumni/create.blade.php', $createContent);
}

$editContent = file_get_contents('resources/views/alumni/edit.blade.php');
if ($editContent) {
    $editContent = preg_replace('/(border:\s*1px solid\s*)#e2e8f0(;)/', '$1#94a3b8$2', $editContent);
    file_put_contents('resources/views/alumni/edit.blade.php', $editContent);
}

echo "All requested adjustments applied.\n";
?>
