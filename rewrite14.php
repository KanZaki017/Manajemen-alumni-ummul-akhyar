<?php
$content = file_get_contents('resources/views/alumni/index.blade.php');

// 1. Update Mobile CSS to hide Zone 3 and 4, and position Kebab
$css_pattern = '/@media \(max-width: 768px\) \{[\s\S]*?\}\s*\}/m';
$new_css = <<<'CSS'
@media (max-width: 768px) {
            .alumni-card {
                display: flex;
                flex-direction: column;
                gap: 16px;
                padding: 16px;
            }
            .card-top-row {
                display: grid;
                grid-template-columns: 60px 1fr 40px;
                gap: 12px;
                width: 100%;
                align-items: center;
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
            .mobile-kebab {
                grid-column: 3 / 4;
                grid-row: 1 / 2;
                display: flex;
                justify-content: flex-end;
            }
            .card-zone-3, .card-zone-4 {
                display: none !important;
            }
        }
CSS;
$content = preg_replace($css_pattern, $new_css, $content);

// 2. Insert Kebab Menu into PHP HTML Loop right after Zone 5
$html_pattern = '/(<!-- ZONA 5: TTL & Alamat -->[\s\S]*?<\/div>)\s*<\/div>\s*<!-- ZONA 4: Aksi -->/m';
$new_html = <<<'HTML'
$1
                        <!-- KEBAB MENU: Aksi Mobile -->
                        <div class="dropdown mobile-kebab d-md-none">
                            <button class="btn btn-link text-dark p-0 border-0" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bi bi-three-dots-vertical fs-4"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow border-0" style="border-radius: 12px; z-index: 1050;">
                                <li>
                                    <button class="dropdown-item d-flex align-items-center gap-2 py-2" onclick="openAlumniModal('view', {{ $alumni->id }})">
                                        <i class="bi bi-eye-fill text-success"></i> Lihat
                                    </button>
                                </li>
                                @if(Auth::user()->isAdmin())
                                <li>
                                    <button class="dropdown-item d-flex align-items-center gap-2 py-2" onclick="openAlumniModal('edit', {{ $alumni->id }})">
                                        <i class="bi bi-pencil-fill text-warning"></i> Edit
                                    </button>
                                </li>
                                <li>
                                    <button class="dropdown-item d-flex align-items-center gap-2 py-2 text-danger" onclick="openDeleteModal({{ $alumni->id }}, this.dataset.nama)" data-nama="{{ $alumni->nama }}">
                                        <i class="bi bi-trash3-fill"></i> Hapus
                                    </button>
                                </li>
                                @endif
                            </ul>
                        </div>
                    </div>

                    <!-- ZONA 4: Aksi Desktop -->
HTML;
$content = preg_replace($html_pattern, $new_html, $content);

// 3. Insert Kebab Menu into JS buildCard
$js_pattern = '/(<div class="cz3-agama" style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="\$\{safe\(a\.alamat\)\}">Alamat : \$\{safe\(a\.alamat\)\}<\/div>\s*<\/div>)\s*<\/div>\s*<div class="card-zone-4">/m';
$new_js = <<<'JS'
$1
                        <div class="dropdown mobile-kebab d-md-none">
                            <button class="btn btn-link text-dark p-0 border-0" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bi bi-three-dots-vertical fs-4"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow border-0" style="border-radius: 12px; z-index: 1050;">
                                <li>
                                    <button class="dropdown-item d-flex align-items-center gap-2 py-2" onclick="openAlumniModal('view', ${a.id})">
                                        <i class="bi bi-eye-fill text-success"></i> Lihat
                                    </button>
                                </li>
                                ${IS_ADMIN ? `
                                <li>
                                    <button class="dropdown-item d-flex align-items-center gap-2 py-2" onclick="openAlumniModal('edit', ${a.id})">
                                        <i class="bi bi-pencil-fill text-warning"></i> Edit
                                    </button>
                                </li>
                                <li>
                                    <button class="dropdown-item d-flex align-items-center gap-2 py-2 text-danger" onclick="openDeleteModal(${a.id}, this.dataset.nama)" data-nama="${safe(a.nama)}">
                                        <i class="bi bi-trash3-fill"></i> Hapus
                                    </button>
                                </li>
                                ` : ''}
                            </ul>
                        </div>
                    </div>
                    <div class="card-zone-4">
JS;
$content = preg_replace($js_pattern, $new_js, $content);

file_put_contents('resources/views/alumni/index.blade.php', $content);
echo "Mobile kebab menu applied.\n";
?>
