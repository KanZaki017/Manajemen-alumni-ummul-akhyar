<?php
$content = file_get_contents('resources/views/alumni/index.blade.php');

// 1. Fix the Blade loop HTML
$bad_html_pattern = '/<!-- ZONA 2: Info Utama -->\s*<div class="card-zone-2">\s*<div class="cz2-name">\$\{safe\(a\.nama\)\}<\/div>[\s\S]*?<!-- ZONA 4: Aksi -->/';

$good_html = <<<'HTML'
<!-- ZONA 2: Info Utama -->
                        <div class="card-zone-2">
                            <div class="cz2-name">{{ $alumni->nama }}</div>
                            <div class="cz2-nisn">NISN : {{ $alumni->nisn ?? '-' }}</div>
                            <div class="cz2-angkatan">Angkatan : {{ $alumni->angkatan ?? '-' }}</div>
                        </div>

                        <!-- ZONA 3: Jenis Kelamin & Agama -->
                        <div class="card-zone-3">
                            <div class="cz3-ttl"><i class="bi bi-gender-ambiguous"></i> {{ $alumni->jenis_kelamin ?? '-' }}</div>
                            <div class="cz3-agama"><i class="bi bi-heart"></i> {{ $alumni->agama ?? '-' }}</div>
                        </div>

                        <!-- ZONA 5: TTL & Alamat -->
                        <div class="card-zone-3">
                            <div class="cz3-ttl" style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="{{ $alumni->tempat_lahir ?? '-' }}, {{ $alumni->tanggal_lahir ? date('d F Y', strtotime($alumni->tanggal_lahir)) : '-' }}"><i class="bi bi-calendar-event"></i> {{ $alumni->tempat_lahir ?? '-' }}, {{ $alumni->tanggal_lahir ? date('d F Y', strtotime($alumni->tanggal_lahir)) : '-' }}</div>
                            <div class="cz3-agama" style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="{{ $alumni->alamat ?? '-' }}"><i class="bi bi-geo-alt"></i> {{ $alumni->alamat ?? '-' }}</div>
                        </div>
                    </div>

                    <!-- ZONA 4: Aksi -->
HTML;

$content = preg_replace($bad_html_pattern, $good_html, $content, 1);

// 2. Fix the JS escape backslashes issue in buildCard
// We need to ensure we escape the backslashes correctly for preg_replace
// Actually, let's just do a str_replace for this specific line in JS
$content = str_replace('onclick="openDeleteModal(${a.id},\'${(a.nama ?? \'\').replace(/\'/g,"\'")}\')" style="background:#dc3545;', 'onclick="openDeleteModal(${a.id},\'${(a.nama ?? \'\').replace(/\'/g,"\\\\\'")}\')" style="background:#dc3545;', $content);

file_put_contents('resources/views/alumni/index.blade.php', $content);
echo "Blade HTML Fixed";
?>
