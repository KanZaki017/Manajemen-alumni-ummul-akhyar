<?php
$file = 'resources/views/layouts/partials/sidebar.blade.php';

if (file_exists($file)) {
    $c = file_get_contents($file);
    
    // Add back the original avatar-overlay CSS for deleting
    $oldCss = '.avatar-hover-overlay {';
    $newCss = <<<CSS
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
.avatar-container.has-photo .avatar-overlay { pointer-events: auto; cursor: pointer; }
@media (hover: hover) and (pointer: fine) {
    .avatar-container.has-photo:hover .avatar-overlay { opacity: 1; }
}
.avatar-container.has-photo.tapped .avatar-overlay { opacity: 1; }
.avatar-hover-overlay {
CSS;
    if (strpos($c, '.avatar-overlay {') === false) {
        $c = str_replace($oldCss, $newCss, $c);
    }
    
    // Replace the HTML
    $oldHtmlPattern = '/<div class="sidebar-profile">.*?<form id="uploadProfilePhotoForm"/s';
    $newHtml = <<<HTML
<div class="sidebar-profile">
          <div class="avatar-wrapper">
              @if(!empty(Auth::user()->foto_profil))
                  <div class="avatar-container has-photo" id="sidebarAvatarContainer">
                      <img src="{{ asset('storage/' . Auth::user()->foto_profil) }}" alt="Foto Profil">
                      <div class="avatar-overlay" onclick="confirmDeleteProfilePhoto()"><i class="bi bi-trash-fill"></i></div>
                  </div>
              @else
                  <label class="avatar-container" id="sidebarAvatarContainer" for="profilePhotoInput" style="cursor: pointer; position: relative;">
                      <span class="avatar-initial">{{ strtoupper(substr(Auth::user()->nama ?? Auth::user()->username, 0, 1)) }}</span>
                      <div class="avatar-hover-overlay">
                          <i class="bi bi-camera-fill"></i>
                      </div>
                  </label>
              @endif
          </div>
          
          <!-- Forms for Photo Upload/Delete -->
          <form id="uploadProfilePhotoForm"
HTML;
    $c = preg_replace($oldHtmlPattern, $newHtml, $c);

    file_put_contents($file, $c);
}
echo "Avatar logic reverted and fixed.\n";
?>
