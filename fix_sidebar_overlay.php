<?php
$sidebar = 'resources/views/layouts/partials/sidebar.blade.php';

if (file_exists($sidebar)) {
    $c = file_get_contents($sidebar);
    
    // 1. Add CSS
    $css = <<<CSS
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

    $c = str_replace('</style>', $css . "\n</style>", $c);
    
    // 2. Modify avatar-container HTML
    // Original:
    // <div class="avatar-container">
    //     @if(!empty(Auth::user()->foto_profil))
    //         <img src="{{ asset('storage/' . Auth::user()->foto_profil) }}" alt="Foto Profil">
    //     @else
    //         <span class="avatar-initial">{{ strtoupper(substr(Auth::user()->nama ?? Auth::user()->username, 0, 1)) }}</span>
    //     @endif
    // </div>
    //
    // New:
    $oldAvatar = <<<HTML
            <div class="avatar-container">
                @if(!empty(Auth::user()->foto_profil))
                    <img src="{{ asset('storage/' . Auth::user()->foto_profil) }}" alt="Foto Profil">
                @else
                    <span class="avatar-initial">{{ strtoupper(substr(Auth::user()->nama ?? Auth::user()->username, 0, 1)) }}</span>
                @endif
            </div>
HTML;
    
    $newAvatar = <<<HTML
            <div class="avatar-container {{ !empty(Auth::user()->foto_profil) ? 'has-photo' : '' }}" id="sidebarAvatarContainer">
                @if(!empty(Auth::user()->foto_profil))
                    <img src="{{ asset('storage/' . Auth::user()->foto_profil) }}" alt="Foto Profil">
                    <div class="avatar-overlay" onclick="confirmDeleteProfilePhoto()"><i class="bi bi-trash-fill"></i></div>
                @else
                    <span class="avatar-initial">{{ strtoupper(substr(Auth::user()->nama ?? Auth::user()->username, 0, 1)) }}</span>
                @endif
            </div>
HTML;

    // Use regex to be safe with indentation
    $c = preg_replace(
        '/<div class="avatar-container">\s*@if\(\!empty\(Auth::user\(\)->foto_profil\)\)\s*<img src="\{\{ asset\(\'storage\/\' \. Auth::user\(\)->foto_profil\) \}\}" alt="Foto Profil">\s*@else\s*<span class="avatar-initial">\{\{ strtoupper\(substr\(Auth::user\(\)->nama \?\? Auth::user\(\)->username, 0, 1\)\) \}\}<\/span>\s*@endif\s*<\/div>/is',
        $newAvatar,
        $c
    );

    // 3. Hide old button
    $c = str_replace(
        '<button type="button" class="profile-badge-btn badge-hapus" onclick="confirmDeleteProfilePhoto()" title="Hapus Foto">',
        '<button type="button" class="profile-badge-btn badge-hapus" style="display:none;" onclick="confirmDeleteProfilePhoto()" title="Hapus Foto">',
        $c
    );
    
    // 4. Add JS
    $js = <<<JS
    
    // Touch Logic for mobile avatar overlay
    document.addEventListener('DOMContentLoaded', function() {
        const avatarContainer = document.getElementById('sidebarAvatarContainer');
        if (avatarContainer) {
            avatarContainer.addEventListener('click', function(e) {
                if (window.matchMedia('(hover: none)').matches && this.classList.contains('has-photo')) {
                    if (!this.classList.contains('tapped')) {
                        e.preventDefault();
                        e.stopPropagation();
                        this.classList.add('tapped');
                    }
                }
            });
            
            document.addEventListener('click', function(e) {
                if (avatarContainer && !avatarContainer.contains(e.target)) {
                    avatarContainer.classList.remove('tapped');
                }
            });
        }
    });
JS;
    $c = str_replace('</script>', $js . "\n</script>", $c);

    file_put_contents($sidebar, $c);
}

echo "Sidebar overlay implemented.\n";
?>
