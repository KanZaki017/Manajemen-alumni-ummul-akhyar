<?php
$file = 'resources/views/alumni/index.blade.php';
$content = file_get_contents($file);

// Replace href anchors with button onclicks
$oldAnchor = '/<a href="\{\{\s*route\(\'alumni\.export-excel\',\s*\[\'angkatan\'\s*=>\s*\$ang\]\)\s*\}\}"\s*class="dropdown-item-custom"\s*style="([^"]+)">Angkatan \{\{\s*\$ang\s*\}\}<\/a>/i';

$newButton = '<button type="button" onclick="openPreviewModal(\'{{ $ang }}\')" class="dropdown-item-custom" style="$1; width:100%; text-align:left; border:none; background:transparent; cursor:pointer;">Angkatan {{ $ang }}</button>';

$content = preg_replace($oldAnchor, $newButton, $content);

// The Modal HTML and JS to append
$modalCode = <<<HTML

<!-- Modal Preview Excel -->
<div class="alumni-modal-backdrop" id="previewModalBackdrop" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index:2000; align-items:center; justify-content:center;">
    <div class="alumni-modal-container" style="width:90%; max-width: 1200px; max-height: 90vh; display:flex; flex-direction:column; background:#fff; border-radius:12px; overflow:hidden; box-shadow: 0 10px 40px rgba(0,0,0,0.2);">
        <div class="alumni-modal-header" style="padding:16px 20px; border-bottom:1px solid #ddd; display:flex; justify-content:space-between; align-items:center; background:#f8fafc;">
            <h5 id="previewModalTitle" style="margin:0; font-weight:700; color:#1a1a1a;">Data Alumni</h5>
            <button type="button" class="btn-modal-close" onclick="closePreviewModal()" style="background:transparent; border:none; font-size:24px; cursor:pointer; color:#666;">&times;</button>
        </div>
        
        <div class="alumni-modal-body" style="padding:20px; overflow:auto; flex:1; position:relative; background:#fff;">
            <div id="previewLoading" style="text-align:center; padding:50px;">
                <div class="spinner-border text-danger" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <div style="margin-top:10px; font-weight:500; color:#666;">Menyiapkan preview data...</div>
            </div>
            
            <div id="previewEmpty" style="display:none; text-align:center; padding:50px; color:#666; font-weight:500;">
                Tidak ada data untuk ditampilkan.
            </div>

            <table id="previewTable" style="display:none; width:100%; border-collapse:collapse; white-space:nowrap; border:1px solid #000;">
                <thead>
                    <tr id="previewThead" style="background-color:#FFFF00; height:30px;">
                    </tr>
                </thead>
                <tbody id="previewTbody">
                </tbody>
            </table>
        </div>

        <div class="alumni-modal-footer" style="padding:16px 20px; border-top:1px solid #ddd; display:flex; justify-content:flex-end; gap:10px; background:#f8fafc;">
            <button type="button" class="btn-secondary-action" onclick="closePreviewModal()" style="padding:10px 20px; border-radius:8px; border:1px solid #cbd5e1; background:#fff; cursor:pointer; font-weight:600; color:#334155;">Batal</button>
            <button type="button" class="btn-primary-action" id="btnDownloadConfirm" style="padding:10px 20px; border-radius:8px; border:none; background:#B71C1C; color:white; font-weight:600; cursor:pointer; display:flex; align-items:center; gap:8px;">
                <i class="bi bi-download"></i> Download Sekarang
            </button>
        </div>
    </div>
</div>

<style>
    #previewTable th, #previewTable td {
        border: 1px solid #000;
        padding: 4px 8px;
        font-family: Calibri, sans-serif;
        font-size: 11pt;
        color: #000;
    }
    #previewTable th {
        font-weight: bold;
        text-align: center;
        vertical-align: middle;
    }
    .center-col { text-align: center; }
</style>

<script>
    let currentPreviewAngkatan = null;

    function openPreviewModal(angkatan) {
        currentPreviewAngkatan = angkatan;
        document.getElementById('previewModalBackdrop').style.display = 'flex';
        document.getElementById('previewLoading').style.display = 'block';
        document.getElementById('previewTable').style.display = 'none';
        document.getElementById('previewEmpty').style.display = 'none';
        document.getElementById('btnDownloadConfirm').disabled = true;

        fetch(`/alumni/export-preview?angkatan=\${angkatan}`)
            .then(response => {
                if(!response.ok) throw new Error('Network response was not ok');
                return response.json();
            })
            .then(data => {
                document.getElementById('previewLoading').style.display = 'none';
                
                if (data.data.length === 0) {
                    document.getElementById('previewEmpty').style.display = 'block';
                    return;
                }

                document.getElementById('previewModalTitle').innerText = data.title;
                
                let theadHtml = '';
                data.headings.forEach(h => {
                    theadHtml += `<th>\${h}</th>`;
                });
                document.getElementById('previewThead').innerHTML = theadHtml;
                
                let tbodyHtml = '';
                data.data.forEach(row => {
                    tbodyHtml += '<tr>';
                    row.forEach((cell, index) => {
                        let centerClass = [1, 2, 4, 11].includes(index) ? 'class="center-col"' : '';
                        tbodyHtml += `<td \${centerClass}>\${cell !== null ? cell : ''}</td>`;
                    });
                    tbodyHtml += '</tr>';
                });
                document.getElementById('previewTbody').innerHTML = tbodyHtml;
                
                document.getElementById('previewTable').style.display = 'table';
                document.getElementById('btnDownloadConfirm').disabled = false;
            })
            .catch(error => {
                console.error('Error fetching preview:', error);
                document.getElementById('previewLoading').style.display = 'none';
                document.getElementById('previewEmpty').innerText = 'Terjadi kesalahan saat memuat data.';
                document.getElementById('previewEmpty').style.display = 'block';
            });
    }

    function closePreviewModal() {
        document.getElementById('previewModalBackdrop').style.display = 'none';
    }

    document.getElementById('btnDownloadConfirm').addEventListener('click', function() {
        if(currentPreviewAngkatan) {
            window.location.href = `/alumni/export-excel?angkatan=\${currentPreviewAngkatan}`;
            closePreviewModal();
        }
    });
</script>
HTML;

// Insert right before </body>
$content = str_replace('</body>', $modalCode . "\n</body>", $content);

file_put_contents($file, $content);
echo "Preview logic added.\n";
?>
