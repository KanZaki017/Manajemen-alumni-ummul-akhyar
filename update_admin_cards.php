<?php
$content = file_get_contents('resources/views/admin/index.blade.php');

// 1. Rewrite CSS
$cssPattern = '/\.desktop-cards \{[\s\S]*?\.alumni-card \{[\s\S]*?animation: rowFadeIn 0\.3s ease both;\s*\}/';
$newCss = <<<CSS
.desktop-cards {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 24px;
        }

        .alumni-card {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.5);
            border-radius: 16px;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            padding: 28px 24px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
            position: relative;
            animation: rowFadeIn 0.3s ease both;
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }
        
        .alumni-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
        }
CSS;
$content = preg_replace($cssPattern, $newCss, $content);

// Ensure other card specific CSS parts are removed/overridden if needed, but we'll just ignore them and use inline or new classes.
// Wait, I can just replace the whole HTML structure of the cards.

$oldHtmlSuperAdminPattern = '/@forelse\(\$superAdmins as \$idx => \$a\)[\s\S]*?@empty/';
$newHtmlSuperAdmin = <<<HTML
@forelse(\$superAdmins as \$idx => \$a)
                            <div class="alumni-card" style="animation-delay:{{ \$idx * 30 }}ms;">
                                <div class="card-avatar-new" style="margin-bottom: 16px; width:80px; height:80px; display:flex; align-items:center; justify-content:center; background:#f3f4f6; border-radius:50%;">
                                    <i class="bi bi-person-fill" style="font-size: 40px; color: #a1a1aa;"></i>
                                </div>
                                <h4 style="font-weight: 700; margin-bottom: 4px; color: #1f2937;">{{ \$a->nama }}</h4>
                                <div style="font-size: 13px; color: #6b7280; margin-bottom: 12px;">{{ \$a->jabatan ?? '-' }}</div>
                                <div style="margin-bottom: 24px;">
                                    <span style="background:#091e99; color:#fff; padding:6px 12px; border-radius:20px; font-size:12px; font-weight:600; box-shadow: 0 4px 10px rgba(9, 30, 153, 0.2);">Super Admin</span>
                                </div>
                                <div style="display:flex; gap:8px; width: 100%; justify-content:center;">
                                    <button onclick="openAdminModal('view', {{ \$a->id }}, '{{ addslashes(\$a->nama) }}', '{{ addslashes(\$a->username) }}', '{{ addslashes(\$a->jabatan) }}')" class="btn-card-action lihat" style="background:#28a745; color:white; border:none; flex:1; justify-content:center;">
                                        <i class="bi bi-eye-fill"></i> Lihat
                                    </button>
                                    @if(Auth::user()->isSuperAdmin() || Auth::id() == \$a->id)
                                    <button onclick="openAdminModal('edit', {{ \$a->id }}, '{{ addslashes(\$a->nama) }}', '{{ addslashes(\$a->username) }}', '{{ addslashes(\$a->jabatan) }}')" class="btn-card-action edit" style="background:#ffc107; color:#000; border:none; flex:1; justify-content:center;">
                                        <i class="bi bi-pencil-fill"></i> Edit
                                    </button>
                                    @endif
                                    <button class="btn-card-action hapus" onclick="openDeleteModal({{ \$a->id }}, '{{ addslashes(\$a->nama) }}')" style="background:#E43134; color:white; border:none; flex:1; justify-content:center;">
                                        <i class="bi bi-trash3-fill"></i> Hapus
                                    </button>
                                </div>
                            </div>
                            @empty
HTML;
$content = preg_replace($oldHtmlSuperAdminPattern, $newHtmlSuperAdmin, $content);

$oldHtmlAdminPattern = '/@forelse\(\$admins as \$idx => \$a\)[\s\S]*?@empty/';
$newHtmlAdmin = <<<HTML
@forelse(\$admins as \$idx => \$a)
                            <div class="alumni-card" style="animation-delay:{{ \$idx * 30 }}ms;">
                                <div class="card-avatar-new" style="margin-bottom: 16px; width:80px; height:80px; display:flex; align-items:center; justify-content:center; background:#f3f4f6; border-radius:50%;">
                                    <i class="bi bi-person-fill" style="font-size: 40px; color: #a1a1aa;"></i>
                                </div>
                                <h4 style="font-weight: 700; margin-bottom: 4px; color: #1f2937;">{{ \$a->nama }}</h4>
                                <div style="font-size: 13px; color: #6b7280; margin-bottom: 12px;">{{ \$a->jabatan ?? '-' }}</div>
                                <div style="margin-bottom: 24px;">
                                    <span style="background:#dc3545; color:#fff; padding:6px 12px; border-radius:20px; font-size:12px; font-weight:600; box-shadow: 0 4px 10px rgba(220, 53, 69, 0.2);">Admin</span>
                                </div>
                                <div style="display:flex; gap:8px; width: 100%; justify-content:center;">
                                    <button onclick="openAdminModal('view', {{ \$a->id }}, '{{ addslashes(\$a->nama) }}', '{{ addslashes(\$a->username) }}', '{{ addslashes(\$a->jabatan) }}')" class="btn-card-action lihat" style="background:#28a745; color:white; border:none; flex:1; justify-content:center;">
                                        <i class="bi bi-eye-fill"></i> Lihat
                                    </button>
                                    @if(Auth::user()->isSuperAdmin() || Auth::id() == \$a->id)
                                    <button onclick="openAdminModal('edit', {{ \$a->id }}, '{{ addslashes(\$a->nama) }}', '{{ addslashes(\$a->username) }}', '{{ addslashes(\$a->jabatan) }}')" class="btn-card-action edit" style="background:#ffc107; color:#000; border:none; flex:1; justify-content:center;">
                                        <i class="bi bi-pencil-fill"></i> Edit
                                    </button>
                                    @endif
                                    <button class="btn-card-action hapus" onclick="openDeleteModal({{ \$a->id }}, '{{ addslashes(\$a->nama) }}')" style="background:#E43134; color:white; border:none; flex:1; justify-content:center;">
                                        <i class="bi bi-trash3-fill"></i> Hapus
                                    </button>
                                </div>
                            </div>
                            @empty
HTML;
$content = preg_replace($oldHtmlAdminPattern, $newHtmlAdmin, $content);

file_put_contents('resources/views/admin/index.blade.php', $content);
echo "Admin cards updated to grid layout.\n";
?>
