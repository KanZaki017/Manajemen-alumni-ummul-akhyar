<?php
$file = 'resources/views/alumni/index.blade.php';
$content = file_get_contents($file);

$newCode = <<<JS
    var xhr = new XMLHttpRequest();
    xhr.open('GET', '/alumni/export-preview?angkatan=' + encodeURIComponent(angkatan), true);
    xhr.setRequestHeader('Accept', 'application/json');
    xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');

    xhr.onload = function() {
        loading.style.display = 'none';
        
        if (xhr.status !== 200) {
            empty.innerText = 'Error: ' + xhr.status;
            empty.style.display = 'block';
            return;
        }
        
        var data = JSON.parse(xhr.responseText);
        
        if (!data.data || data.data.length === 0) {
            empty.innerText = 'Tidak ada data alumni untuk angkatan ' + angkatan;
            empty.style.display = 'block';
            return;
        }

        titleEl.innerText = data.title || 'Data Alumni ' + angkatan;
        
        var theadHtml = '';
        data.headings.forEach(function(h) {
            theadHtml += '<th style="padding:6px 10px; border:1px solid #000; white-space:nowrap;">' + h + '</th>';
        });
        document.getElementById('previewThead').innerHTML = theadHtml;
        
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
    };

    xhr.onerror = function() {
        loading.style.display = 'none';
        empty.innerText = 'Terjadi kesalahan jaringan.';
        empty.style.display = 'block';
    };

    xhr.send();
JS;

$content = preg_replace('/fetch\(\'\/alumni\/export-preview\?angkatan=\'.*?\.catch\(function\(error\) \{.*?\n    \}\);/s', $newCode, $content);

file_put_contents($file, $content);
echo "Replaced fetch with XHR.\n";
?>
