<?php
$file = 'resources/views/alumni/index.blade.php';
$html = file_get_contents($file);

// Add .btn-danger-action css
$cssToAdd = "
        .btn-danger-action {
            background: #B71C1C;
            color: #fff;
        }
        .btn-danger-action:hover {
            background: #9a1717;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(183, 28, 28, 0.2);
        }
";
$html = str_replace('.btn-primary-action:hover { background: #071677; transform: translateY(-1px); box-shadow: 0 4px 12px rgba(9, 30, 153, 0.2); }', '.btn-primary-action:hover { background: #071677; transform: translateY(-1px); box-shadow: 0 4px 12px rgba(9, 30, 153, 0.2); }' . $cssToAdd, $html);


// Replace the Batal button in preview modal
$batalOld = '<button type="button" class="btn-secondary-action" onclick="closePreviewModal()" style="flex:1; padding:10px 20px; border-radius:8px; border:1px solid #94a3b8; background:transparent; color:#334155; font-weight:600; cursor:pointer;">';
$batalNew = '<button type="button" class="btn-modal-action btn-secondary-action" onclick="closePreviewModal()">';
$html = str_replace($batalOld, $batalNew, $html);

// Replace the Download button in preview modal
$dlOld = '<button type="button" class="btn-primary-action" id="btnDownloadConfirm" style="flex:1; padding:10px 20px; border-radius:8px; border:none; background:#B71C1C; color:#000; font-weight:600; cursor:pointer; display:flex; align-items:center; justify-content:center; gap:8px;">';
$dlNew = '<button type="button" class="btn-modal-action btn-danger-action" id="btnDownloadConfirm">';
$html = str_replace($dlOld, $dlNew, $html);

file_put_contents($file, $html);
echo "Updated buttons and CSS\n";
?>
