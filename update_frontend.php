<?php
// 1. Update top-header.blade.php
$headerContent = file_get_contents('resources/views/layouts/partials/top-header.blade.php');
$headerContent = preg_replace('/placeholder="[^"]+"/', 'placeholder="Cari Nama, Angkatan, atau Jenis Kelamin..."', $headerContent);
file_put_contents('resources/views/layouts/partials/top-header.blade.php', $headerContent);

// 2. Update filter-bar.blade.php
$filterContent = file_get_contents('resources/views/layouts/partials/filter-bar.blade.php');

// Remove dropAngkatanWrap completely
$filterContent = preg_replace('/<!-- Tahun Angkatan Dropdown -->[\s\S]*?<\/div>\s*<\/div>/', '', $filterContent);

// Remove dropGenderWrap completely
$filterContent = preg_replace('/@if\(isset\(\$jenisKelaminList\)\)\s*<!-- Jenis Kelamin Dropdown -->[\s\S]*?<\/div>\s*<\/div>\s*@endif/', '', $filterContent);

// Replace btn-tambah with Export Excel Dropdown
$btnTambahPattern = '/@if\(Auth::user\(\)->isAdmin\(\)\)\s*<button onclick="[^"]+" class="btn-tambah"[^>]*>[\s\S]*?<\/button>\s*@endif/';
$exportExcelHTML = <<<HTML
        @if(Auth::user()->isAdmin())
        <div class="dropdown-wrap" id="dropExportWrap">
            <button class="btn-tambah" id="btnExport" onclick="toggleDropdown('dropExport', this)" style="background:#B71C1C; border:none;">
                <i class="bi bi-file-earmark-excel-fill"></i>
                <span id="labelExport">Export Excel</span>
                <i class="bi bi-chevron-down" style="font-size:11px;"></i>
            </button>
            <div class="dropdown-menu-custom" id="dropExport">
                @if(isset(\$angkatanList))
                    @forelse(\$angkatanList as \$ang)
                        <a href="{{ route('alumni.export', ['angkatan' => \$ang]) }}" class="dropdown-item-custom" style="text-decoration:none; display:block;">Angkatan {{ \$ang }}</a>
                    @empty
                        <div class="dropdown-item-custom" style="color:#aaa; pointer-events:none;">Belum ada data</div>
                    @endforelse
                @else
                    <div class="dropdown-item-custom" style="color:#aaa; pointer-events:none;">Belum ada data</div>
                @endif
            </div>
        </div>
        @endif
HTML;
$filterContent = preg_replace($btnTambahPattern, $exportExcelHTML, $filterContent);

file_put_contents('resources/views/layouts/partials/filter-bar.blade.php', $filterContent);

// 3. Update index.blade.php
$indexContent = file_get_contents('resources/views/alumni/index.blade.php');
// Make fab-btn globally visible
$indexContent = preg_replace('/(\.fab-btn\s*\{[\s\S]*?)display:\s*none;/', "$1display: flex;\n            align-items: center;\n            justify-content: center;", $indexContent);
$indexContent = preg_replace('/(\.fab-btn\s*\{[\s\S]*?background:\s*)#[a-zA-Z0-9]+(;)/', '$1#B71C1C$2', $indexContent);
$indexContent = preg_replace('/(\.fab-btn:hover\s*\{[\s\S]*?background:\s*)#[a-zA-Z0-9]+(;)/', '$1#8B1515$2', $indexContent);

// Remove the display: flex inside media query to avoid redundancy, though not strictly necessary
$indexContent = preg_replace('/(@media \(max-width: 768px\) \{[\s\S]*?\.fab-btn\s*\{)\s*display:\s*flex;/', '$1', $indexContent);

file_put_contents('resources/views/alumni/index.blade.php', $indexContent);

echo "Frontend UI updated.\n";
?>
