<?php
$content = file_get_contents('resources/views/alumni/index.blade.php');

// Remove table-outer and pagination-bar
$content = preg_replace('/<div class="table-outer">[\s\S]*?<\/table>\s*<\/div>/', '', $content);
$content = preg_replace('/<!-- Pagination -->\s*<div class="pagination-bar">[\s\S]*?<\/div>/', '', $content);

// Update CSS for alumni-card to match the 4 zones
$css_pattern = '/\.alumni-card \{[\s\S]*?animation: rowFadeIn 0\.3s ease both;\s*\}/';
$new_css = <<<'CSS'
        .alumni-card {
            background: #fff;
            border-radius: 12px;
            padding: 16px 20px;
            display: flex;
            align-items: center;
            gap: 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.07);
            position: relative;
            animation: rowFadeIn 0.3s ease both;
        }
        
        /* Zona 1: Avatar */
        .card-avatar-new {
            width: 64px;
            height: 64px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            font-weight: 700;
            color: #fff;
            flex-shrink: 0;
            background: #EBF7FE;
            color: #1A2980;
            border: 2px solid #EBF7FE;
        }

        /* Zona 2: Info Utama */
        .card-zone-2 {
            display: flex;
            flex-direction: column;
            gap: 4px;
            flex: 1;
            min-width: 0;
        }
        .cz2-name {
            font-weight: 800;
            font-size: 16px;
            color: #1a1a1a;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .cz2-nisn {
            font-size: 13.5px;
            color: #555;
            font-weight: 600;
        }
        .cz2-angkatan {
            font-size: 13px;
            color: #777;
        }

        /* Zona 3: Info Tambahan */
        .card-zone-3 {
            display: flex;
            flex-direction: column;
            gap: 6px;
            flex: 1;
            min-width: 0;
        }
        .cz3-ttl {
            font-size: 13.5px;
            color: #444;
        }
        .cz3-agama {
            font-size: 13px;
            color: #777;
        }

        /* Zona 4: Aksi (Vertical Stack) */
        .card-zone-4 {
            display: flex;
            flex-direction: column;
            gap: 8px;
            flex-shrink: 0;
        }
        
        .btn-card-action {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 6px 14px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
            background: #fff;
        }
        .btn-card-action.lihat {
            border: 1px solid #0d6efd;
            color: #0d6efd;
        }
        .btn-card-action.lihat:hover { background: #0d6efd; color: #fff; }
        
        .btn-card-action.edit {
            border: 1px solid #ffc107;
            color: #ffc107;
        }
        .btn-card-action.edit:hover { background: #ffc107; color: #000; }
        
        .btn-card-action.hapus {
            border: 1px solid #dc3545;
            color: #dc3545;
        }
        .btn-card-action.hapus:hover { background: #dc3545; color: #fff; }

        @media (max-width: 768px) {
            .alumni-card {
                flex-direction: column;
                align-items: flex-start;
                gap: 16px;
                padding: 16px;
            }
            .card-avatar-new {
                width: 52px;
                height: 52px;
                font-size: 20px;
            }
            .card-top-row {
                display: flex;
                align-items: center;
                gap: 16px;
                width: 100%;
            }
            .card-zone-4 {
                flex-direction: row;
                width: 100%;
                justify-content: flex-end;
                border-top: 1px solid #eee;
                padding-top: 12px;
            }
            .btn-card-action {
                padding: 6px 12px;
            }
        }
CSS;
$content = preg_replace($css_pattern, $new_css, $content);

// Update HTML
$html_pattern = '/<!-- ===== UNIVERSAL CARD LIST ===== -->[\s\S]*?@endforelse/';
$new_html = <<<'HTML'
<!-- ===== UNIVERSAL CARD LIST ===== -->
            <div class="card-list-container" id="mobileCards">
                @forelse($alumnis as $index => $alumni)
                <div class="alumni-card" id="card-{{ $alumni->id }}" style="animation-delay: {{ $index * 50 }}ms;">
                    
                    <div class="card-top-row">
                        <!-- ZONA 1: Avatar -->
                        <div class="card-avatar-new">
                            @if($alumni->foto_profil)
                            <img src="{{ asset('storage/' . $alumni->foto_profil) }}" alt="{{ $alumni->nama }}" style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%;">
                            @else
                            <i class="bi bi-person-fill"></i>
                            @endif
                        </div>

                        <!-- ZONA 2: Info Utama -->
                        <div class="card-zone-2">
                            <div class="cz2-name">{{ $alumni->nama }}</div>
                            <div class="cz2-nisn">NISN: {{ $alumni->nisn ?? '-' }}</div>
                            <div class="cz2-angkatan">Angkatan: {{ $alumni->angkatan ?? '-' }}</div>
                        </div>
                    </div>

                    <!-- ZONA 3: Info Tambahan -->
                    <div class="card-zone-3">
                        <div class="cz3-ttl">{{ $alumni->tempat_lahir ?? '-' }}, {{ $alumni->tanggal_lahir ? date('d-m-Y', strtotime($alumni->tanggal_lahir)) : '-' }}</div>
                        <div class="cz3-agama">{{ $alumni->agama ?? '-' }}</div>
                    </div>

                    <!-- ZONA 4: Aksi -->
                    <div class="card-zone-4">
                        <button onclick="openAlumniModal('view', {{ $alumni->id }})" class="btn-card-action lihat">
                            <i class="bi bi-eye-fill"></i> Lihat
                        </button>
                        @if(Auth::user()->isAdmin())
                        <button onclick="openAlumniModal('edit', {{ $alumni->id }})" class="btn-card-action edit">
                            <i class="bi bi-pencil-fill"></i> Edit
                        </button>
                        <button class="btn-card-action hapus" onclick="openDeleteModal({{ $alumni->id }}, '{{ addslashes($alumni->nama) }}')">
                            <i class="bi bi-trash3-fill"></i> Hapus
                        </button>
                        @endif
                    </div>
                </div>
                @empty
                <div style="text-align:center; padding:40px; color:#888;">
                    <i class="bi bi-inbox" style="font-size:32px; display:block; margin-bottom:8px;"></i>
                    Tidak ada data alumni ditemukan.
                </div>
                @endforelse
HTML;
$content = preg_replace($html_pattern, $new_html, $content);

// Remove kebab menu css logic since we don't use it anymore
$content = preg_replace('/\.card-kebab \{[\s\S]*?\}\s*\.kebab-item\.del \{ color: #E43134; \}/', '', $content);

// Update JS buildCard
$js_build_card_pattern = '/function buildCard\(a, idx, q\) \{[\s\S]*?return `<div class="alumni-card"[\s\S]*?<\/div>`;\s*\}/';
$new_build_card = <<<'JS'
function buildCard(a, idx, q) {
            const avatarInner = a.foto_profil
                ? `<img src="/storage/${a.foto_profil}" alt="${a.nama}" style="width:100%;height:100%;object-fit:cover;border-radius:50%;">`
                : '<i class="bi bi-person-fill"></i>';

            const adminItems = IS_ADMIN ? `
                <button onclick="openAlumniModal('edit',${a.id})" class="btn-card-action edit">
                    <i class="bi bi-pencil-fill"></i> Edit
                </button>
                <button class="btn-card-action hapus"
                        onclick="openDeleteModal(${a.id},'${(a.nama ?? '').replace(/'/g,"\\'")}')">
                    <i class="bi bi-trash3-fill"></i> Hapus
                </button>` : '';

            const tanggalLahir = a.tanggal_lahir ? new Date(a.tanggal_lahir).toLocaleDateString('id-ID', {day:'2-digit', month:'2-digit', year:'numeric'}).replace(/\//g, '-') : '-';

            return `<div class="alumni-card" id="card-${a.id}" style="animation-delay:${idx*30}ms;">
                    <div class="card-top-row">
                        <div class="card-avatar-new">
                            ${avatarInner}
                        </div>
                        <div class="card-zone-2">
                            <div class="cz2-name">${safe(a.nama)}</div>
                            <div class="cz2-nisn">NISN: ${safe(a.nisn)}</div>
                            <div class="cz2-angkatan">Angkatan: ${safe(a.angkatan)}</div>
                        </div>
                    </div>
                    <div class="card-zone-3">
                        <div class="cz3-ttl">${safe(a.tempat_lahir)}, ${tanggalLahir}</div>
                        <div class="cz3-agama">${safe(a.agama)}</div>
                    </div>
                    <div class="card-zone-4">
                        <button onclick="openAlumniModal('view',${a.id})" class="btn-card-action lihat">
                            <i class="bi bi-eye-fill"></i> Lihat
                        </button>
                        ${adminItems}
                    </div>
            </div>`;
        }
JS;
$content = preg_replace($js_build_card_pattern, $new_build_card, $content);

file_put_contents('resources/views/alumni/index.blade.php', $content);
echo "HTML Replacement Done";
?>
