<?php
$file = 'resources/views/alumni/index.blade.php';
$content = file_get_contents($file);

// --- 1. Replace Blade HTML ---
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
// Replace only the FIRST occurrence for the blade template
$content = preg_replace($bladeHtmlOld, $bladeHtmlNew, $content, 1);

// --- 2. Replace JS HTML ---
$jsHtmlOld = '/return `<div class="alumni-card" id="card-\$\{a\.id\}".*?<\/div>`/s';
$jsHtmlNew = <<<JAVASCRIPT
return `<div class="alumni-card" id="card-\${a.id}" style="animation-delay:\${idx*30}ms;">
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
                        <button onclick="openAlumniModal('view', \${a.id})" class="btn-card-action lihat" style="background:#28a745; color:white; border:none;">
                            <i class="bi bi-eye-fill"></i> Lihat
                        </button>
                        \${adminItems}
                    </div>
                </div>`
JAVASCRIPT;
$content = preg_replace($jsHtmlOld, $jsHtmlNew, $content);

// --- 3. Replace CSS Block ---
// First, extract everything after the CSS we want to replace so we don't wipe out modals.
// We'll match from .card-list-container up to the end of the btn-card-action:active rule.
$cssRegex = '/\.card-list-container\s*\{.*?\.btn-card-action:active\s*\{[^}]+\}/s';
$newCSS = <<<CSS
.card-list-container {
    display: flex;
    flex-direction: column;
    gap: 16px;
    padding-bottom: 30px;
}

.alumni-card {
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.05);
    padding: 16px 20px;
    display: flex;
    align-items: center;
    gap: 16px;
    transition: transform 0.2s, box-shadow 0.2s;
    position: relative;
}

.alumni-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 15px rgba(0,0,0,0.08);
}

.card-top-row {
    display: flex;
    align-items: center;
    gap: 16px;
    flex-shrink: 0;
}

.card-avatar-new {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    background: #f1f5f9;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
}

.card-zone-2 {
    min-width: 160px;
    display: flex;
    flex-direction: column;
}

.cz2-name {
    font-size: 15px;
    font-weight: 700;
    color: #1e293b;
    margin-bottom: 4px;
}

.cz2-nisn, .cz2-angkatan {
    font-size: 12px;
    color: #64748b;
}

.card-info-row {
    display: flex;
    gap: 16px;
    flex: 1;
    font-size: 12.5px;
    color: #475569;
    line-height: 1.6;
    align-items: center;
    align-self: flex-end;
    padding-bottom: 2px;
}

.card-info-row > div:first-child {
    width: 200px;
    flex-shrink: 0;
}

.card-info-row > div:last-child {
    flex: 1;
}

.card-zone-4 {
    display: flex;
    flex-direction: row;
    gap: 6px;
    flex-shrink: 0;
    align-items: center;
    justify-content: flex-end;
}

.btn-card-action {
    padding: 6px 14px;
    border-radius: 20px;
    font-size: 11.5px;
    font-weight: 600;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 5px;
    transition: filter 0.2s, transform 0.1s;
    border: none;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    width: auto;
    white-space: nowrap;
}

.btn-card-action:hover { filter: brightness(1.1); transform: scale(1.03); }
.btn-card-action:active { transform: scale(0.97); }
CSS;

$content = preg_replace($cssRegex, $newCSS, $content, 1);

// --- 4. Replace Mobile CSS ---
// The mobile CSS block is at the end of the <style> tag.
$mobileRegex = '/@media\s*\(max-width:\s*768px\)\s*\{\s*\.alumni-card\s*\{.*?\n\s*\}\s*\n\s*\}\s*<\/style>/s';
$newMobileCSS = <<<CSS
@media (max-width: 768px) {
    .alumni-card {
        flex-direction: column;
        align-items: stretch;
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

    .card-info-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 8px;
        width: 100%;
        font-size: 12px;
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
        padding: 7px 16px;
        width: auto;
        min-width: 80px;
        flex: none;
    }
}
</style>
CSS;

$content = preg_replace($mobileRegex, $newMobileCSS, $content);

// --- 5. Add DOMContentLoaded script ---
$scriptAdd = <<<JS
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
JS;

// Only add if not already present
if (strpos($content, "Adjust card-info-row vertical alignment") === false) {
    $content = str_replace("document.addEventListener('DOMContentLoaded', function() {", $scriptAdd, $content);
}

file_put_contents($file, $content);
echo "Restoration complete.\n";
?>
