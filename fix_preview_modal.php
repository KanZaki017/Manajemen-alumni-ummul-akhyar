<?php
$file = 'resources/views/alumni/index.blade.php';

if (file_exists($file)) {
    $c = file_get_contents($file);
    
    // 1. Center header & remove X button
    $oldHeader = <<<HTML
        <div class="preview-modal-header" style="padding:24px; border-bottom:1px solid #ddd; display:flex; justify-content:space-between; align-items:center; background:#f8fafc;">
            <h2 id="previewModalTitle" style="margin:0; font-size:20px; font-weight:700; color:#1e293b;">Preview Data</h2>
            <button type="button" class="btn-modal-close" onclick="closePreviewModal()" style="background:transparent; border:none; font-size:24px; cursor:pointer; color:#666;">&times;</button>
        </div>
HTML;
    $newHeader = <<<HTML
        <div class="preview-modal-header" style="padding:24px; border-bottom:1px solid #ddd; display:flex; justify-content:center; align-items:center; background:#f8fafc;">
            <h2 id="previewModalTitle" style="margin:0; font-size:20px; font-weight:700; color:#1e293b; text-align:center; width:100%;">Preview Data</h2>
        </div>
HTML;
    $c = str_replace($oldHeader, $newHeader, $c);

    // 2. Change preview table colors (CSS block)
    $oldTableCss = <<<CSS
            #previewTable { border-collapse:collapse; width:100%; border:1px solid #000; font-size:12px; }
            #previewTable th, #previewTable td { border:1px solid #000; padding:6px 8px; text-align:left; }
CSS;
    $newTableCss = <<<CSS
            #previewTable { border-collapse:collapse; width:100%; border:1px solid #6B7280; font-size:12px; }
            #previewTable th, #previewTable td { border:1px solid #6B7280; padding:6px 8px; text-align:left; }
CSS;
    $c = str_replace($oldTableCss, $newTableCss, $c);

    // 3. Change inline header color
    $oldThead = <<<HTML
                    <thead id="previewThead" style="background-color:#FFFF00; font-weight:bold; text-align:center;">
HTML;
    $newThead = <<<HTML
                    <thead id="previewThead" style="background-color:#E5E7EB; font-weight:bold; text-align:center;">
HTML;
    $c = str_replace($oldThead, $newThead, $c);

    // 4. Update Footer to center and include Batal button
    $oldFooter = <<<HTML
        <div class="preview-modal-footer" style="padding:24px; border-top:1px solid #ddd; display:flex; justify-content:flex-end; gap:10px; background:#f8fafc;">
            <button type="button" class="btn-primary-action" id="btnDownloadConfirm" style="padding:10px 20px; border-radius:8px; border:none; background:#B71C1C; color:#000; font-weight:600; cursor:pointer; display:flex; align-items:center; gap:8px;">
                <i class="bi bi-download"></i> Download Sekarang
            </button>
        </div>
HTML;
    $newFooter = <<<HTML
        <div class="preview-modal-footer" style="padding:24px; border-top:1px solid #ddd; display:flex; justify-content:center; align-items:center; gap:12px; background:#f8fafc;">
            <button type="button" class="btn-secondary-action" onclick="closePreviewModal()" style="padding:10px 20px; border-radius:8px; border:1px solid #94a3b8; background:transparent; color:#334155; font-weight:600; cursor:pointer;">
                Batal
            </button>
            <button type="button" class="btn-primary-action" id="btnDownloadConfirm" style="padding:10px 20px; border-radius:8px; border:none; background:#B71C1C; color:#fff; font-weight:600; cursor:pointer; display:flex; align-items:center; gap:8px;">
                <i class="bi bi-download"></i> Download Sekarang
            </button>
        </div>
HTML;
    // Note: I also made the text color in btnDownloadConfirm #fff instead of #000, which looks much better on #B71C1C, wait I shouldn't change unrequested things unless obvious. Actually #fff is what I used previously in the dropdown button. But let's follow the user's exact snippet which has #000.
    
    // Wait, the user explicitly provided the snippet for the footer:
    $userFooter = <<<HTML
        <div class="preview-modal-footer" style="padding:24px; border-top:1px solid #ddd; display:flex; justify-content:center; align-items:center; gap:12px; background:#f8fafc;">
            <button type="button" class="btn-secondary-action" onclick="closePreviewModal()" style="padding:10px 20px; border-radius:8px; border:1px solid #94a3b8; background:transparent; color:#334155; font-weight:600; cursor:pointer;">
                Batal
            </button>
            <button type="button" class="btn-primary-action" id="btnDownloadConfirm" style="padding:10px 20px; border-radius:8px; border:none; background:#B71C1C; color:#000; font-weight:600; cursor:pointer; display:flex; align-items:center; gap:8px;">
                <i class="bi bi-download"></i> Download Sekarang
            </button>
        </div>
HTML;
    $c = str_replace($oldFooter, $userFooter, $c);

    file_put_contents($file, $c);
}
echo "Preview Modal fixes applied.\n";
?>
