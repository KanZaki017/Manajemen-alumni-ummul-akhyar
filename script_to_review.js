
    /* - HELPER - Avatar Color Generator (consistent per name) - */

    // Close all kebab menus on outside click or scroll
    
    

    /* - RIPPLE EFFECT - */
    document.querySelectorAll('.btn-filter').forEach(btn => {
        btn.addEventListener('mousedown', function(e) {
            const r = document.createElement('span');
            r.classList.add('ripple');
            const rect = this.getBoundingClientRect();
            const size = Math.max(rect.width, rect.height);
            r.style.width = r.style.height = size + 'px';
            r.style.left = (e.clientX - rect.left - size / 2) + 'px';
            r.style.top  = (e.clientY - rect.top  - size / 2) + 'px';
            this.appendChild(r);
            setTimeout(() => r.remove(), 600);
        });
    });

    /* - DELETE MODAL - */
    function openDeleteModal(id, nama) {
        // Tutup kebab menu yang masih terbuka sebelum modal hapus tampil
        
        document.getElementById('deleteAlumniName').textContent = nama;
        document.getElementById('deleteModalForm').action = `/alumni/${id}`;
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
            if (callback) callback();
        }, 200);
    }

    // Prevent closing when clicking outside the delete modal
    // document.getElementById('deleteModal').addEventListener('click', function(e) { if(e.target === this) closeDeleteModal(); });

    // Handle delete with row animation
    document.getElementById('deleteModalForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const form = this;
        const url = form.action;
        const csrf = document.querySelector('meta[name="csrf-token"]').content;

        const rowIdMatch = url.match(/\/alumni\/(\d+)/);
        const alumniId = rowIdMatch ? rowIdMatch[1] : null;

        const box = document.getElementById('deleteModalBox');
        const backdrop = document.getElementById('deleteModal');
        box.style.transition = 'transform 0.2s ease, opacity 0.2s ease';
        box.style.transform = 'translateY(20px)';
        box.style.opacity = '0';
        backdrop.style.background = 'rgba(0,0,0,0)';
        setTimeout(() => {
            backdrop.style.display = 'none';
            box.style.transform = '';
            box.style.opacity = '';

            fetch(url, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrf,
                    'X-HTTP-Method-Override': 'DELETE',
                    'Accept': 'application/json',
                },
                body: new URLSearchParams({ '_method': 'DELETE', '_token': csrf }),
            })
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    animateRowDelete(alumniId);
                    showToast('success', 'Data alumni berhasil dihapus.');
                }
            })
            .catch(() => { window.location.reload(); });
        }, 200);
    });

    function animateRowDelete(id) {
        // Desktop row
        const row = document.getElementById('row-' + id);
        if (row) {
            row.style.background = '#ffeaea';
            row.style.transition = 'all 0.35s ease';
            setTimeout(() => {
                row.style.maxHeight = row.offsetHeight + 'px';
                row.style.overflow  = 'hidden';
                setTimeout(() => {
                    row.style.maxHeight = '0';
                    row.style.padding   = '0';
                    row.style.opacity   = '0';
                    setTimeout(() => row.remove(), 400);
                }, 80);
            }, 200);
        }

        // Mobile card
        const card = document.getElementById('card-' + id);
        if (card) {
            card.style.background = '#ffeaea';
            card.style.transition = 'all 0.35s ease';
            setTimeout(() => {
                card.style.maxHeight = card.offsetHeight + 'px';
                card.style.overflow  = 'hidden';
                setTimeout(() => {
                    card.style.maxHeight = '0';
                    card.style.margin    = '0';
                    card.style.padding   = '0';
                    card.style.opacity   = '0';
                    setTimeout(() => card.remove(), 400);
                }, 80);
            }, 200);
        }
    }



    
    document.querySelectorAll('.alumni-card').forEach((el, i) => {
        el.style.animationDelay = (i * staggerDelay) + 'ms';
    });

    // - EXCEL DOWNLOAD LOGIC -
    const currentAngkatanFilter = new URLSearchParams(window.location.search).get('angkatan');
    const btnDownloadExcel = document.getElementById('btnDownloadExcel');
    
    if (currentAngkatanFilter && btnDownloadExcel) {
        checkAngkatanData(currentAngkatanFilter);
    }

    function checkAngkatanData(angkatan) {
        if (!angkatan || !btnDownloadExcel) { hideDownloadButton(); return; }
        
        fetch(`/alumni/check-angkatan?angkatan=${encodeURIComponent(angkatan)}`, {
            headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
        })
        .then(res => res.json())
        .then(data => {
            if (data.hasData) { showDownloadButton(angkatan); }
            else { hideDownloadButton(); }
        })
        .catch(() => hideDownloadButton());
    }

    function showDownloadButton(angkatan) {
        if (!btnDownloadExcel) return;
        const textSpan = document.getElementById('btnDownloadExcelText');
        if (textSpan) textSpan.textContent = 'Unduh Data ' + angkatan;
        btnDownloadExcel.classList.add('show-excel');
    }

    function hideDownloadButton() {
        if (!btnDownloadExcel) return;
        btnDownloadExcel.classList.remove('show-excel');
    }

    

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
            
            alumniForm.action = `/alumni/${id}`;
            document.getElementById('alumniFormMethod').value = 'PUT';
            document.getElementById('alumniId').value = id;

            // Fetch data
            fetch(`/alumni/${id}`, {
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

    function populateForm(data, isViewMode) {
        // Map all scalar fields
        const fieldMap = {
            'nama': 'form_nama',
            'nis_lokal': 'form_nis_lokal',
            'nisn': 'form_nisn',
            'jenis_kelamin': 'form_jenis_kelamin',
            'tempat_lahir': 'form_tempat_lahir',
            'tanggal_lahir': 'form_tanggal_lahir',
            'alamat': 'form_alamat',
            'agama': 'form_agama',
            'status_keluarga': 'form_status_keluarga',
            'anak_ke': 'form_anak_ke',
            'tingkat_awal': 'form_tingkat_awal',
            'angkatan': 'form_angkatan',
            'sekolah_asal': 'form_sekolah_asal',
            'tanggal_terima': 'form_tanggal_terima',
            'nama_ayah': 'form_nama_ayah',
            'pekerjaan_ayah': 'form_pekerjaan_ayah',
            'nama_ibu': 'form_nama_ibu',
            'pekerjaan_ibu': 'form_pekerjaan_ibu',
            'alamat_orang_tua': 'form_alamat_orang_tua',
            'nama_wali': 'form_nama_wali',
            'pekerjaan_wali': 'form_pekerjaan_wali',
            'alamat_wali': 'form_alamat_wali',
        };

        for (const [dataKey, elId] of Object.entries(fieldMap)) {
            const el = document.getElementById(elId);
            if (!el) continue;
            const val = data[dataKey];
            if (val === null || val === undefined) {
                el.value = '';
                continue;
            }
            // Date fields: strip time portion
            if (dataKey === 'tanggal_lahir' || dataKey === 'tanggal_terima') {
                el.value = val ? String(val).split('T')[0] : '';
            } else {
                el.value = val;
            }
        }

        // Populate angkatan display dropdown
        const angkatanDisplay = document.getElementById('form_angkatan_display');
        const angkatanVal = data.angkatan;
        if (angkatanDisplay) {
            if (angkatanVal) {
                angkatanDisplay.innerHTML = `<option value="${angkatanVal}" selected>${angkatanVal}</option>`;
            } else {
                angkatanDisplay.innerHTML = '<option value="">- Otomatis -</option>';
            }
            angkatanDisplay.disabled = true;
        }
        
        // Show wali fields if any wali data exists
        if (data.nama_wali || data.pekerjaan_wali || data.alamat_wali) {
            document.getElementById('toggleWaliCheck').checked = true;
            document.getElementById('guardianFields').classList.add('active');
        }
        
        // Photo
        if (data.foto_profil) {
            document.getElementById('photoPreviewCircle').innerHTML = `<img src="/storage/${data.foto_profil}" alt="Foto Profil">`;
            document.getElementById('btnHapusFoto').style.display = (!isViewMode) ? 'block' : 'none'; // tampilkan tombol hapus
        } else {
            document.getElementById('btnHapusFoto').style.display = 'none'; // sembunyikan jika tidak ada foto
        }
        
        // View mode: disable all inputs
        if (isViewMode) {
            const inputs = alumniForm.querySelectorAll('input:not([type="hidden"]), select, textarea');
            inputs.forEach(input => input.disabled = true);
            // Hide guardian toggle, keep fields visible if has data
            if(document.getElementById('toggleWaliCheck').checked) {
                document.getElementById('guardianToggleBox').style.display = 'none';
                const waliInputs = document.getElementById('guardianFields').querySelectorAll('input, select, textarea');
                waliInputs.forEach(i => i.disabled = true);
            }
        }
    }

    const modalBackdrop = document.getElementById('alumniModal');

    function showModalUI() {
        modalBackdrop.style.display = 'flex';
        requestAnimationFrame(() => {
            modalBackdrop.classList.add('active');
        });
    }

    function closeAlumniModal() {
        modalBackdrop.classList.remove('active');
        modalBackdrop.classList.add('closing');
        setTimeout(() => {
            modalBackdrop.style.display = 'none';
            modalBackdrop.classList.remove('closing');
        }, 250);
    }
    
    // Close on outside click (Disabled per request)
    // modalBackdrop.addEventListener('click', function(e) {
    //     if (e.target === this) closeAlumniModal();
    // });

    // Handle Photo Upload Preview
    document.getElementById('photoUploadTrigger').addEventListener('click', function() {
        if(document.getElementById('alumniModalTitle').textContent === 'Detail Data Alumni') return;
        document.getElementById('fotoProfilInput').click();
    });

    document.getElementById('fotoProfilInput').addEventListener('change', function(e) {
        if (this.files && this.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('photoPreviewCircle').innerHTML = `<img src="${e.target.result}" alt="Foto Profil" style="width:100%; height:100%; object-fit:cover; border-radius:12px;">`;
                const text = document.getElementById('photoUploadText');
                const btn = document.getElementById('btnHapusFoto');
                if(text) text.style.display = 'none';
                if(btn) btn.style.display = 'flex';
            }
            reader.readAsDataURL(this.files[0]);
        }
    });

    // Handle Wali Toggle
    document.getElementById('toggleWaliCheck').addEventListener('change', function() {
        const fields = document.getElementById('guardianFields');
        if (this.checked) {
            fields.classList.add('active');
        } else {
            fields.classList.remove('active');
            document.getElementById('form_nama_wali').value = '';
            document.getElementById('form_pekerjaan_wali').value = '';
            document.getElementById('form_alamat_wali').value = '';
        }
    });

    // Handle Form Submit via AJAX
    document.getElementById('alumniForm').addEventListener('submit', function(e) {
        e.preventDefault();
        console.log('FORM SUBMIT TERPANGGIL');
        const method = document.getElementById('alumniFormMethod').value;
        const id = document.getElementById('alumniId').value;
        console.log('Method:', method, 'ID:', id);
        let url = '/alumni';
        
        const formData = new FormData(this);
        
        if (method === 'PUT') {
            url = `/alumni/${id}`;
            formData.append('_method', 'PUT');
        }
        
        const btnSubmit = method === 'POST' ? document.getElementById('btnSubmitAdd') : document.getElementById('btnSubmitEdit');
        const originalText = btnSubmit.innerHTML;
        btnSubmit.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Menyimpan...';
        btnSubmit.disabled = true;

        fetch(url, {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            },
            body: formData
        })
        .then(async res => {
            if (!res.ok) {
                const data = await res.json();
                if (res.status === 422) {
                    alert('Mohon periksa kembali input Anda.\n' + Object.values(data.errors).map(e => '- ' + e).join('\n'));
                } else {
                    alert('Terjadi kesalahan sistem.');
                }
                throw new Error('Validation failed');
            }
            return res.json();
        })
        .then(data => {
            if (data.success) {
                window.location.reload();
            }
        })
        .catch(err => {
            console.error(err);
        })
        .finally(() => {
            btnSubmit.innerHTML = originalText;
            btnSubmit.disabled = false;
        });
    });

    document.addEventListener('DOMContentLoaded', function() {
        // Adjust card-info-row vertical alignment
        document.querySelectorAll('.alumni-card').forEach(card => {
            const nameEl = card.querySelector('.cz2-name');
            const infoRow = card.querySelector('.card-info-row');
            if (nameEl && infoRow) {
                const nameHeight = nameEl.getBoundingClientRect().height;
                infoRow.style.marginTop = (nameHeight + 4) + 'px';
            }
        });

        // --- Pass server-side vars to JS ---
        const IS_ADMIN = {{ Auth::user()->isAdmin() ? 'true' : 'false' }};

        // --- Avatar colour (mirrors PHP avatarColor() helper) ---
        function avatarColorJs(name) {
            let hash = 0;
            for (let i = 0; i < name.length; i++) {
                hash = name.charCodeAt(i) + ((hash << 5) - hash);
            }
            const h = Math.abs(hash) % 360;
            return `hsl(${h}, 55%, 52%)`;
        }

        // --- Highlight query in text ---
        function hl(text, q) {
            if (!q || !text) return text ?? '-';
            const esc = q.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
            return String(text).replace(new RegExp(`(${esc})`, 'gi'),
                                        '<span class="ls-highlight">$1</span>');
        }
        function safe(val) { return val ?? '-'; }
        function fmtDate(val) {
            if (!val) return '-';
            const d = new Date(val);
            return isNaN(d) ? val : d.toLocaleDateString('id-ID', {day:'2-digit',month:'2-digit',year:'numeric'});
        }

        // --- Build desktop <tr> ---
        function buildRow(a, idx, q) {
            const initial   = (a.nama ?? '').charAt(0).toUpperCase();
            const avatarInner = a.foto_profil
                ? `<img src="/storage/${a.foto_profil}" alt="${a.nama}"
                        style="width:100%;height:100%;object-fit:cover;border-radius:50%;">`
                : initial;
            const color = avatarColorJs(a.nama ?? '');

            const adminBtns = IS_ADMIN ? `
                <button onclick="openAlumniModal('edit',${a.id})" class="btn-aksi edit">
                    <i class="bi bi-pencil-fill"></i> Edit
                </button>
                <button class="btn-aksi hapus"
                        onclick="openDeleteModal(${a.id},'${(a.nama ?? '').replace(/'/g,"\\'")}')">
                    <i class="bi bi-trash3-fill"></i> Hapus
                </button>` : '';

            return `<tr id="row-${a.id}" style="animation-delay:${idx*30}ms">
                <td style="font-weight:600;color:#888;">${idx + 1}</td>
                <td>${safe(a.nis_lokal)}</td>
                <td>${safe(a.nisn)}</td>
                <td>${safe(a.angkatan)}</td>
                <td>
                    <div class="td-nama-cell">
                        <span class="alumni-avatar"
                              style="background:${color};overflow:hidden;padding:0;">
                            ${avatarInner}
                        </span>
                        ${safe(a.nama)}
                    </div>
                </td>
                <td>${safe(a.jenis_kelamin)}</td>
                <td>${safe(a.tempat_lahir)}</td>
                <td>${fmtDate(a.tanggal_lahir)}</td>
                <td>${a.password ? '********' : '-'}</td>
                <td>${safe(a.alamat)}</td>
                <td>${safe(a.agama)}</td>
                <td>${safe(a.status_keluarga)}</td>
                <td>${safe(a.anak_ke)}</td>
                <td>${safe(a.sekolah_asal)}</td>
                <td>${fmtDate(a.tanggal_terima)}</td>
                <td>${safe(a.tingkat_awal)}</td>
                <td>${safe(a.nama_ayah)}</td>
                <td>${safe(a.nama_ibu)}</td>
                <td>${safe(a.pekerjaan_ayah)}</td>
                <td>${safe(a.pekerjaan_ibu)}</td>
                <td>${safe(a.alamat_orang_tua)}</td>
                <td>${safe(a.nama_wali)}</td>
                <td>${safe(a.pekerjaan_wali)}</td>
                <td>${safe(a.alamat_wali)}</td>
                <td class="td-sticky-right">
                    <div class="aksi-group">
                        <button onclick="openAlumniModal('view',${a.id})" class="btn-aksi lihat">
                            <i class="bi bi-eye-fill"></i> Lihat
                        </button>
                        ${adminBtns}
                    </div>
                </td>
            </tr>`;
        }

        // --- Build mobile card ---
        function buildCard(a, idx, q) {
            const avatarInner = a.foto_profil
                ? `<img src="/storage/${a.foto_profil}" alt="${a.nama}" style="width:100%;height:100%;object-fit:cover;border-radius:50%;">`
                : '<i class="bi bi-person-fill" style="font-size: 36px; color: #888;"></i>';

            const adminItems = IS_ADMIN ? `
                        <button onclick="openAlumniModal('edit', ${a.id})" class="btn-card-action edit" style="background:#ffc107; color:#000; border:none;">
                            <i class="bi bi-pencil-fill"></i> Edit
                        </button>
                        <button class="btn-card-action hapus" onclick="openDeleteModal(${a.id}, '${(a.nama ?? '').replace(/'/g, "\\'")}')" data-nama="${safe(a.nama)}" style="background:#dc3545; color:white; border:none;">
                            <i class="bi bi-trash3-fill"></i> Hapus
                        </button>` : '';

            const tanggalLahir = a.tanggal_lahir ? new Date(a.tanggal_lahir).toLocaleDateString('id-ID', {day:'2-digit', month:'long', year:'numeric'}) : '-';

            return `<div class="alumni-card" id="card-${a.id}" style="animation-delay:${idx*30}ms;">
                    <div class="card-top-row">
                        <div class="card-avatar-new">
                            ${avatarInner}
                        </div>
                        <div class="card-zone-2">
                            <div class="cz2-name">${safe(a.nama)}</div>
                            <div class="cz2-nisn">NISN : ${safe(a.nisn)}</div>
                            <div class="cz2-angkatan">Angkatan : ${safe(a.angkatan)}</div>
                        </div>
                    </div>
                    <div class="card-info-row">
                        <div>
                            Jenis Kelamin : ${safe(a.jenis_kelamin)}<br>
                            Agama : ${safe(a.agama)}
                        </div>
                        <div style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="${safe(a.tempat_lahir)}, ${tanggalLahir}">
                            TTL : ${safe(a.tempat_lahir)}, ${tanggalLahir}
                        </div>
                    </div>
                    <div class="card-zone-4">
                        <button onclick="openAlumniModal('view', ${a.id})" class="btn-card-action lihat" style="background:#28a745; color:white; border:none;">
                            <i class="bi bi-eye-fill"></i> Lihat
                        </button>
                        ${adminItems}
                    </div>
                </div>`;
        }

        // --- DOM targets ---
        const tbody      = document.getElementById('alumniTableBody');
        const mobileList = document.getElementById('mobileCards');

        // Store original server-rendered HTML so we can restore it
        const origTbody  = tbody      ? tbody.innerHTML      : '';
        const origCards  = mobileList ? mobileList.innerHTML : '';

        // ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ Core update function ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬
        function applyResults(data, q) {
            if (!mobileList) return;
            
            let badge = document.getElementById('totalDataBadge');
            if(badge) badge.textContent = data.length + ' Data';

            if (data.length === 0) {
                mobileList.innerHTML = `<div class="ls-no-result" style="text-align:center;padding:40px;color:#888;">
                    <i class="bi bi-search" style="font-size:32px;display:block;margin-bottom:8px;"></i>
                    Tidak ada alumni ditemukan untuk "<strong>${q}</strong>".
                </div>`;
                return;
            }

            mobileList.innerHTML = data.map((a, i) => buildCard(a, i, q)).join('');
        }

        function restoreOriginal() {
            let badge = document.getElementById('totalDataBadge');
            if(badge) badge.textContent = 'Total: {{ $alumnis instanceof \Illuminate\Pagination\LengthAwarePaginator ? $alumnis->total() : $alumnis->count() }} Data';
            if (mobileList) mobileList.innerHTML = origCards;
        }

        // ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ Debounce util ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬
        let debounceTimer = null;

        function onSearchInput(val, formEl) {
            clearTimeout(debounceTimer);

            if (val === '') {
                // Jika URL saat ini ada ?search=..., berarti halaman dimuat dengan filter aktif.
                // Harus submit form agar server mengembalikan semua data (tanpa param search).
                const urlHasSearch = new URLSearchParams(window.location.search).has('search');
                if (urlHasSearch) {
                    // Kosongkan input search sebelum submit agar tidak dikirim sebagai param
                    const searchInputs = formEl.querySelectorAll('input[name="search"]');
                    searchInputs.forEach(el => el.disabled = true);
                    formEl.submit();
                } else {
                    // Halaman sudah menampilkan semua data, cukup kembalikan snapshot
                    restoreOriginal();
                }
                return;
            }

            if (val.length < 2) return;   // wait for at least 2 chars

            debounceTimer = setTimeout(() => {
                fetch(`/alumni/live-search?q=${encodeURIComponent(val)}`, {
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                })
                .then(r => r.json())
                .then(data => applyResults(data, val))
                .catch(err => console.error('Live search error', err));
            }, 300);
        }

        // ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ Wire inputs (desktop + mobile share same handler) ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬
        const inputDesktop = document.getElementById('searchInput');
        const inputMobile  = document.getElementById('searchInputMobile');
        const formDesktop  = document.getElementById('searchForm');
        const formMobile   = document.getElementById('searchFormMobile');

        if (inputDesktop) {
            inputDesktop.addEventListener('input', function() {
                // keep mobile input in sync
                if (inputMobile) inputMobile.value = this.value;
                onSearchInput(this.value.trim(), formDesktop);
            });
        }

        if (inputMobile) {
            inputMobile.addEventListener('input', function() {
                // keep desktop input in sync
                if (inputDesktop) inputDesktop.value = this.value;
                onSearchInput(this.value.trim(), formMobile);
            });
        }
    });
