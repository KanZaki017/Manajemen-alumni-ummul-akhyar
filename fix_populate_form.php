<?php
$content = file_get_contents('resources/views/alumni/index.blade.php');

$oldPopulateFoto = <<<'JS'
        if (data.foto_profil) {
            document.getElementById('photoPreviewCircle').innerHTML = `<img src="/storage/${data.foto_profil}" alt="Foto Profil">`;
            document.getElementById('photoUploadText').style.display = 'none';
            document.getElementById('btnHapusFoto').style.display = isViewMode ? 'none' : 'block';
        } else {
            document.getElementById('photoPreviewCircle').innerHTML = '<i class="bi bi-person-fill" id="photoPlaceholder"></i>';
            document.getElementById('photoUploadText').style.display = 'block';
            document.getElementById('btnHapusFoto').style.display = 'none';
        }
JS;

$newPopulateFoto = <<<'JS'
        if (data.foto_profil) {
            document.getElementById('photoPreviewCircle').innerHTML = `<img src="/storage/${data.foto_profil}" alt="Foto Profil" style="width:100%; height:100%; object-fit:cover; border-radius:12px;">`;
            const txt = document.getElementById('photoUploadText');
            if(txt) txt.style.display = 'none';
            const btn = document.getElementById('btnHapusFoto');
            if(btn) btn.style.display = isViewMode ? 'none' : 'flex';
        } else {
            document.getElementById('photoPreviewCircle').innerHTML = '<i class="bi bi-plus-lg" style="font-size:36px;color:#94a3b8;"></i>';
            const txt = document.getElementById('photoUploadText');
            if(txt) txt.style.display = 'block';
            const btn = document.getElementById('btnHapusFoto');
            if(btn) btn.style.display = 'none';
        }
JS;
$content = str_replace($oldPopulateFoto, $newPopulateFoto, $content);

file_put_contents('resources/views/alumni/index.blade.php', $content);
echo "populateForm updated.";
?>
