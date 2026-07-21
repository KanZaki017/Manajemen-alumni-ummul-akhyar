<?php
$content = file_get_contents('resources/views/admin/index.blade.php');

$oldFilterBar = <<<HTML
                <div class="filter-bar">
                    <div class="filter-left">
                        <h4 style="margin:0; font-weight:700; color:#1a1a1a;">Daftar Administrator</h4>
                    </div>
                    <div class="filter-right">
                        @if(Auth::user()->isSuperAdmin())
                        <button onclick="openAdminModal('add')" class="btn-tambah" style="background:#B71C1C; border:none; color:#fff;">
                            <i class="bi bi-plus-lg"></i> Tambah Admin
                        </button>
                        @endif
                    </div>
                </div>
HTML;
$content = str_replace($oldFilterBar, '', $content);

$oldHeader = '<h5 style="margin-top:20px; font-weight:700; color:#1a1a1a;">Data Pengelola</h5>';
$newHeader = '<h5 style="margin-top:0px; font-weight:700; color:#1a1a1a;">Data Pengelola</h5>';
$content = str_replace($oldHeader, $newHeader, $content);

file_put_contents('resources/views/admin/index.blade.php', $content);
echo "Filter bar removed and margin updated.\n";
?>
