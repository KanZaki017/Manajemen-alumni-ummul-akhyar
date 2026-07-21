<?php
$content = file_get_contents('resources/views/admin/index.blade.php');

$oldTableOuter = <<<HTML
                <div class="table-outer">
                    <div class="table-scroll-container pb-4">
                        <div class="desktop-cards p-3">
                            @forelse(\$admins as \$idx => \$a)
                            <div class="alumni-card" style="animation-delay:{{ \$idx * 30 }}ms;">
                                <div class="card-top-row" style="display:contents;">
                                    <div class="card-avatar-new">
                                        <i class="bi bi-person-fill" style="font-size: 36px; color: #888;"></i>
                                    </div>
                                    <div class="card-zone-2">
                                        <div class="cz2-name">{{ \$a->nama }}</div>
                                        <div class="cz2-nisn">Username : {{ \$a->username }}</div>
                                        <div class="cz2-angkatan">Role : {{ \$a->role === 'super_admin' ? 'Super Admin' : 'Admin' }}</div>
                                    </div>
                                    <div class="card-zone-3">
                                        <div class="cz3-ttl">Jabatan : {{ \$a->jabatan ?? '-' }}</div>
                                    </div>
                                </div>
                                <div class="card-zone-4">
                                    @if(Auth::user()->isSuperAdmin() || Auth::id() == \$a->id)
                                    <button onclick="openAdminModal('edit', {{ \$a->id }}, '{{ addslashes(\$a->nama) }}', '{{ addslashes(\$a->username) }}', '{{ addslashes(\$a->jabatan) }}')" class="btn-card-action edit" style="background:#ffc107; color:#000; border:none;">
                                        <i class="bi bi-pencil-fill"></i> Edit
                                    </button>
                                    @endif
                                    @if(Auth::user()->isSuperAdmin() && Auth::id() != \$a->id)
                                    <button class="btn-card-action hapus" onclick="openDeleteModal({{ \$a->id }}, '{{ addslashes(\$a->nama) }}')" style="background:#dc3545; color:white; border:none;">
                                        <i class="bi bi-trash3-fill"></i> Hapus
                                    </button>
                                    @endif
                                </div>
                            </div>
                            @empty
                            <div class="p-4 text-center text-muted">Belum ada admin lain.</div>
                            @endforelse
                        </div>
                    </div>
                </div>
HTML;

$newTableOuter = <<<HTML
                <!-- Section Super Admin -->
                <h5 style="margin-top:20px; font-weight:700; color:#1a1a1a;">Super Admin</h5>
                <div class="table-outer mb-4" style="animation:none;">
                    <div class="table-scroll-container pb-2">
                        <div class="desktop-cards p-3">
                            @forelse(\$superAdmins as \$idx => \$a)
                            <div class="alumni-card" style="animation-delay:{{ \$idx * 30 }}ms;">
                                <div class="card-top-row" style="display:contents;">
                                    <div class="card-avatar-new">
                                        <i class="bi bi-person-fill" style="font-size: 36px; color: #888;"></i>
                                    </div>
                                    <div class="card-zone-2">
                                        <div class="cz2-name">{{ \$a->nama }}</div>
                                        <div class="cz2-nisn">Username : {{ \$a->username }}</div>
                                    </div>
                                    <div class="card-zone-3">
                                        <div class="cz3-ttl">Jabatan : {{ \$a->jabatan ?? '-' }}</div>
                                        <div style="margin-top:4px;">
                                            <span style="background:#091e99; color:#fff; padding:4px 8px; border-radius:4px; font-size:12px; font-weight:600;">Super Admin</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-zone-4">
                                    <button onclick="openAdminModal('view', {{ \$a->id }}, '{{ addslashes(\$a->nama) }}', '{{ addslashes(\$a->username) }}', '{{ addslashes(\$a->jabatan) }}')" class="btn-card-action lihat" style="background:#28a745; color:white; border:none;">
                                        <i class="bi bi-eye-fill"></i> Lihat
                                    </button>
                                    @if(Auth::user()->isSuperAdmin() || Auth::id() == \$a->id)
                                    <button onclick="openAdminModal('edit', {{ \$a->id }}, '{{ addslashes(\$a->nama) }}', '{{ addslashes(\$a->username) }}', '{{ addslashes(\$a->jabatan) }}')" class="btn-card-action edit" style="background:#ffc107; color:#000; border:none;">
                                        <i class="bi bi-pencil-fill"></i> Edit
                                    </button>
                                    @endif
                                    @if(Auth::user()->isSuperAdmin() && Auth::id() != \$a->id)
                                    <button class="btn-card-action hapus" onclick="openDeleteModal({{ \$a->id }}, '{{ addslashes(\$a->nama) }}')" style="background:#E43134; color:white; border:none;">
                                        <i class="bi bi-trash3-fill"></i> Hapus
                                    </button>
                                    @endif
                                </div>
                            </div>
                            @empty
                            <div class="p-4 text-center text-muted">Data Kosong</div>
                            @endforelse
                        </div>
                    </div>
                </div>

                <!-- Section Admin -->
                <h5 style="font-weight:700; color:#1a1a1a;">Admin</h5>
                <div class="table-outer mb-4" style="animation:none;">
                    <div class="table-scroll-container pb-2">
                        <div class="desktop-cards p-3">
                            @forelse(\$admins as \$idx => \$a)
                            <div class="alumni-card" style="animation-delay:{{ \$idx * 30 }}ms;">
                                <div class="card-top-row" style="display:contents;">
                                    <div class="card-avatar-new">
                                        <i class="bi bi-person-fill" style="font-size: 36px; color: #888;"></i>
                                    </div>
                                    <div class="card-zone-2">
                                        <div class="cz2-name">{{ \$a->nama }}</div>
                                        <div class="cz2-nisn">Username : {{ \$a->username }}</div>
                                    </div>
                                    <div class="card-zone-3">
                                        <div class="cz3-ttl">Jabatan : {{ \$a->jabatan ?? '-' }}</div>
                                        <div style="margin-top:4px;">
                                            <span style="background:#dc3545; color:#fff; padding:4px 8px; border-radius:4px; font-size:12px; font-weight:600;">Admin</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-zone-4">
                                    <button onclick="openAdminModal('view', {{ \$a->id }}, '{{ addslashes(\$a->nama) }}', '{{ addslashes(\$a->username) }}', '{{ addslashes(\$a->jabatan) }}')" class="btn-card-action lihat" style="background:#28a745; color:white; border:none;">
                                        <i class="bi bi-eye-fill"></i> Lihat
                                    </button>
                                    @if(Auth::user()->isSuperAdmin() || Auth::id() == \$a->id)
                                    <button onclick="openAdminModal('edit', {{ \$a->id }}, '{{ addslashes(\$a->nama) }}', '{{ addslashes(\$a->username) }}', '{{ addslashes(\$a->jabatan) }}')" class="btn-card-action edit" style="background:#ffc107; color:#000; border:none;">
                                        <i class="bi bi-pencil-fill"></i> Edit
                                    </button>
                                    @endif
                                    @if(Auth::user()->isSuperAdmin() && Auth::id() != \$a->id)
                                    <button class="btn-card-action hapus" onclick="openDeleteModal({{ \$a->id }}, '{{ addslashes(\$a->nama) }}')" style="background:#E43134; color:white; border:none;">
                                        <i class="bi bi-trash3-fill"></i> Hapus
                                    </button>
                                    @endif
                                </div>
                            </div>
                            @empty
                            <div class="p-4 text-center text-muted">Data Kosong</div>
                            @endforelse
                        </div>
                    </div>
                </div>
HTML;

$content = str_replace($oldTableOuter, $newTableOuter, $content);

// Update JS function openAdminModal to handle 'view' mode
$oldJsFunc = <<<JS
        function openAdminModal(mode, id = null, nama = '', username = '', jabatan = '') {
            if(mode === 'add') {
                adminModalTitle.textContent = 'Tambah Admin';
                adminForm.action = "{{ route('kelola-admin.store') }}";
                formMethod.value = 'POST';
                document.getElementById('inputNama').value = '';
                document.getElementById('inputUsername').value = '';
                document.getElementById('inputJabatan').value = '';
                document.getElementById('inputPassword').required = true;
                passHelp.textContent = '';
            } else {
                adminModalTitle.textContent = 'Edit Admin';
                adminForm.action = `/kelola-admin/\${id}`;
                formMethod.value = 'PUT';
                document.getElementById('inputNama').value = nama;
                document.getElementById('inputUsername').value = username;
                document.getElementById('inputJabatan').value = jabatan;
                document.getElementById('inputPassword').required = false;
                passHelp.textContent = '(Kosongkan jika tidak ingin mengubah password)';
            }
            adminModalOverlay.classList.add('active');
            adminModalContainer.classList.add('active');
        }
JS;

$newJsFunc = <<<JS
        function openAdminModal(mode, id = null, nama = '', username = '', jabatan = '') {
            const inputs = adminForm.querySelectorAll('input');
            const submitBtn = adminForm.nextElementSibling ? adminForm.nextElementSibling.querySelector('.btn-primary-custom') : document.querySelector('.btn-primary-custom');
            
            if(mode === 'add') {
                adminModalTitle.textContent = 'Tambah Admin';
                adminForm.action = "{{ route('kelola-admin.store') }}";
                formMethod.value = 'POST';
                document.getElementById('inputNama').value = '';
                document.getElementById('inputUsername').value = '';
                document.getElementById('inputJabatan').value = '';
                document.getElementById('inputPassword').required = true;
                passHelp.textContent = '';
                
                inputs.forEach(el => el.disabled = false);
                if(submitBtn) submitBtn.style.display = 'inline-block';
                
            } else if(mode === 'edit') {
                adminModalTitle.textContent = 'Edit Admin';
                adminForm.action = `/kelola-admin/\${id}`;
                formMethod.value = 'PUT';
                document.getElementById('inputNama').value = nama;
                document.getElementById('inputUsername').value = username;
                document.getElementById('inputJabatan').value = jabatan;
                document.getElementById('inputPassword').required = false;
                passHelp.textContent = '(Kosongkan jika tidak ingin mengubah password)';
                
                inputs.forEach(el => el.disabled = false);
                if(submitBtn) submitBtn.style.display = 'inline-block';
                
            } else if(mode === 'view') {
                adminModalTitle.textContent = 'Lihat Admin';
                document.getElementById('inputNama').value = nama;
                document.getElementById('inputUsername').value = username;
                document.getElementById('inputJabatan').value = jabatan;
                document.getElementById('inputPassword').value = '';
                passHelp.textContent = '';
                
                inputs.forEach(el => el.disabled = true);
                if(submitBtn) submitBtn.style.display = 'none';
            }
            adminModalOverlay.classList.add('active');
            adminModalContainer.classList.add('active');
        }
JS;

$content = str_replace($oldJsFunc, $newJsFunc, $content);

file_put_contents('resources/views/admin/index.blade.php', $content);
echo "View split into two sections successfully.\n";
?>
