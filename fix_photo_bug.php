<?php
$file = 'resources/views/alumni/index.blade.php';

if (file_exists($file)) {
    $c = file_get_contents($file);
    
    // 1. Fix event bubbling by adding event.stopPropagation()
    $oldDiv = '<div class="photo-overlay" id="photoOverlay" onclick="hapusFotoProfil()"><i class="bi bi-trash-fill"></i></div>';
    $newDiv = '<div class="photo-overlay" id="photoOverlay" onclick="event.stopPropagation(); hapusFotoProfil()"><i class="bi bi-trash-fill"></i></div>';
    $c = str_replace($oldDiv, $newDiv, $c);
    
    // 2. Add the missing hapusFotoProfil() function
    $newFunction = <<<JS
    function closePreviewModal() {
        document.getElementById('previewModalBackdrop').classList.remove('open');
    }

    function hapusFotoProfil() {
        document.getElementById('photoPreviewCircle').innerHTML = '<i class="bi bi-person-fill" style="font-size:2.5rem; color:#94a3b8;"></i>';
        document.getElementById('fotoProfilInput').value = '';
        if(document.getElementById('hapusFotoInput')) {
            document.getElementById('hapusFotoInput').value = '1';
        }
        document.getElementById('photoUploadTrigger').classList.remove('has-photo');
        const text = document.getElementById('photoUploadText');
        if (text) text.style.display = 'block';
    }
JS;

    $oldFunction = <<<JS
    function closePreviewModal() {
        document.getElementById('previewModalBackdrop').classList.remove('open');
    }
JS;
    
    $c = str_replace($oldFunction, $newFunction, $c);

    file_put_contents($file, $c);
}
echo "Photo upload bug fixed.\n";
?>
