<?php
$content = file_get_contents('resources/views/alumni/index.blade.php');

// 1. Remove stray </div> and unnecessary spaces after filter-bar
$content = preg_replace('/<!-- ===== DESKTOP\/TABLET TABLE ===== -->[\s\S]*?<\/div>[\s\S]*?<!-- - UNIVERSAL CARD LIST - -->/', '<!-- - UNIVERSAL CARD LIST - -->', $content);

// 2. Fix _closeAllKebabs in JS so modals can open
$content = preg_replace('/_closeAllKebabs\(null\);/', '', $content);

// 3. Update CSS Grid for 5 columns: Avatar | Info 1 | Info 2 | Info 3 | Actions
$css_pattern = '/grid-template-columns: 80px 1\.5fr 1fr 100px;/';
$new_css = 'grid-template-columns: 80px 1.5fr 1fr 1.5fr 100px; margin-top: 8px;';
$content = preg_replace($css_pattern, $new_css, $content);

// 4. Update the HTML structure of the card
$html_pattern = '/<!-- ZONA 2: Info Utama -->[\s\S]*?<!-- ZONA 4: Aksi -->/';
$new_html = <<<'HTML'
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
$content = preg_replace($html_pattern, $new_html, $content);

// 5. Update JS buildCard to match
$js_build_card_pattern = '/<div class="card-zone-2">[\s\S]*?<div class="card-zone-4">/';
$new_js_build_card = <<<'JS'
<div class="card-zone-2">
                            <div class="cz2-name">${safe(a.nama)}</div>
                            <div class="cz2-nisn">NISN : ${safe(a.nisn)}</div>
                            <div class="cz2-angkatan">Angkatan : ${safe(a.angkatan)}</div>
                        </div>
                        <div class="card-zone-3">
                            <div class="cz3-ttl"><i class="bi bi-gender-ambiguous"></i> ${safe(a.jenis_kelamin)}</div>
                            <div class="cz3-agama"><i class="bi bi-heart"></i> ${safe(a.agama)}</div>
                        </div>
                        <div class="card-zone-3">
                            <div class="cz3-ttl" style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="${safe(a.tempat_lahir)}, ${tanggalLahir}"><i class="bi bi-calendar-event"></i> ${safe(a.tempat_lahir)}, ${tanggalLahir}</div>
                            <div class="cz3-agama" style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="${safe(a.alamat)}"><i class="bi bi-geo-alt"></i> ${safe(a.alamat)}</div>
                        </div>
                    </div>
                    <div class="card-zone-4">
JS;
$content = preg_replace($js_build_card_pattern, $new_js_build_card, $content);

file_put_contents('resources/views/alumni/index.blade.php', $content);
echo "Adjustments Applied";
?>
