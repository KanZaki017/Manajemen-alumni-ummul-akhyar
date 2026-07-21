<?php
$content = file_get_contents('resources/views/alumni/index.blade.php');

$html_pattern = '/<!-- - MOBILE CARD LIST - -->[\s\S]*?@endforelse/';
$new_html = <<<'HTML'
<!-- - UNIVERSAL CARD LIST - -->
            <div class="card-list-container" id="mobileCards">
                @forelse($alumnis as $index => $alumni)
                <div class="alumni-card" id="card-{{ $alumni->id }}" style="animation-delay: {{ $index * 50 }}ms;">
                    
                    <div class="card-top-row" style="display:contents;">
                        <!-- ZONA 1: Avatar -->
                        <div class="card-avatar-new">
                            @if($alumni->foto_profil)
                            <img src="{{ asset('storage/' . $alumni->foto_profil) }}" alt="{{ $alumni->nama }}" style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%;">
                            @else
                            <i class="bi bi-person-fill" style="font-size: 36px; color: #888;"></i>
                            @endif
                        </div>

                        <!-- ZONA 2: Info Utama -->
                        <div class="card-zone-2">
                            <div class="cz2-name">{{ $alumni->nama }}</div>
                            <div class="cz2-nisn">NISN : {{ $alumni->nisn ?? '-' }}</div>
                            <div class="cz2-angkatan">Angkatan : {{ $alumni->angkatan ?? '-' }}</div>
                        </div>
                    </div>

                    <!-- ZONA 3: Info Tambahan -->
                    <div class="card-zone-3">
                        <div class="cz3-ttl">TTL : {{ $alumni->tempat_lahir ?? '-' }}, {{ $alumni->tanggal_lahir ? date('d F Y', strtotime($alumni->tanggal_lahir)) : '-' }}</div>
                        <div class="cz3-agama">Agama : {{ $alumni->agama ?? '-' }}</div>
                    </div>

                    <!-- ZONA 4: Aksi -->
                    <div class="card-zone-4">
                        <button onclick="openAlumniModal('view', {{ $alumni->id }})" class="btn-card-action lihat" style="background:#28a745; color:white; border:none;">
                            <i class="bi bi-eye-fill"></i> Lihat
                        </button>
                        @if(Auth::user()->isAdmin())
                        <button onclick="openAlumniModal('edit', {{ $alumni->id }})" class="btn-card-action edit" style="background:#ffc107; color:#000; border:none;">
                            <i class="bi bi-pencil-fill"></i> Edit
                        </button>
                        <button class="btn-card-action hapus" onclick="openDeleteModal({{ $alumni->id }}, '{{ addslashes($alumni->nama) }}')" style="background:#dc3545; color:white; border:none;">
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

// Update JS buildCard to match EXACTLY
$js_build_card_pattern = '/function buildCard\(a, idx, q\) \{[\s\S]*?return `<div class="alumni-card"[\s\S]*?<\/div>`;\s*\}/';
$new_build_card = <<<'JS'
function buildCard(a, idx, q) {
            const avatarInner = a.foto_profil
                ? `<img src="/storage/${a.foto_profil}" alt="${a.nama}" style="width:100%;height:100%;object-fit:cover;border-radius:50%;">`
                : '<i class="bi bi-person-fill" style="font-size: 36px; color: #888;"></i>';

            const adminItems = IS_ADMIN ? `
                <button onclick="openAlumniModal('edit',${a.id})" class="btn-card-action edit" style="background:#ffc107; color:#000; border:none;">
                    <i class="bi bi-pencil-fill"></i> Edit
                </button>
                <button class="btn-card-action hapus"
                        onclick="openDeleteModal(${a.id},'${(a.nama ?? '').replace(/'/g,"\\'")}')" style="background:#dc3545; color:white; border:none;">
                    <i class="bi bi-trash3-fill"></i> Hapus
                </button>` : '';

            const tanggalLahir = a.tanggal_lahir ? new Date(a.tanggal_lahir).toLocaleDateString('id-ID', {day:'2-digit', month:'long', year:'numeric'}) : '-';

            return `<div class="alumni-card" id="card-${a.id}" style="animation-delay:${idx*30}ms;">
                    <div class="card-top-row" style="display:contents;">
                        <div class="card-avatar-new" style="background:#f0f0f0; border:none;">
                            ${avatarInner}
                        </div>
                        <div class="card-zone-2">
                            <div class="cz2-name">${safe(a.nama)}</div>
                            <div class="cz2-nisn">NISN : ${safe(a.nisn)}</div>
                            <div class="cz2-angkatan">Angkatan : ${safe(a.angkatan)}</div>
                        </div>
                    </div>
                    <div class="card-zone-3">
                        <div class="cz3-ttl">TTL : ${safe(a.tempat_lahir)}, ${tanggalLahir}</div>
                        <div class="cz3-agama">Agama : ${safe(a.agama)}</div>
                    </div>
                    <div class="card-zone-4">
                        <button onclick="openAlumniModal('view',${a.id})" class="btn-card-action lihat" style="background:#28a745; color:white; border:none;">
                            <i class="bi bi-eye-fill"></i> Lihat
                        </button>
                        ${adminItems}
                    </div>
            </div>`;
        }
JS;

$content = preg_replace($js_build_card_pattern, $new_build_card, $content);

// Ensure CSS is perfectly aligned for 3 columns + 1 button column
$css_pattern = '/\.alumni-card \{[\s\S]*?\.btn-card-action\.hapus:hover \{ background: #dc3545; color: #fff; \}/';
$new_css = <<<'CSS'
        .alumni-card {
            background: #fff;
            border-radius: 12px;
            padding: 16px 20px;
            display: grid;
            grid-template-columns: 80px 1.5fr 1fr 100px;
            align-items: center;
            gap: 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.07);
            position: relative;
            animation: rowFadeIn 0.3s ease both;
        }
        
        /* Zona 1: Avatar */
        .card-avatar-new {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            background: #f0f0f0;
            overflow: hidden;
        }

        /* Zona 2: Info Utama */
        .card-zone-2 {
            display: flex;
            flex-direction: column;
            gap: 6px;
            min-width: 0;
        }
        .cz2-name {
            font-weight: 700;
            font-size: 17px;
            color: #222;
        }
        .cz2-nisn, .cz2-angkatan {
            font-size: 13.5px;
            color: #333;
            font-weight: 600;
        }

        /* Zona 3: Info Tambahan */
        .card-zone-3 {
            display: flex;
            flex-direction: column;
            gap: 12px;
            min-width: 0;
            justify-content: center;
        }
        .cz3-ttl, .cz3-agama {
            font-size: 13.5px;
            color: #444;
            font-weight: 600;
        }

        /* Zona 4: Aksi (Vertical Stack) */
        .card-zone-4 {
            display: flex;
            flex-direction: column;
            gap: 8px;
            justify-self: end;
            width: 100%;
        }
        
        .btn-card-action {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            transition: opacity 0.2s;
            width: 100%;
        }
        .btn-card-action:hover { opacity: 0.85; }
CSS;

$content = preg_replace($css_pattern, $new_css, $content);

file_put_contents('resources/views/alumni/index.blade.php', $content);
echo "Final Fix Done";
?>
