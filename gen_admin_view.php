<?php
$alumniContent = file_get_contents('resources/views/alumni/index.blade.php');
preg_match('/<style>[\s\S]*?<\/style>/', $alumniContent, $matches);
$styles = $matches[0] ?? '';

// We need to keep the variables from AdminController: $admins.
$html = <<<HTML
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Kelola Admin - Sistem Informasi Manajemen Alumni</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/style.min.css" rel="stylesheet">
    $styles
</head>
<body>
    @include('layouts.partials.delete-modal', ['deleteModalId' => 'deleteModal', 'deleteNamaId' => 'deleteAdminName', 'confirmBtnId' => 'btnModalHapus', 'cancelFn' => 'closeDeleteModal()'])
    @include('layouts.partials.toast')

    <div class="app-wrapper">
        @include('layouts.partials.sidebar')
        <div class="main-content" id="mainContent">
            @include('layouts.partials.top-header', ['searchRoute' => 'kelola-admin.index', 'searchPlaceholder' => 'Cari Admin...'])

            <div class="content-area">
                <div class="filter-bar">
                    <div class="filter-left">
                        <h4 style="margin:0; font-weight:700; color:#1a1a1a;">Daftar Administrator</h4>
                    </div>
                    <div class="filter-right">
                        @if(Auth::user()->isSuperAdmin())
                        <button onclick="openAdminModal('add')" class="btn-tambah" style="background:#B71C1C; border:none; color:#fff;">
                            <i class="bi bi-plus-lg"></i> Tambah Admin
                        </button>
                        @endif
                    </div>
                </div>

                <div class="table-outer">
                    <div class="table-scroll-container pb-4">
                        <div class="desktop-cards p-3">
                            @forelse(\$admins as \$idx => \$a)
                            <div class="alumni-card" style="animation-delay:{{\$(\$idx)*30}}ms;">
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
            </div>
        </div>
    </div>

    @if(Auth::user()->isSuperAdmin())
    <button onclick="openAdminModal('add')" class="fab-btn" title="Tambah Admin" style="display: flex; align-items: center; justify-content: center; background:#B71C1C;">
        <i class="bi bi-plus-lg"></i>
    </button>
    @endif

    <!-- ADMIN MODAL -->
    <div class="alumni-modal-overlay" id="adminModalOverlay" onclick="closeAdminModal(event)">
        <div class="alumni-modal-container" id="adminModalContainer">
            <div class="alumni-modal-header">
                <span class="mobile-drag-handle d-md-none"></span>
                <div class="alumni-modal-title" id="adminModalTitle">Tambah Admin</div>
            </div>
            <div class="alumni-modal-body">
                <form id="adminForm" method="POST">
                    @csrf
                    <input type="hidden" name="_method" id="formMethod" value="POST">
                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="nama" id="inputNama" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" name="username" id="inputUsername" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Jabatan</label>
                        <input type="text" name="jabatan" id="inputJabatan" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password <small id="passHelp" class="text-muted"></small></label>
                        <input type="password" name="password" id="inputPassword" class="form-control">
                    </div>
                </form>
            </div>
            <div class="alumni-modal-footer">
                <button type="button" class="btn btn-secondary-custom" onclick="closeAdminModal()">Batal</button>
                <button type="button" class="btn btn-primary-custom" onclick="document.getElementById('adminForm').submit()" style="background:#B71C1C; color:white; border:none;">Simpan</button>
            </div>
        </div>
    </div>

    <script>
        const adminModalOverlay = document.getElementById('adminModalOverlay');
        const adminModalContainer = document.getElementById('adminModalContainer');
        const adminForm = document.getElementById('adminForm');
        const formMethod = document.getElementById('formMethod');
        const adminModalTitle = document.getElementById('adminModalTitle');
        const passHelp = document.getElementById('passHelp');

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

        function closeAdminModal(e) {
            if(e && e.target !== adminModalOverlay) return;
            adminModalOverlay.classList.remove('active');
            adminModalContainer.classList.remove('active');
        }

        function openDeleteModal(id, nama) {
            document.getElementById('deleteAdminName').textContent = nama;
            const form = document.getElementById('deleteModalForm');
            form.action = `/kelola-admin/\${id}`;
            document.getElementById('deleteModal').classList.add('active');
        }

        function closeDeleteModal() {
            document.getElementById('deleteModal').classList.remove('active');
        }

        function openSidebar() { document.getElementById('sidebar').classList.add('active'); document.getElementById('sidebarOverlay').classList.add('active'); }
        function closeSidebar() { document.getElementById('sidebar').classList.remove('active'); document.getElementById('sidebarOverlay').classList.remove('active'); }
    </script>
</body>
</html>
HTML;
file_put_contents('resources/views/admin/index.blade.php', $html);
echo "Admin view generated.\n";
?>
