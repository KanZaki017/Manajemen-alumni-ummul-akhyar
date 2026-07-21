<?php
$content = file_get_contents('resources/views/admin/index.blade.php');

$css = <<<CSS
        /* Photo Upload */
        .photo-upload-section {
            display: flex;
            flex-direction: column;
            align-items: center;
            margin-bottom: 8px;
        }

        .photo-square {
            width: 140px;
            height: 140px;
            border-radius: 12px;
            background: #f8fafc;
            border: 2px dashed #cbd5e1;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            color: #aaa;
            position: relative;
            cursor: pointer;
            transition: all 0.2s;
        }

        .photo-square:hover {
            border-color: #3b82f6;
            background: #eff6ff;
        }
        
        .photo-square img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .btn-hapus-foto {
            position: absolute;
            bottom: 8px;
            right: 8px;
            width: 32px;
            height: 32px;
            border-radius: 8px;
            background: #ef4444;
            color: white;
            border: none;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: 0 4px 10px rgba(239, 68, 68, 0.3);
            transition: transform 0.2s;
            z-index: 10;
        }

        .btn-hapus-foto:hover {
            transform: scale(1.1);
        }
CSS;

if (strpos($content, '.photo-square {') === false) {
    $content = str_replace('</style>', "\n" . $css . "\n</style>", $content);
}

// 2. Replace Admin Modal HTML and JS
$startModalHtml = '<!-- ADMIN MODAL -->';
$endModalHtml = '</html>'; // Wait, let's just replace from ADMIN MODAL to the end of the script

$oldContentPart = substr($content, strpos($content, '<!-- ADMIN MODAL -->'));

$newModalHtmlAndJs = <<<'HTML'
    <!-- ADMIN MODAL -->
    <div class="alumni-modal-backdrop" id="adminModal">
        <div class="alumni-modal-container" id="adminModalContainer">
            <form id="adminForm" method="POST" enctype="multipart/form-data" style="display:contents;">
                @csrf
                <input type="hidden" name="_method" id="formMethod" value="POST">
                <input type="hidden" name="hapus_foto" id="hapusFotoAdmin" value="0">
                
                <div class="alumni-modal-header">
                    <span class="mobile-drag-handle d-md-none"></span>
                    <div class="alumni-modal-title" id="adminModalTitle">Tambah Admin</div>
                </div>

                <div class="alumni-modal-body" style="background:#f8fafc;">
                    <div class="modal-profile-area">
                        <!-- Kiri: Foto Profil -->
                        <div class="photo-upload-section">
                            <div class="photo-square" id="photoUploadTrigger">
                                <div id="photoPreviewCircle" style="width:100%; height:100%; display:flex; align-items:center; justify-content:center;">
                                    <i class="bi bi-plus-lg" id="photoPlaceholder" style="font-size: 36px; color: #94a3b8;"></i>
                                </div>
                                <input type="file" name="foto_profil" id="inputFotoProfil" class="d-none" accept="image/*" style="display:none;">
                                <button type="button" class="btn-hapus-foto" id="btnHapusFoto" style="display:none;" onclick="hapusFotoProfil(event)">
                                    <i class="bi bi-trash3-fill"></i>
                                </button>
                            </div>
                            <div class="photo-upload-text" id="photoUploadText" style="font-size: 11px; color: #666; margin-top: 8px;">Maks. 2MB</div>
                        </div>

                        <!-- Kanan: Form Data -->
                        <div class="form-grid">
                            <div class="form-group full-width">
                                <label>Nama Lengkap</label>
                                <input type="text" name="nama" id="inputNama" class="form-control" required>
                            </div>
                            
                            <div class="form-group">
                                <label>Username</label>
                                <input type="text" name="username" id="inputUsername" class="form-control" required>
                            </div>

                            <div class="form-group">
                                <label>Jabatan</label>
                                <input type="text" name="jabatan" id="inputJabatan" class="form-control">
                            </div>

                            <div class="form-group" id="groupPeran">
                                <label>Peran (Role)</label>
                                <select name="role" id="inputRole" class="form-control" required>
                                    <option value="admin">Admin</option>
                                    @if(Auth::user()->isSuperAdmin())
                                    <option value="superadmin">Super Admin</option>
                                    @endif
                                </select>
                            </div>

                            <div class="form-group full-width">
                                <label>Password</label>
                                <div style="position:relative;">
                                    <input type="password" name="password" id="inputPassword" class="form-control" required>
                                    <i class="bi bi-eye-slash" id="togglePasswordIcon" style="position:absolute; right:12px; top:50%; transform:translateY(-50%); cursor:pointer; color:#64748b; font-size:16px;" onclick="togglePassword()"></i>
                                </div>
                                <small id="passHelp" class="text-muted d-block mt-1" style="font-size:11px;"></small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="alumni-modal-footer" id="modalFooterAdd">
                    <button type="button" class="btn-modal-action btn-secondary-action" onclick="closeAdminModal()">
                        Batal
                    </button>
                    <button type="submit" class="btn-modal-action btn-primary-action" id="btnSubmitAdd" style="background:#B71C1C; color:white; border:none; padding:10px 20px; border-radius:10px; font-weight:600; cursor:pointer;">
                        <i class="bi bi-floppy-fill"></i> Simpan Data
                    </button>
                </div>
                
                <div class="alumni-modal-footer" id="modalFooterView" style="display:none;">
                    <button type="button" class="btn-modal-action btn-secondary-action" onclick="closeAdminModal()">
                        Tutup
                    </button>
                </div>
                
                <div class="alumni-modal-footer" id="modalFooterEdit" style="display:none;">
                    <button type="button" class="btn-modal-action btn-secondary-action" onclick="closeAdminModal()">
                        Batal
                    </button>
                    <button type="submit" class="btn-modal-action btn-primary-action" id="btnSubmitEdit" style="background:#B71C1C; color:white; border:none; padding:10px 20px; border-radius:10px; font-weight:600; cursor:pointer;">
                        <i class="bi bi-floppy-fill"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>

<script>
    const adminModal = document.getElementById('adminModal');
    const adminModalContainer = document.getElementById('adminModalContainer');
    const adminForm = document.getElementById('adminForm');
    const formMethod = document.getElementById('formMethod');
    const adminModalTitle = document.getElementById('adminModalTitle');
    const passHelp = document.getElementById('passHelp');

    function openAdminModal(mode, id = null, nama = '', username = '', jabatan = '', role = 'admin', fotoUrl = '') {
        const inputs = adminForm.querySelectorAll('input, select');
        
        // Hide all footers
        document.getElementById('modalFooterAdd').style.display = 'none';
        document.getElementById('modalFooterView').style.display = 'none';
        document.getElementById('modalFooterEdit').style.display = 'none';
        
        // Reset Foto
        document.getElementById('hapusFotoAdmin').value = '0';
        document.getElementById('inputFotoProfil').value = '';
        if (fotoUrl) {
            document.getElementById('photoPreviewCircle').innerHTML = `<img src="${fotoUrl}" alt="Foto Profil" style="width:100%; height:100%; object-fit:cover; border-radius:10px;">`;
            if (mode !== 'view') {
                document.getElementById('btnHapusFoto').style.display = 'flex';
                document.getElementById('photoUploadText').style.display = 'none';
            } else {
                document.getElementById('btnHapusFoto').style.display = 'none';
                document.getElementById('photoUploadText').style.display = 'none';
            }
        } else {
            document.getElementById('photoPreviewCircle').innerHTML = '<i class="bi bi-plus-lg" id="photoPlaceholder" style="font-size: 36px; color: #94a3b8;"></i>';
            document.getElementById('btnHapusFoto').style.display = 'none';
            if (mode !== 'view') {
                document.getElementById('photoUploadText').style.display = 'block';
            } else {
                document.getElementById('photoUploadText').style.display = 'none';
            }
        }
        
        if(mode === 'add') {
            adminModalTitle.textContent = 'Tambah Admin';
            adminForm.action = "/kelola-admin";
            formMethod.value = 'POST';
            document.getElementById('inputNama').value = '';
            document.getElementById('inputUsername').value = '';
            document.getElementById('inputJabatan').value = '';
            document.getElementById('inputRole').value = 'admin';
            document.getElementById('inputPassword').required = true;
            document.getElementById('inputPassword').value = '';
            passHelp.textContent = '';
            
            inputs.forEach(el => el.disabled = false);
            document.getElementById('modalFooterAdd').style.display = 'flex';
            
        } else if(mode === 'edit') {
            adminModalTitle.textContent = 'Edit Admin';
            adminForm.action = `/kelola-admin/${id}`;
            formMethod.value = 'PUT';
            document.getElementById('inputNama').value = nama;
            document.getElementById('inputUsername').value = username;
            document.getElementById('inputJabatan').value = jabatan;
            document.getElementById('inputRole').value = role;
            document.getElementById('inputPassword').required = false;
            document.getElementById('inputPassword').value = '';
            passHelp.textContent = 'Kosongkan jika tidak ingin mengubah password';
            
            inputs.forEach(el => el.disabled = false);
            document.getElementById('modalFooterEdit').style.display = 'flex';
            
        } else if(mode === 'view') {
            adminModalTitle.textContent = 'Detail Admin';
            adminForm.action = '#';
            formMethod.value = '';
            document.getElementById('inputNama').value = nama;
            document.getElementById('inputUsername').value = username;
            document.getElementById('inputJabatan').value = jabatan;
            document.getElementById('inputRole').value = role;
            document.getElementById('inputPassword').required = false;
            document.getElementById('inputPassword').value = '********';
            passHelp.textContent = '';
            
            inputs.forEach(el => {
                if (el.name !== '_token') el.disabled = true;
            });
            document.getElementById('modalFooterView').style.display = 'flex';
        }

        adminModal.style.display = 'flex';
        // Trigger reflow
        void adminModal.offsetWidth;
        adminModal.classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    function closeAdminModal(e = null) {
        if(e && e.target !== adminModal && e.target.closest('.btn-modal-close') === null) return;
        adminModal.classList.remove('active');
        adminModal.classList.add('closing');
        setTimeout(() => {
            adminModal.classList.remove('closing');
            adminModal.style.display = 'none';
            document.body.style.overflow = '';
        }, 250);
    }
    
    function togglePassword() {
        const passInput = document.getElementById('inputPassword');
        const passIcon = document.getElementById('togglePasswordIcon');
        if (passInput.type === 'password') {
            passInput.type = 'text';
            passIcon.classList.remove('bi-eye-slash');
            passIcon.classList.add('bi-eye');
        } else {
            passInput.type = 'password';
            passIcon.classList.remove('bi-eye');
            passIcon.classList.add('bi-eye-slash');
        }
    }
    
    // Photo Upload JS
    document.getElementById('photoUploadTrigger').addEventListener('click', function(e) {
        if(document.getElementById('adminModalTitle').textContent === 'Detail Admin') return;
        if(e.target.closest('#btnHapusFoto')) return;
        document.getElementById('inputFotoProfil').click();
    });

    document.getElementById('inputFotoProfil').addEventListener('change', function(e) {
        if (this.files && this.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('photoPreviewCircle').innerHTML = `<img src="${e.target.result}" alt="Foto Profil" style="width:100%; height:100%; object-fit:cover; border-radius:10px;">`;
                document.getElementById('photoUploadText').style.display = 'none';
                document.getElementById('btnHapusFoto').style.display = 'flex';
                document.getElementById('hapusFotoAdmin').value = '0';
            }
            reader.readAsDataURL(this.files[0]);
        }
    });

    function hapusFotoProfil(e) {
        e.stopPropagation();
        document.getElementById('inputFotoProfil').value = '';
        document.getElementById('photoPreviewCircle').innerHTML = '<i class="bi bi-plus-lg" id="photoPlaceholder" style="font-size: 36px; color: #94a3b8;"></i>';
        document.getElementById('btnHapusFoto').style.display = 'none';
        document.getElementById('photoUploadText').style.display = 'block';
        document.getElementById('hapusFotoAdmin').value = '1';
    }

    document.addEventListener('keydown', function(e) {
        if(e.key === 'Escape' && adminModal.classList.contains('active')) {
            closeAdminModal();
        }
    });
</script>
</body>
</html>
HTML;

$content = str_replace($oldContentPart, $newModalHtmlAndJs, $content);
file_put_contents('resources/views/admin/index.blade.php', $content);
echo "Modal updated.";
?>
