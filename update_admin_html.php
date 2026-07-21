<?php
$content = file_get_contents('resources/views/admin/index.blade.php');

// 1. UPDATE BUTTON CALLS
$oldViewBtn = "onclick=\"openAdminModal('view', {{ \$a->id }}, '{{ addslashes(\$a->nama) }}', '{{ addslashes(\$a->username) }}', '{{ addslashes(\$a->jabatan) }}')\"";
$newViewBtn = "onclick=\"openAdminModal('view', {{ \$a->id }}, '{{ addslashes(\$a->nama) }}', '{{ addslashes(\$a->username) }}', '{{ addslashes(\$a->jabatan) }}', '{{ \$a->role }}', '{{ \$a->foto_profil ? asset('storage/'.\$a->foto_profil) : '' }}')\"";
$content = str_replace($oldViewBtn, $newViewBtn, $content);

$oldEditBtn = "onclick=\"openAdminModal('edit', {{ \$a->id }}, '{{ addslashes(\$a->nama) }}', '{{ addslashes(\$a->username) }}', '{{ addslashes(\$a->jabatan) }}')\"";
$newEditBtn = "onclick=\"openAdminModal('edit', {{ \$a->id }}, '{{ addslashes(\$a->nama) }}', '{{ addslashes(\$a->username) }}', '{{ addslashes(\$a->jabatan) }}', '{{ \$a->role }}', '{{ \$a->foto_profil ? asset('storage/'.\$a->foto_profil) : '' }}')\"";
$content = str_replace($oldEditBtn, $newEditBtn, $content);

// Update photo avatar display on the cards to show the actual image if exists
$oldAvatarCard = <<<'HTML'
                            <div class="card-avatar-new" style="margin-bottom: 16px; width:80px; height:80px; display:flex; align-items:center; justify-content:center; background:#f3f4f6; border-radius:50%;">
                                <i class="bi bi-person-fill" style="font-size: 40px; color: #a1a1aa;"></i>
                            </div>
HTML;
$newAvatarCard = <<<'HTML'
                            <div class="card-avatar-new" style="margin-bottom: 16px; width:80px; height:80px; display:flex; align-items:center; justify-content:center; background:#f3f4f6; border-radius:50%; overflow:hidden;">
                                @if($a->foto_profil)
                                    <img src="{{ asset('storage/' . $a->foto_profil) }}" style="width:100%; height:100%; object-fit:cover;" alt="Foto">
                                @else
                                    <i class="bi bi-person-fill" style="font-size: 40px; color: #a1a1aa;"></i>
                                @endif
                            </div>
HTML;
$content = str_replace($oldAvatarCard, $newAvatarCard, $content);


// 2. ADD FAB BUTTON (right before script tags or before closing app-wrapper)
if (strpos($content, '<button onclick="openAdminModal(\'add\')" class="fab-btn"') === false) {
    $fabHtml = <<<'HTML'
            <!-- FAB Button -->
            @if(Auth::guard('web')->check() && Auth::user()->isSuperAdmin())
            <button onclick="openAdminModal('add')" class="fab-btn" title="Tambah Admin" style="position: fixed; bottom: 30px; right: 30px; width: 60px; height: 60px; border-radius: 50%; background: #E43134; color: #fff; border: none; font-size: 24px; box-shadow: 0 4px 15px rgba(228, 49, 52, 0.4); z-index: 1000; display: flex; align-items: center; justify-content: center; cursor: pointer; transition: transform 0.2s;">
                <i class="bi bi-plus-lg"></i>
            </button>
            @endif

        </div>
    </div>
HTML;
    $content = str_replace("        </div>\n    </div>\n\n    <!-- ADMIN MODAL -->", $fabHtml."\n\n    <!-- ADMIN MODAL -->", $content);
}

file_put_contents('resources/views/admin/index.blade.php', $content);
echo "Buttons updated.";
?>
