<?php
$alumniFile = 'resources/views/alumni/index.blade.php';
$alumniContent = file_get_contents($alumniFile);

$openAlumniModalJs = <<<JS
    function openAlumniModal(mode, id = null) {
        const alumniForm = document.getElementById('alumniForm');
        const titleEl = document.getElementById('alumniModalTitle');
        
        // Reset form
        alumniForm.reset();
        const allInputs = alumniForm.querySelectorAll('input:not([type="hidden"]), select, textarea');
        allInputs.forEach(input => input.disabled = false);
        
        const formAngkatanDisplay = document.getElementById('form_angkatan_display');
        if (formAngkatanDisplay) formAngkatanDisplay.disabled = true;
        
        const toggleWaliCheck = document.getElementById('toggleWaliCheck');
        if (toggleWaliCheck) toggleWaliCheck.checked = false;
        
        const guardianFields = document.getElementById('guardianFields');
        if (guardianFields) guardianFields.classList.remove('active');
        
        const guardianToggleBox = document.getElementById('guardianToggleBox');
        if (guardianToggleBox) guardianToggleBox.style.display = 'flex';
        
        const photoPreview = document.getElementById('fotoProfilPreview');
        if (photoPreview) {
            photoPreview.src = "/images/default-avatar.png"; // Fallback, will be replaced if data has photo
        }

        // Setup UI for mode
        const btnSubmitEdit = document.getElementById('btnSubmitEdit');
        const btnSubmitAdd = document.getElementById('btnSubmitAdd');
        
        if (mode === 'add') {
            titleEl.textContent = 'Tambah Data Alumni';
            document.getElementById('modalFooterAdd').style.display = 'flex';
            document.getElementById('modalFooterEdit').style.display = 'none';
            document.getElementById('modalFooterView').style.display = 'none';
            
            alumniForm.action = "/alumni";
            document.getElementById('alumniFormMethod').value = 'POST';
            document.getElementById('alumniId').value = '';
            
            showModalUI();
        } else if (mode === 'edit' || mode === 'view') {
            titleEl.textContent = mode === 'edit' ? 'Edit Data Alumni' : 'Detail Data Alumni';
            document.getElementById('modalFooterAdd').style.display = 'none';
            document.getElementById('modalFooterEdit').style.display = mode === 'edit' ? 'flex' : 'none';
            document.getElementById('modalFooterView').style.display = mode === 'view' ? 'flex' : 'none';
            
            alumniForm.action = `/alumni/\${id}`;
            document.getElementById('alumniFormMethod').value = 'PUT';
            document.getElementById('alumniId').value = id;

            // Fetch data
            fetch(`/alumni/\${id}`, {
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(res => res.json())
            .then(res => {
                if (res.success) {
                    populateForm(res.data, mode === 'view');
                    showModalUI();
                } else {
                    alert('Gagal mengambil data alumni.');
                }
            })
            .catch(err => {
                console.error(err);
                alert('Terjadi kesalahan jaringan saat mengambil data.');
            });
        }
    }

JS;

$alumniContent = str_replace(
    'function populateForm(data, isViewMode) {',
    $openAlumniModalJs . "\n    function populateForm(data, isViewMode) {",
    $alumniContent
);

file_put_contents($alumniFile, $alumniContent);
echo "Injected openAlumniModal successfully.\n";

$adminFile = 'resources/views/admin/index.blade.php';
$adminContent = file_get_contents($adminFile);

$adminModalJs = <<<JS
<script>
    function openDeleteModal(id, nama) {
        document.getElementById('deleteAdminName').textContent = nama;
        document.getElementById('deleteModalForm').action = `/kelola-admin/\${id}`;
        const backdrop = document.getElementById('deleteModal');
        backdrop.style.display = 'flex';
        requestAnimationFrame(() => backdrop.classList.add('active'));
    }

    function closeDeleteModal(callback) {
        const box = document.getElementById('deleteModalBox');
        const backdrop = document.getElementById('deleteModal');
        box.classList.add('closing');
        backdrop.classList.remove('active');
        setTimeout(() => {
            backdrop.style.display = 'none';
            box.classList.remove('closing');
            if (callback && typeof callback === 'function') callback();
        }, 200);
    }
    
    document.addEventListener('DOMContentLoaded', function() {
        const deleteForm = document.getElementById('deleteModalForm');
        if (deleteForm) {
            deleteForm.addEventListener('submit', function(e) {
                e.preventDefault();
                const btn = document.getElementById('btnModalHapus');
                const originalText = btn.innerHTML;
                btn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Menghapus...';
                btn.disabled = true;
                
                fetch(this.action, {
                    method: 'POST',
                    body: new FormData(this),
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    }
                })
                .then(res => res.json())
                .then(res => {
                    if (res.success) {
                        window.location.reload();
                    } else {
                        alert(res.message || 'Gagal menghapus admin.');
                    }
                })
                .catch(err => {
                    console.error('Delete error:', err);
                    alert('Terjadi kesalahan jaringan.');
                })
                .finally(() => {
                    btn.innerHTML = originalText;
                    btn.disabled = false;
                    closeDeleteModal();
                });
            });
        }
    });
</script>
</body>
</html>
JS;

$adminContent = str_replace(
    '</body>',
    $adminModalJs,
    $adminContent
);
$adminContent = str_replace('</html>', '', $adminContent); // Removed to prevent dup since the JS string already contains it.

file_put_contents($adminFile, $adminContent);
echo "Injected delete functions into admin/index.blade.php successfully.\n";
?>
