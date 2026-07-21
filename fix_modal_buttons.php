<?php
// Fix Admin
$fileAdmin = 'resources/views/admin/index.blade.php';
$html = file_get_contents($fileAdmin);
$html = str_replace('<i class="bi bi-floppy-fill"></i> Simpan Data', '<i class="bi bi-floppy-fill"></i> Simpan', $html);
$html = str_replace('<i class="bi bi-floppy-fill"></i> Simpan Perubahan', '<i class="bi bi-floppy-fill"></i> Simpan', $html);
$html = preg_replace('/(\.btn-modal-action\s*{[^}]*gap:\s*)8px/', '${1}12px', $html);
file_put_contents($fileAdmin, $html);
echo "Admin fixed\n";

// Fix Alumni
$fileAlumni = 'resources/views/alumni/index.blade.php';
$html = file_get_contents($fileAlumni);
$html = str_replace('<i class="bi bi-download"></i> Download Sekarang', '<i class="bi bi-download"></i> Download', $html);
$html = preg_replace('/(\.btn-modal-action\s*{[^}]*gap:\s*)8px/', '${1}12px', $html);
file_put_contents($fileAlumni, $html);
echo "Alumni fixed\n";
?>
