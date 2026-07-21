<?php
$alumni = 'resources/views/alumni/index.blade.php';

if (file_exists($alumni)) {
    $c = file_get_contents($alumni);
    
    // 1. Replace CSS
    $cssOld = '/\.btn-floating-hapus\s*\{.*?(?=\.btn-floating-hapus:hover)/is';
    $cssOldHover = '/\.btn-floating-hapus:hover\s*\{.*?\}/is';
    
    $cssNew = <<<CSS
        .avatar-wrapper {
            position: relative;
            display: inline-block;
        }
        .profile-badge-btn {
            position: absolute;
            bottom: 0;
            right: 0;
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: #fff;
            border: 2px solid #fff;
            color: #fff;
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
            transform: scale(1.1);
        }
        .profile-badge-btn.badge-hapus:hover {
            background: #9a1717;
            transform: scale(1.1);
        }
CSS;

    $c = preg_replace($cssOld, '', $c);
    $c = preg_replace($cssOldHover, $cssNew, $c);
    
    // 2. Replace HTML
    // We want to wrap .photo-square and pull btnHapusFoto out of it, putting it inside avatar-wrapper
    $htmlPattern = '/<div class="photo-square"[^>]*>\s*<div style="width:100%; height:100%; overflow:hidden; border-radius:14px;">.*?<\/div>\s*<div id="btnHapusFoto".*?<\/div>\s*<\/div>/is';
    
    $htmlNew = <<<HTML
                            <div class="avatar-wrapper">
                                <div class="photo-square" id="photoUploadTrigger">
                                    <div style="width:100%; height:100%; overflow:hidden; border-radius:14px;">
                                        <div id="photoPreviewCircle" style="width:100%; height:100%; display:flex; align-items:center; justify-content:center;">
                                            <i class="bi bi-plus-lg" id="photoPlaceholder" style="font-size: 36px; color: #94a3b8;"></i>
                                        </div>
                                        <input type="file" name="foto_profil" id="fotoProfilInput" style="display:none;" accept="image/jpeg,image/png,image/jpg">
                                    </div>
                                </div>
                                <button type="button" id="btnHapusFoto" class="profile-badge-btn badge-hapus" style="display:none;" onclick="hapusFotoProfil()" title="Hapus Foto">
                                    <i class="bi bi-trash-fill"></i>
                                </button>
                            </div>
HTML;

    $c = preg_replace($htmlPattern, $htmlNew, $c);
    file_put_contents($alumni, $c);
}

// ADMIN
$admin = 'resources/views/admin/index.blade.php';

if (file_exists($admin)) {
    $a = file_get_contents($admin);
    
    // 1. Replace CSS
    $a = preg_replace($cssOld, '', $a);
    $a = preg_replace($cssOldHover, $cssNew, $a);
    
    // 2. Replace HTML
    $htmlPatternAdmin = '/<div class="photo-square"[^>]*>\s*<div style="width:100%; height:100%; overflow:hidden; border-radius:14px;">.*?<\/div>\s*<button type="button"[^>]*id="btnHapusFoto".*?<\/button>\s*<\/div>/is';
    
    $htmlNewAdmin = <<<HTML
                                <div class="avatar-wrapper">
                                    <div class="photo-square" id="photoUploadTrigger">
                                        <div style="width:100%; height:100%; overflow:hidden; border-radius:14px;">
                                            <div id="photoPreviewCircle" style="width:100%; height:100%; display:flex; align-items:center; justify-content:center;">
                                                <i class="bi bi-plus-lg" id="photoPlaceholder" style="font-size: 36px; color: #94a3b8;"></i>
                                            </div>
                                            <input type="file" name="foto_profil" id="inputFotoProfil" class="d-none" accept="image/*" style="display:none;">
                                        </div>
                                    </div>
                                    <button type="button" class="profile-badge-btn badge-hapus" id="btnHapusFoto" style="display:none;" onclick="hapusFotoProfil(event)">
                                        <i class="bi bi-trash-fill"></i>
                                    </button>
                                </div>
HTML;

    $a = preg_replace($htmlPatternAdmin, $htmlNewAdmin, $a);
    file_put_contents($admin, $a);
}

echo "Standardized implementation completed.\n";
?>
