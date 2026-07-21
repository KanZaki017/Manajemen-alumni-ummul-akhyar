<?php
$content = file_get_contents('resources/views/alumni/index.blade.php');

// 1. Fix PHP loop HTML
$php_pattern = '/<!-- ZONA 3: Jenis Kelamin & Agama -->[\s\S]*?<!-- ZONA 4: Aksi -->/';
$php_replacement = <<<'HTML'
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
HTML;
$content = preg_replace($php_pattern, $php_replacement, $content);

// 2. Fix JS buildCard HTML
$js_pattern = '/<div class="card-zone-3">\s*<div class="cz3-ttl"><i class="bi bi-gender-ambiguous"><\/i>[\s\S]*?<div class="card-zone-4">/';
$js_replacement = <<<'JS'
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
JS;
$content = preg_replace($js_pattern, $js_replacement, $content);

// 3. Fix the `openDeleteModal` call to use `data-nama` to avoid quoting issues
// First, in the PHP loop:
$content = preg_replace('/onclick="openDeleteModal\(\{\{ \$alumni->id \}\}, \'\{\{ addslashes\(\$alumni->nama\) \}\}\'\)"/', 'onclick="openDeleteModal({{ $alumni->id }}, this.dataset.nama)" data-nama="{{ $alumni->nama }}"', $content);

// Second, in the JS buildCard (remember the backslashes!):
// We can use the same technique in JS to be totally safe
$content = preg_replace('/onclick="openDeleteModal\(\$\{a\.id\},\'\$\{\(a\.nama \?\? \'\'\)\.replace\(\/\'\/g,"\\\\\'"\)\}\'\)"/', 'onclick="openDeleteModal(${a.id}, this.dataset.nama)" data-nama="${safe(a.nama)}"', $content);

file_put_contents('resources/views/alumni/index.blade.php', $content);
echo "Updated Labels and Modal Call";
?>
