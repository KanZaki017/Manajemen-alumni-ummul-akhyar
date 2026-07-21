<?php
$alumni = 'resources/views/alumni/index.blade.php';
$admin = 'resources/views/admin/index.blade.php';

// ALUMNI
if (file_exists($alumni)) {
    $c = file_get_contents($alumni);
    
    // 1. overflow visible
    $c = preg_replace('/(\.photo-square\s*\{[^}]*?)overflow:\s*hidden;([^}]*?\})/is', '$1overflow: visible;$2', $c);
    
    // 2 & 3. DOM structural change
    // Find the original photo-upload-section
    $oldHTML = <<<HTML
                          <div class="photo-square" id="photoUploadTrigger">
                              <div id="photoPreviewCircle" style="width:100%; height:100%; display:flex; align-items:center; justify-content:center;">
                                  <i class="bi bi-plus-lg" id="photoPlaceholder" style="font-size: 36px; color: #94a3b8;"></i>
                              </div>
                              <input type="file" name="foto_profil" id="fotoProfilInput" style="display:none;" accept="image/jpeg,image/png,image/jpg">
                          </div>
                          <div class="photo-upload-text" id="photoUploadText">Ketuk untuk<br>unggah foto</div>
                          
                          <div id="btnHapusFoto" class="btn-floating-hapus" style="display:none;" onclick="hapusFotoProfil()" title="Hapus Foto">
                              <i class="bi bi-trash3-fill"></i>
                          </div>
HTML;
    // Because whitespace might differ, we use regex
    // We want to restructure this part.
    // Replace the block with the new structure.
    
    $pattern = '/<div class="photo-square"[^>]*>.*?<div id="photoPreviewCircle".*?<\/div>\s*<input type="file" name="foto_profil".*?>\s*<\/div>\s*<div class="photo-upload-text".*?<\/div>\s*<div id="btnHapusFoto".*?<\/div>/is';
    
    $replacement = <<<HTML
                          <div class="photo-square" id="photoUploadTrigger">
                              <div style="width:100%; height:100%; overflow:hidden; border-radius:14px;">
                                  <div id="photoPreviewCircle" style="width:100%; height:100%; display:flex; align-items:center; justify-content:center;">
                                      <i class="bi bi-plus-lg" id="photoPlaceholder" style="font-size: 36px; color: #94a3b8;"></i>
                                  </div>
                                  <input type="file" name="foto_profil" id="fotoProfilInput" style="display:none;" accept="image/jpeg,image/png,image/jpg">
                              </div>
                              <div id="btnHapusFoto" class="btn-floating-hapus" style="display:none;" onclick="hapusFotoProfil()" title="Hapus Foto">
                                  <i class="bi bi-trash3-fill"></i>
                              </div>
                          </div>
                          <div class="photo-upload-text" id="photoUploadText">Ketuk untuk<br>unggah foto</div>
HTML;
    
    $c = preg_replace($pattern, $replacement, $c);
    file_put_contents($alumni, $c);
}

// ADMIN
if (file_exists($admin)) {
    $a = file_get_contents($admin);
    
    // 1. overflow visible
    $a = preg_replace('/(\.photo-square\s*\{[^}]*?)overflow:\s*hidden;([^}]*?\})/is', '$1overflow: visible;$2', $a);
    
    $pattern = '/<div class="photo-square" id="photoUploadTrigger">\s*<div id="photoPreviewCircle".*?<\/div>\s*<input type="file" name="foto_profil".*?>\s*<button type="button" class="btn-floating-hapus".*?<\/button>\s*<\/div>/is';
    
    $replacement = <<<HTML
                            <div class="photo-square" id="photoUploadTrigger">
                                <div style="width:100%; height:100%; overflow:hidden; border-radius:14px;">
                                    <div id="photoPreviewCircle" style="width:100%; height:100%; display:flex; align-items:center; justify-content:center;">
                                        <i class="bi bi-plus-lg" id="photoPlaceholder" style="font-size: 36px; color: #94a3b8;"></i>
                                    </div>
                                    <input type="file" name="foto_profil" id="inputFotoProfil" class="d-none" accept="image/*" style="display:none;">
                                </div>
                                <button type="button" class="btn-floating-hapus" id="btnHapusFoto" style="display:none;" onclick="hapusFotoProfil(event)">
                                    <i class="bi bi-trash3-fill"></i>
                                </button>
                            </div>
HTML;

    $a = preg_replace($pattern, $replacement, $a);
    file_put_contents($admin, $a);
}

echo "Modal foto profil overflow fixed.\n";
?>
