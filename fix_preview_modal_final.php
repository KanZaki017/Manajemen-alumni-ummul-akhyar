<?php
$file = 'resources/views/alumni/index.blade.php';

if (file_exists($file)) {
    $c = file_get_contents($file);
    
    // 1. Fix JS inline styles
    $c = str_replace('<tr id="previewThead" style="background-color:#FFFF00; height:30px;">', '<tr id="previewThead" style="background-color:#E5E7EB; height:30px;">', $c);
    $c = str_replace('theadHtml += \'<th style="padding:6px 10px; border:1px solid #000; white-space:nowrap;">\' + h + \'</th>\';', 'theadHtml += \'<th style="padding:6px 10px; border:1px solid #6B7280; white-space:nowrap;">\' + h + \'</th>\';', $c);
    
    // 2. Fix CSS fallback
    $c = str_replace('#previewTable th, #previewTable td { border:1px solid #000; padding:6px 8px; text-align:left; }', '#previewTable th, #previewTable td { border:1px solid #6B7280; padding:6px 8px; text-align:left; }', $c);
    $c = str_replace('<table id="previewTable" style="display:none; width:100%; border-collapse:collapse; white-space:nowrap; border:1px solid #000;">', '<table id="previewTable" style="display:none; width:100%; border-collapse:collapse; white-space:nowrap; border:1px solid #6B7280;">', $c);

    // 3. Replace Header
    $oldHeader = <<<HTML
        <div class="preview-modal-header" style="padding:24px; border-bottom:1px solid #ddd; display:flex; justify-content:space-between; align-items:center; background:#f8fafc;">
            <h5 id="previewModalTitle" style="margin:0; font-weight:700; color:#1a1a1a;">Data Alumni</h5>
            <button type="button" class="btn-modal-close" onclick="closePreviewModal()" style="background:transparent; border:none; font-size:24px; cursor:pointer; color:#666;">&times;</button>
        </div>
HTML;
    $newHeader = <<<HTML
        <div class="preview-modal-header" style="padding:24px; border-bottom:1px solid #ddd; display:flex; justify-content:center; align-items:center; background:#f8fafc;">
            <h5 id="previewModalTitle" style="margin:0; font-weight:700; color:#1a1a1a; text-align:center;">Data Alumni</h5>
        </div>
HTML;
    if (strpos($c, $oldHeader) !== false) {
        $c = str_replace($oldHeader, $newHeader, $c);
    } else {
        // Fallback replacement if whitespace differs
        $c = preg_replace('/<div class="preview-modal-header"[^>]*>.*?<\/div>/s', $newHeader, $c, 1);
    }

    // 4. Replace Footer for flex:1
    $oldFooter = <<<HTML
        <div class="preview-modal-footer" style="padding:24px; border-top:1px solid #ddd; display:flex; justify-content:center; align-items:center; gap:12px; background:#f8fafc;">
            <button type="button" class="btn-secondary-action" onclick="closePreviewModal()" style="padding:10px 20px; border-radius:8px; border:1px solid #94a3b8; background:transparent; color:#334155; font-weight:600; cursor:pointer;">
                Batal
            </button>
            <button type="button" class="btn-primary-action" id="btnDownloadConfirm" style="padding:10px 20px; border-radius:8px; border:none; background:#B71C1C; color:#000; font-weight:600; cursor:pointer; display:flex; align-items:center; gap:8px;">
                <i class="bi bi-download"></i> Download Sekarang
            </button>
        </div>
HTML;
    $newFooter = <<<HTML
        <div class="preview-modal-footer" style="padding:24px; border-top:1px solid #ddd; display:flex; justify-content:center; align-items:center; gap:12px; background:#f8fafc;">
            <button type="button" class="btn-secondary-action" onclick="closePreviewModal()" style="flex:1; padding:10px 20px; border-radius:8px; border:1px solid #94a3b8; background:transparent; color:#334155; font-weight:600; cursor:pointer;">
                Batal
            </button>
            <button type="button" class="btn-primary-action" id="btnDownloadConfirm" style="flex:1; padding:10px 20px; border-radius:8px; border:none; background:#B71C1C; color:#000; font-weight:600; cursor:pointer; display:flex; align-items:center; justify-content:center; gap:8px;">
                <i class="bi bi-download"></i> Download Sekarang
            </button>
        </div>
HTML;
    $c = str_replace($oldFooter, $newFooter, $c);

    file_put_contents($file, $c);
}
echo "Final Preview Modal fixes applied.\n";
?>
