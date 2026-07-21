<?php
$content = file_get_contents('resources/views/alumni/index.blade.php');

$modalCss = <<<CSS

        /* ===== MODAL FOOTER CSS ===== */
        .alumni-modal-footer {
            padding: 16px 24px;
            border-top: 1px solid #e2e8f0;
            background: #f8fafc;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 12px;
            border-radius: 0 0 16px 16px;
        }

        .btn-modal-action {
            padding: 10px 20px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            border: none;
            transition: all 0.2s;
        }

        .btn-secondary-action {
            background: #e2e8f0;
            color: #475569;
        }
        .btn-secondary-action:hover { background: #cbd5e1; }

        .btn-primary-action {
            background: #7D5BA6;
            color: #fff;
        }
        .btn-primary-action:hover { background: #6b4c91; transform: translateY(-1px); box-shadow: 0 4px 12px rgba(125, 91, 166, 0.2); }
        
        .btn-outline-primary {
            background: transparent;
            color: #7D5BA6;
            border: 2px solid #7D5BA6;
        }
        .btn-outline-primary:hover {
            background: #fcfaff;
        }

CSS;
$content = str_replace('/* ===== CARD LIST RECOVERY ===== */', $modalCss . "\n        /* ===== CARD LIST RECOVERY ===== */", $content);

$oldBtnAction = <<<'CSS'
        .btn-card-action {
            padding: 6px 16px;
            border-radius: 20px;
            font-size: 11.5px;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 6px;
            transition: filter 0.2s, transform 0.1s;
            text-decoration: none;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
CSS;
$newBtnAction = <<<'CSS'
        .btn-card-action {
            padding: 6px 16px;
            border-radius: 20px;
            font-size: 11.5px;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            transition: filter 0.2s, transform 0.1s;
            text-decoration: none;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            width: 85px;
        }
CSS;
$content = str_replace($oldBtnAction, $newBtnAction, $content);

$fabHtml = <<<HTML
            <!-- FAB Button -->
            @if(Auth::guard('web')->check() && Auth::user()->isAdmin())
            <button onclick="openAlumniModal('add')" class="fab-btn" title="Tambah Alumni" style="position: fixed; bottom: 30px; right: 30px; width: 60px; height: 60px; border-radius: 50%; background: #E43134; color: #fff; border: none; font-size: 24px; box-shadow: 0 4px 15px rgba(228, 49, 52, 0.4); z-index: 1000; display: flex; align-items: center; justify-content: center; cursor: pointer; transition: transform 0.2s;">
                <i class="bi bi-plus-lg"></i>
            </button>
            @endif
HTML;
$content = str_replace('</body>', $fabHtml . "\n</body>", $content);

$headerBtnHtml = <<<'HTML'
                    <button onclick="openAlumniModal('add')" style="background:#7D5BA6; color:white; border:none; padding:8px 18px; border-radius:10px; font-weight:600; display:flex; align-items:center; gap:6px; font-size:13px; cursor:pointer; transition:transform 0.15s;">
                        <i class="bi bi-plus-lg"></i> Tambah
                    </button>
HTML;
$content = str_replace($headerBtnHtml, '', $content);

$oldJsEvent = <<<'JS'
    document.getElementById('fotoProfilInput').addEventListener('change', function(e) {
        if (this.files && this.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('photoPreviewCircle').innerHTML = `<img src="${e.target.result}" alt="Foto Profil">`;
            }
            reader.readAsDataURL(this.files[0]);
        }
    });
JS;
$newJsEvent = <<<'JS'
    document.getElementById('fotoProfilInput').addEventListener('change', function(e) {
        if (this.files && this.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('photoPreviewCircle').innerHTML = `<img src="${e.target.result}" alt="Foto Profil" style="width:100%; height:100%; object-fit:cover; border-radius:12px;">`;
                const text = document.getElementById('photoUploadText');
                const btn = document.getElementById('btnHapusFoto');
                if(text) text.style.display = 'none';
                if(btn) btn.style.display = 'flex';
            }
            reader.readAsDataURL(this.files[0]);
        }
    });
JS;
$content = str_replace($oldJsEvent, $newJsEvent, $content);

$oldHapus = <<<'JS'
    function hapusFotoProfil() {
        document.getElementById('photoPreviewCircle').innerHTML = '<i class="bi bi-person-fill"></i>';
        document.getElementById('fotoProfilInput').value = '';
        document.getElementById('hapusFotoInput').value = '1';
        document.getElementById('btnHapusFoto').style.display = 'none';
    }
JS;
$newHapus = <<<'JS'
    function hapusFotoProfil() {
        document.getElementById('photoPreviewCircle').innerHTML = '<i class="bi bi-plus-lg" style="font-size:36px;color:#94a3b8;"></i>';
        document.getElementById('fotoProfilInput').value = '';
        document.getElementById('hapusFotoInput').value = '1';
        const btn = document.getElementById('btnHapusFoto');
        const text = document.getElementById('photoUploadText');
        if(btn) btn.style.display = 'none';
        if(text) text.style.display = 'block';
    }
JS;
$content = str_replace($oldHapus, $newHapus, $content);

file_put_contents('resources/views/alumni/index.blade.php', $content);
echo "Final tweaks applied.";
?>
