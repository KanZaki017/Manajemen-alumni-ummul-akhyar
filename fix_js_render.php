<?php
$file = 'resources/views/alumni/index.blade.php';
$content = file_get_contents($file);

// Let's find the renderCard JS function and replace the Blade part inside it with the correct JS part.
$pattern = '/return `<div class="alumni-card" id="card-\$\{a\.id\}".*?<\/div>`/s';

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

$content = preg_replace($pattern, $jsHtmlNew, $content);

file_put_contents($file, $content);
echo "JS rendering fixed.";
?>
