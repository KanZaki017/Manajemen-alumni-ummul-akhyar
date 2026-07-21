<?php
$content = file_get_contents('resources/views/alumni/index.blade.php');

// 1. Replace the entire card-list-container inner contents
$html_pattern = '/<div class="card-list-container" id="mobileCards">[\s\S]*?@endforelse/m';

$new_html = <<<'HTML'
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

                        <!-- ZONA 3: Jenis Kelamin & Agama -->
                        <div class="card-zone-3">
                            <div class="cz3-ttl">Jenis Kelamin : {{ $alumni->jenis_kelamin ?? '-' }}</div>
                            <div class="cz3-agama">Agama : {{ $alumni->agama ?? '-' }}</div>
                        </div>

                        <!-- ZONA 5: TTL & Alamat -->
                        <div class="card-zone-3">
                            <div class="cz3-ttl" style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="{{ $alumni->tempat_lahir ?? '-' }}, {{ $alumni->tanggal_lahir ? date('d F Y', strtotime($alumni->tanggal_lahir)) : '-' }}">TTL : {{ $alumni->tempat_lahir ?? '-' }}, {{ $alumni->tanggal_lahir ? date('d F Y', strtotime($alumni->tanggal_lahir)) : '-' }}</div>
                            <div class="cz3-agama" style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="{{ $alumni->alamat ?? '-' }}">Alamat : {{ $alumni->alamat ?? '-' }}</div>
                        </div>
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
                        <button class="btn-card-action hapus" onclick="openDeleteModal({{ $alumni->id }}, this.dataset.nama)" data-nama="{{ $alumni->nama }}" style="background:#dc3545; color:white; border:none;">
                            <i class="bi bi-trash3-fill"></i> Hapus
                        </button>
                        @endif
                    </div>
                </div>
                @empty
HTML;

$content = preg_replace($html_pattern, $new_html, $content);

// 2. Replace the JS buildCard function
$js_pattern = '/function buildCard\(a, idx, q\) \{[\s\S]*?\}[\s\S]*?\/\/ --- Render table rows ---/m';

$new_js = <<<'JS'
function buildCard(a, idx, q) {
            const avatarInner = a.foto_profil
                ? `<img src="/storage/${a.foto_profil}" alt="${a.nama}" style="width:100%;height:100%;object-fit:cover;border-radius:50%;">`
                : '<i class="bi bi-person-fill" style="font-size: 36px; color: #888;"></i>';

            const adminItems = IS_ADMIN ? `
                <button onclick="openAlumniModal('edit', ${a.id})" class="btn-card-action edit" style="background:#ffc107; color:#000; border:none;">
                    <i class="bi bi-pencil-fill"></i> Edit
                </button>
                <button class="btn-card-action hapus" onclick="openDeleteModal(${a.id}, this.dataset.nama)" data-nama="${safe(a.nama)}" style="background:#dc3545; color:white; border:none;">
                    <i class="bi bi-trash3-fill"></i> Hapus
                </button>` : '';

            const tanggalLahir = a.tanggal_lahir ? new Date(a.tanggal_lahir).toLocaleDateString('id-ID', {day:'2-digit', month:'long', year:'numeric'}) : '-';

            return `<div class="alumni-card" id="card-${a.id}" style="animation-delay:${idx*30}ms;">
                    <div class="card-top-row" style="display:contents;">
                        <div class="card-avatar-new">
                            ${avatarInner}
                        </div>
                        <div class="card-zone-2">
                            <div class="cz2-name">${safe(a.nama)}</div>
                            <div class="cz2-nisn">NISN : ${safe(a.nisn)}</div>
                            <div class="cz2-angkatan">Angkatan : ${safe(a.angkatan)}</div>
                        </div>
                        <div class="card-zone-3">
                            <div class="cz3-ttl">Jenis Kelamin : ${safe(a.jenis_kelamin)}</div>
                            <div class="cz3-agama">Agama : ${safe(a.agama)}</div>
                        </div>
                        <div class="card-zone-3">
                            <div class="cz3-ttl" style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="${safe(a.tempat_lahir)}, ${tanggalLahir}">TTL : ${safe(a.tempat_lahir)}, ${tanggalLahir}</div>
                            <div class="cz3-agama" style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="${safe(a.alamat)}">Alamat : ${safe(a.alamat)}</div>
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

        // --- Render table rows ---
JS;

$content = preg_replace($js_pattern, $new_js, $content);

// 3. Ensure the CSS for grid layout is intact (if IDE overwrote it)
// We'll replace the .alumni-card css for mobile if it's messed up
$css_pattern = '/@media \(max-width: 768px\) \{\s*\.alumni-card \{[\s\S]*?\.btn-card-action \{\s*padding: 6px 12px;\s*\}\s*\}/';
$new_css = <<<'CSS'
@media (max-width: 768px) {
            .alumni-card {
                display: grid;
                grid-template-columns: 80px 1.5fr 1fr 1.5fr 100px;
                gap: 16px;
                align-items: center;
                padding: 16px;
                margin-top: 8px;
            }
            .card-top-row { display: contents; }
            .card-avatar-new {
                width: 70px;
                height: 70px;
            }
            
            .card-zone-2, .card-zone-3 {
                display: flex;
                flex-direction: column;
                gap: 4px;
            }
            .cz2-name { font-size: 15px; font-weight: 700; color: #1a1a1a; margin-bottom: 2px; }
            .cz2-nisn, .cz2-angkatan, .cz3-ttl, .cz3-agama { font-size: 12.5px; color: #666; }
            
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
        }
CSS;

if (preg_match($css_pattern, $content)) {
    $content = preg_replace($css_pattern, $new_css, $content);
}

file_put_contents('resources/views/alumni/index.blade.php', $content);
echo "Restore complete.";
?>
