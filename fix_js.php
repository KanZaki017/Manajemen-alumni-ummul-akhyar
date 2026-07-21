<?php
$file = 'resources/views/alumni/index.blade.php';
$content = file_get_contents($file);

$newFunction = <<<JS
function openPreviewModal(angkatan) {
    if (!angkatan) {
        alert('Pilih angkatan terlebih dahulu');
        return;
    }
    
    currentPreviewAngkatan = angkatan;
    
    const backdrop = document.getElementById('previewModalBackdrop');
    const loading = document.getElementById('previewLoading');
    const table = document.getElementById('previewTable');
    const empty = document.getElementById('previewEmpty');
    const confirmBtn = document.getElementById('btnDownloadConfirm');
    const titleEl = document.getElementById('previewModalTitle');
    
    // Tampilkan modal
    backdrop.classList.add('open');
    loading.style.display = 'block';
    table.style.display = 'none';
    empty.style.display = 'none';
    confirmBtn.disabled = true;

    fetch('/alumni/export-preview?angkatan=' + encodeURIComponent(angkatan), {
        headers: {
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(function(response) {
        if (!response.ok) {
            throw new Error('HTTP error, status: ' + response.status);
        }
        return response.json();
    })
    .then(function(data) {
        loading.style.display = 'none';
        
        if (!data.data || data.data.length === 0) {
            empty.style.display = 'block';
            empty.innerText = 'Tidak ada data alumni untuk angkatan ' + angkatan;
            return;
        }

        // Set judul
        titleEl.innerText = data.title || 'Data Alumni ' + angkatan;
        
        // Render header tabel
        var theadHtml = '';
        data.headings.forEach(function(h) {
            theadHtml += '<th style="padding:6px 10px; border:1px solid #000; white-space:nowrap;">' + h + '</th>';
        });
        document.getElementById('previewThead').innerHTML = theadHtml;
        
        // Render body tabel
        var tbodyHtml = '';
        data.data.forEach(function(row) {
            tbodyHtml += '<tr>';
            row.forEach(function(cell) {
                tbodyHtml += '<td style="padding:5px 10px; border:1px solid #ddd;">' + (cell !== null && cell !== undefined ? cell : '') + '</td>';
            });
            tbodyHtml += '</tr>';
        });
        document.getElementById('previewTbody').innerHTML = tbodyHtml;
        
        table.style.display = 'table';
        confirmBtn.disabled = false;
    })
    .catch(function(error) {
        console.error('Preview error:', error);
        loading.style.display = 'none';
        empty.innerText = 'Terjadi kesalahan: ' + error.message;
        empty.style.display = 'block';
    });
}
JS;

// Use regex to replace the existing function openPreviewModal
$content = preg_replace('/function openPreviewModal\(angkatan\)\s*\{.*?\n    \}\n/s', $newFunction . "\n", $content);

file_put_contents($file, $content);
echo "JS replaced successfully.\n";
?>
