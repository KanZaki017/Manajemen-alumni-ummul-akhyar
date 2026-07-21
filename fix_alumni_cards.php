<?php
$file = 'resources/views/alumni/index.blade.php';
$content = file_get_contents($file);

// 1. Remove .card-zone-3 CSS
$content = preg_replace('/\.card-zone-3\s*\{[^}]+\}/s', '', $content);
$content = preg_replace('/\.cz3-ttl,\s*\.cz3-agama\s*\{[^}]+\}/s', '', $content);

// 2. Add .card-info-row CSS globally
$newGlobalCSS = <<<CSS
        .card-top-row, .card-info-row { display: contents; }
        .card-info-row > div { flex: 1; min-width: 130px; font-size: 12.5px; color: #475569; line-height: 1.5; }
        .cz2-name { font-size: 15px; font-weight: 700; color: #1e293b; margin-bottom: 2px; }
        .cz2-nisn, .cz2-angkatan { font-size: 12px; color: #64748b; }
CSS;
$content = preg_replace('/\.cz2-name\s*\{[^}]+\}\s*\.cz2-nisn,\s*\.cz2-angkatan\s*\{[^}]+\}/s', $newGlobalCSS, $content);

// 3. Update Mobile CSS
$mobileOldCSS = '/@media\s*\(max-width:\s*768px\)\s*\{\s*\.alumni-card\s*\{.*?(?=\.alumni-card:hover|\.empty-card)/s';
$mobileNewCSS = <<<CSS
@media (max-width: 768px) {
            .alumni-card {
                display: flex;
                flex-direction: column;
                gap: 12px;
                padding: 16px;
            }
            .card-top-row {
                display: grid;
                grid-template-columns: 60px 1fr;
                gap: 12px;
                align-items: center;
                width: 100%;
            }
            .card-avatar-new {
                grid-column: 1 / 2;
                grid-row: 1 / 2;
                width: 60px;
                height: 60px;
                font-size: 24px;
            }
            .card-zone-2 {
                grid-column: 2 / 3;
                grid-row: 1 / 2;
            }
            .card-info-row {
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 8px;
                width: 100%;
                font-size: 12px;
                color: #64748b;
                line-height: 1.6;
            }
            .card-info-row > div {
                min-width: 0; /* allows text truncation */
            }
            .card-zone-4 {
                display: flex;
                flex-direction: row;
                gap: 8px;
                width: 100%;
                border-top: 1px solid #eee;
                padding-top: 10px;
                justify-content: center;
            }
            .btn-card-action {
                flex: 1;
                max-width: 100px;
                padding: 7px 16px;
                font-size: 11.5px;
                border-radius: 20px;
                justify-content: center;
                min-width: 80px;
            }
CSS;
$content = preg_replace($mobileOldCSS, $mobileNewCSS . "\n", $content);

// 4. Update Blade HTML template
$bladeHtmlOld = '/<div class="card-top-row" style="display:contents;">\s*<div class="card-avatar-new">.*?<div class="card-zone-4">/s';
$bladeHtmlNew = <<<HTML
<div class="card-top-row">
                        <div class="card-avatar-new">
                            @if(\$alumni->foto_profil)
                            <img src="{{ asset('storage/' . \$alumni->foto_profil) }}" alt="{{ \$alumni->nama }}" style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%;">
                            @else
                            <i class="bi bi-person-fill" style="font-size: 36px; color: #888;"></i>
                            @endif
                        </div>
                        <div class="card-zone-2">
                            <div class="cz2-name">{{ \$alumni->nama }}</div>
                            <div class="cz2-nisn">NISN : {{ \$alumni->nisn ?? '-' }}</div>
                            <div class="cz2-angkatan">Angkatan : {{ \$alumni->angkatan ?? '-' }}</div>
                        </div>
                    </div>
                    <div class="card-info-row">
                        <div>
                            Jenis Kelamin : {{ \$alumni->jenis_kelamin ?? '-' }}<br>
                            Agama : {{ \$alumni->agama ?? '-' }}
                        </div>
                        <div style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="{{ \$alumni->tempat_lahir ?? '-' }}, {{ \$alumni->tanggal_lahir ? date('d F Y', strtotime(\$alumni->tanggal_lahir)) : '-' }}">
                            TTL : {{ \$alumni->tempat_lahir ?? '-' }}, {{ \$alumni->tanggal_lahir ? date('d F Y', strtotime(\$alumni->tanggal_lahir)) : '-' }}
                        </div>
                    </div>
                    <div class="card-zone-4">
HTML;
$content = preg_replace($bladeHtmlOld, $bladeHtmlNew, $content);

// 5. Update JS renderCard template
$jsHtmlOld = '/<div class="card-top-row" style="display:contents;">\s*<div class="card-avatar-new">.*?<div class="card-zone-4">/s';
$jsHtmlNew = <<<HTML
<div class="card-top-row">
                        <div class="card-avatar-new">
                            \${avatarInner}
                        </div>
                        <div class="card-zone-2">
                            <div class="cz2-name">\${safe(a.nama)}</div>
                            <div class="cz2-nisn">NISN : \${safe(a.nisn)}</div>
                            <div class="cz2-angkatan">Angkatan : \${safe(a.angkatan)}</div>
                        </div>
                    </div>
                    <div class="card-info-row">
                        <div>
                            Jenis Kelamin : \${safe(a.jenis_kelamin)}<br>
                            Agama : \${safe(a.agama)}
                        </div>
                        <div style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="\${safe(a.tempat_lahir)}, \${tanggalLahir}">
                            TTL : \${safe(a.tempat_lahir)}, \${tanggalLahir}
                        </div>
                    </div>
                    <div class="card-zone-4">
HTML;
$content = preg_replace($jsHtmlOld, $jsHtmlNew, $content);

// 6. Desktop card-zone-4
$desktopZone4Old = '/\.card-zone-4\s*\{\s*display:\s*flex;\s*flex-direction:\s*column;\s*gap:\s*6px;\s*flex-shrink:\s*0;\s*align-items:\s*flex-end;\s*\}/s';
$desktopZone4New = <<<CSS
        .card-zone-4 { display: flex; flex-direction: row; gap: 8px; flex-shrink: 0; align-items: center; justify-content: flex-end; }
CSS;
$content = preg_replace($desktopZone4Old, $desktopZone4New, $content);

file_put_contents($file, $content);
echo "Cards updated successfully.";
?>
