<?php
$file = 'resources/views/alumni/index.blade.php';
$content = file_get_contents($file);

// 1. Fix alumniForm inside populateForm
$content = str_replace(
    "const inputs = alumniForm.querySelectorAll('input:not([type=\"hidden\"]), select, textarea');",
    "const inputs = document.getElementById('alumniForm').querySelectorAll('input:not([type=\"hidden\"]), select, textarea');",
    $content
);

// 2. Fix staggerDelay
$content = str_replace(
    "document.querySelectorAll('.alumni-card').forEach((el, i) => {",
    "const staggerDelay = 30;\n    document.querySelectorAll('.alumni-card').forEach((el, i) => {",
    $content
);

// 3. Add calcAngkatan
$calcAngkatan = <<<JS
    function calcAngkatan() {
        const tgl = document.getElementById('form_tanggal_terima').value;
        const tingkat = document.getElementById('form_tingkat_awal').value;
        const display = document.getElementById('form_angkatan_display');
        const input = document.getElementById('form_angkatan');

        if (tgl && tingkat) {
            const d = new Date(tgl);
            let year = d.getFullYear();
            if (tingkat === 'X') year += 3;
            else if (tingkat === 'XI') year += 2;
            else if (tingkat === 'XII') year += 1;
            
            input.value = year;
            display.innerHTML = `<option value="\${year}" selected>\${year}</option>`;
        } else {
            input.value = '';
            display.innerHTML = '<option value="">- Otomatis -</option>';
        }
    }
JS;

// Insert calcAngkatan before showModalUI
$content = str_replace(
    "function showModalUI() {",
    $calcAngkatan . "\n\n    function showModalUI() {",
    $content
);

file_put_contents($file, $content);
echo "Fixes applied.\n";
?>
