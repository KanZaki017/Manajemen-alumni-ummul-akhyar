<?php
$sidebar = 'resources/views/layouts/partials/sidebar.blade.php';
$c = file_get_contents($sidebar);

// Add class to trash button
$c = str_replace(
    '<button type="button" class="profile-badge-btn" onclick="confirmDeleteProfilePhoto()" title="Hapus Foto">',
    '<button type="button" class="profile-badge-btn badge-hapus" onclick="confirmDeleteProfilePhoto()" title="Hapus Foto">',
    $c
);

// Add CSS for badge-hapus right after profile-badge-btn
$css = <<<CSS
    .profile-badge-btn {
        position: absolute;
        bottom: 0;
        right: 0;
        width: 28px;
        height: 28px;
        border-radius: 50%;
        background: #fff;
        border: 2px solid var(--avatar-border);
        color: var(--avatar-border);
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.2s ease;
        padding: 0;
        box-shadow: 0 2px 5px rgba(0,0,0,0.2);
    }
    .profile-badge-btn.badge-hapus {
        background: #B71C1C;
        color: #fff;
        border-color: #fff;
    }
    .profile-badge-btn:hover {
        background: var(--avatar-border);
        color: #fff;
        border-color: #fff;
        transform: scale(1.1);
    }
    .profile-badge-btn.badge-hapus:hover {
        background: #9a1717; /* slightly darker on hover */
        transform: scale(1.1);
    }
CSS;

// Find and replace the profile-badge-btn CSS
$c = preg_replace('/\.profile-badge-btn\s*\{.*?(?=\.profile-badge-btn:hover)/is', '', $c); // Remove original block (we'll replace both)
$c = preg_replace('/\.profile-badge-btn:hover\s*\{.*?\}/is', $css, $c);

// Remove the display:none on tablet
$c = str_replace('.profile-badge-btn { display: none; }', '', $c);
$c = str_replace('.sidebar.tablet-expanded .profile-badge-btn { display: flex; }', '', $c);

file_put_contents($sidebar, $c);
echo "Sidebar CSS updated.\n";
?>
