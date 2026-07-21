<?php
$content = file_get_contents('resources/views/alumni/index.blade.php');

// 1. CSS
$content = preg_replace('/\.mobile-card-list \{[\s\S]*?padding-bottom: 80px;\s*\}/', '.card-list-container { display: flex; flex-direction: column; gap: 12px; overflow-y: auto; padding-bottom: 80px; flex: 1; }', $content);
$content = preg_replace('/\/\* hide desktop table, show mobile cards \*\/\s*\.table-outer \{ display: none; \}\s*\.mobile-card-list \{ display: flex; \}/', '', $content);
$content = str_replace('.mobile-card-list', '.card-list-container', $content);

// 2. HTML
$html_pattern = '/<!-- ===== DESKTOP\/TABLET TABLE ===== -->[\s\S]*?<!-- - MOBILE CARD LIST - -->[\s\S]*?<div class="card-list-container" id="mobileCards">[\s\S]*?@endforelse/';
$new_html = <<<'HTML'
<!-- ===== UNIVERSAL CARD LIST ===== -->
            <div class="card-list-container" id="mobileCards">
                @forelse($alumnis as $index => $alumni)
                <div class="alumni-card" id="card-{{ $alumni->id }}" style="animation-delay: {{ $index * 50 }}ms; position:relative;">
                    <div class="card-avatar" style="background: {{ avatarColor($alumni->nama) }}; overflow: hidden; padding: 0;">
                        @if($alumni->foto_profil)
                        <img src="{{ asset('storage/' . $alumni->foto_profil) }}"
                        alt="{{ $alumni->nama }}"
                        style="width: 100%; height: 100%; object-fit: cover;">
                        @else
                        {{ strtoupper(substr($alumni->nama, 0, 1)) }}
                        @endif
                    </div>
                    <div class="card-info">
                        <div class="card-name">{{ $alumni->nama }}</div>
                        <div class="card-meta" style="color: #03105B; font-weight: 600;">NISN: {{ $alumni->nisn ?? '-' }} &bull; Angkatan: {{ $alumni->angkatan ?? '-' }}</div>
                        <div class="card-meta">Lahir: {{ $alumni->tempat_lahir ?? '-' }}, {{ $alumni->tanggal_lahir ? date('d M Y', strtotime($alumni->tanggal_lahir)) : '-' }}</div>
                        <div class="card-gender">{{ $alumni->jenis_kelamin ?? '-' }}</div>
                    </div>
                    <button class="card-kebab" onclick="toggleKebab('kebab-{{ $alumni->id }}', event)">
                        <i class="bi bi-three-dots-vertical"></i>
                    </button>
                    <div class="kebab-menu" id="kebab-{{ $alumni->id }}">
                        <button onclick="openAlumniModal('view', {{ $alumni->id }})" class="kebab-item">
                            <i class="bi bi-eye-fill" style="color:#3CE683;"></i> Lihat
                        </button>
                        @if(Auth::user()->isAdmin())
                        <button onclick="openAlumniModal('edit', {{ $alumni->id }})" class="kebab-item">
                            <i class="bi bi-pencil-fill" style="color:#E6B03C;"></i> Edit
                        </button>
                        <button class="kebab-item del"
                                onclick="openDeleteModal({{ $alumni->id }}, '{{ addslashes($alumni->nama) }}')">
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

// 3. JS
$js_apply_results_pattern = '/function applyResults\(data, q\) \{[\s\S]*?tbody\.innerHTML      = data\.map\(\(a, i\) => buildRow\(a, i, q\)\)\.join\(\'\'\);\s*mobileList\.innerHTML = data\.map\(\(a, i\) => buildCard\(a, i, q\)\)\.join\(\'\'\);\s*\}/';
$new_apply_results = <<<'JS'
function applyResults(data, q) {
            if (!mobileList) return;

            if (data.length === 0) {
                mobileList.innerHTML = `<div class="ls-no-result" style="text-align:center;padding:40px;color:#888;">
                    <i class="bi bi-search" style="font-size:32px;display:block;margin-bottom:8px;"></i>
                    Tidak ada alumni ditemukan untuk "<strong>${q}</strong>".
                </div>`;
                return;
            }

            mobileList.innerHTML = data.map((a, i) => buildCard(a, i, q)).join('');
        }
JS;
$content = preg_replace($js_apply_results_pattern, $new_apply_results, $content);

$content = str_replace("const origTbody  = tbody ? tbody.innerHTML : '';", "", $content);
$content = str_replace("if (tbody)      tbody.innerHTML      = origTbody;", "", $content);

$js_build_card_pattern = '/function buildCard\(a, idx, q\) \{[\s\S]*?return `<div class="alumni-card"[\s\S]*?<\/div>`;\s*\}/';
$new_build_card = <<<'JS'
function buildCard(a, idx, q) {
            const avatarInner = a.foto_profil
                ? `<img src="/storage/${a.foto_profil}" alt="${a.nama}"
                        style="width:100%;height:100%;object-fit:cover;">`
                : (a.nama ? a.nama.charAt(0).toUpperCase() : '?');
            const color = avatarColorJs(a.nama ?? '');

            const adminItems = IS_ADMIN ? `
                <button onclick="openAlumniModal('edit',${a.id})" class="kebab-item">
                    <i class="bi bi-pencil-fill" style="color:#E6B03C;"></i> Edit
                </button>
                <button class="kebab-item del"
                        onclick="openDeleteModal(${a.id},'${(a.nama ?? '').replace(/'/g,"\\'")}')">
                    <i class="bi bi-trash3-fill"></i> Hapus
                </button>` : '';

            const tanggalLahir = a.tanggal_lahir ? new Date(a.tanggal_lahir).toLocaleDateString('id-ID', {day:'2-digit', month:'short', year:'numeric'}) : '-';

            return `<div class="alumni-card" id="card-${a.id}"
                         style="animation-delay:${idx*30}ms;position:relative;">
                <div class="card-avatar" style="background:${color};overflow:hidden;padding:0;">
                    ${avatarInner}
                </div>
                <div class="card-info">
                    <div class="card-name">${safe(a.nama)}</div>
                    <div class="card-meta" style="color: #03105B; font-weight: 600;">NISN: ${safe(a.nisn)} &bull; Angkatan: ${safe(a.angkatan)}</div>
                    <div class="card-meta">Lahir: ${safe(a.tempat_lahir)}, ${tanggalLahir}</div>
                    <div class="card-gender">${safe(a.jenis_kelamin)}</div>
                </div>
                <button class="card-kebab" onclick="toggleKebab('ls-kebab-${a.id}',event)">
                    <i class="bi bi-three-dots-vertical"></i>
                </button>
                <div class="kebab-menu" id="ls-kebab-${a.id}">
                    <button onclick="openAlumniModal('view',${a.id})" class="kebab-item">
                        <i class="bi bi-eye-fill" style="color:#3CE683;"></i> Lihat
                    </button>
                    ${adminItems}
                </div>
            </div>`;
        }
JS;
$content = preg_replace($js_build_card_pattern, $new_build_card, $content);

file_put_contents('resources/views/alumni/index.blade.php', $content);
echo "Script executed";
?>
