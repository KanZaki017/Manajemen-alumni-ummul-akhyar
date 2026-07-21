<?php
$file = 'resources/views/layouts/partials/sidebar.blade.php';

if (file_exists($file)) {
    $c = file_get_contents($file);
    
    // Replace old avatar-overlay CSS with avatar-hover-overlay
    $oldCss = <<<CSS
.avatar-overlay {
    position: absolute;
    inset: 0;
    background: rgba(0,0,0,0.45);
    border-radius: 50%;
    opacity: 0;
    transition: opacity 0.2s ease;
    pointer-events: none;
    z-index: 5;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-size: 22px;
}
.avatar-container.has-photo .avatar-overlay { pointer-events: auto; }
@media (hover: hover) and (pointer: fine) {
    .avatar-container.has-photo:hover .avatar-overlay { opacity: 1; }
}
.avatar-container.has-photo.tapped .avatar-overlay { opacity: 1; }
CSS;

    $newCss = <<<CSS
.avatar-hover-overlay {
    position: absolute;
    inset: 0;
    border-radius: 50%;
    background: rgba(0,0,0,0.4);
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: opacity 0.2s;
    cursor: pointer;
    color: #fff;
    font-size: 24px;
    z-index: 5;
}
.avatar-wrapper:hover .avatar-hover-overlay {
    opacity: 1;
}
CSS;
    $c = str_replace($oldCss, $newCss, $c);

    // Replace the sidebar profile HTML section
    // Finding the exact block
    $oldHtmlPattern = '/<div class="sidebar-profile">.*?<form id="uploadProfilePhotoForm"/s';
    
    $newHtml = <<<HTML
<div class="sidebar-profile">
        <div class="avatar-wrapper">
            <label class="avatar-container {{ !empty(Auth::user()->foto_profil) ? 'has-photo' : '' }}" id="sidebarAvatarContainer" for="profilePhotoInput" style="cursor: pointer; display: block; position: relative;">
                @if(!empty(Auth::user()->foto_profil))
                    <img src="{{ asset('storage/' . Auth::user()->foto_profil) }}" alt="Foto Profil">
                @else
                    <span class="avatar-initial">{{ strtoupper(substr(Auth::user()->nama ?? Auth::user()->username, 0, 1)) }}</span>
                @endif
                <div class="avatar-hover-overlay">
                    <i class="bi bi-camera-fill"></i>
                </div>
            </label>
            
            @if(!empty(Auth::user()->foto_profil))
                <button type="button" class="profile-badge-btn badge-hapus" onclick="confirmDeleteProfilePhoto()" title="Hapus Foto" style="display: flex;">
                    <i class="bi bi-trash-fill"></i>
                </button>
            @endif
        </div>
        
        <!-- Forms for Photo Upload/Delete -->
        <form id="uploadProfilePhotoForm"
HTML;
    
    $c = preg_replace($oldHtmlPattern, $newHtml, $c);

    file_put_contents($file, $c);
}
echo "Sidebar profile updated.\n";
?>
