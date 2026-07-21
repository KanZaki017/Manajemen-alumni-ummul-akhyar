<?php
$content = file_get_contents('resources/views/alumni/index.blade.php');

// 1. RE-INJECT CARD CSS
// We'll insert it right before /* ===== MOBILE RESPONSIVE (<= 768px) ===== */
$cardCss = <<<CSS

        /* ===== CARD LIST RECOVERY ===== */
        .card-list-container {
            display: flex;
            flex-direction: column;
            gap: 16px;
            padding-bottom: 30px;
        }

        .alumni-card {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
            padding: 16px 20px;
            display: flex;
            align-items: center;
            gap: 20px;
            transition: transform 0.2s, box-shadow 0.2s;
            position: relative;
            overflow: hidden;
        }
        
        .alumni-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(0,0,0,0.08);
        }

        .card-avatar-new {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: #f1f5f9;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .card-zone-2 {
            flex: 1;
            min-width: 200px;
        }

        .cz2-name {
            font-size: 15px;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 4px;
        }

        .cz2-nisn, .cz2-angkatan {
            font-size: 12.5px;
            color: #64748b;
        }

        .card-zone-3 {
            flex: 1.5;
            min-width: 250px;
            font-size: 12.5px;
            color: #64748b;
            line-height: 1.6;
        }

        .card-zone-4 {
            display: flex;
            flex-direction: column;
            gap: 6px;
            flex-shrink: 0;
            align-items: flex-end;
        }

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

        .btn-card-action:hover {
            filter: brightness(1.1);
            transform: scale(1.03);
        }

        .btn-card-action:active {
            transform: scale(0.97);
        }

        /* Fix weird vertical boxes */
        .table-scroll-container, .table-outer { 
            display: contents; 
        }

        /* ===== MOBILE RESPONSIVE (<= 768px) ===== */
CSS;
$content = str_replace('/* ===== MOBILE RESPONSIVE (<= 768px) ===== */', $cardCss, $content);

// 2. FIX openAlumniModal JS ERROR
$jsOld = <<<'JS'
        const guardianToggleBox = document.getElementById('guardianToggleBox');
        const photoBadge = document.getElementById('photoBadge');
        const photoUploadText = document.getElementById('photoUploadText');
        const photoUploadTrigger = document.getElementById('photoUploadTrigger');
        
        footerAdd.style.display = 'none';
        footerView.style.display = 'none';
        footerEdit.style.display = 'none';
        guardianToggleBox.style.display = 'flex';
        photoBadge.style.display = 'flex';
        photoUploadText.style.display = 'block';
        photoUploadTrigger.style.pointerEvents = 'auto';
JS;

$jsNew = <<<'JS'
        const guardianToggleBox = document.getElementById('guardianToggleBox');
        const photoUploadText = document.getElementById('photoUploadText');
        const photoUploadTrigger = document.getElementById('photoUploadTrigger');
        
        footerAdd.style.display = 'none';
        footerView.style.display = 'none';
        footerEdit.style.display = 'none';
        if(guardianToggleBox) guardianToggleBox.style.display = 'flex';
        if(photoUploadText) photoUploadText.style.display = 'block';
        if(photoUploadTrigger) photoUploadTrigger.style.pointerEvents = 'auto';
JS;
$content = str_replace($jsOld, $jsNew, $content);

$jsOldView = <<<'JS'
            if (mode === 'view') {
                footerView.style.display = 'flex';
                guardianToggleBox.style.display = 'none';
                photoBadge.style.display = 'none';
                photoUploadText.style.display = 'none';
                photoUploadTrigger.style.pointerEvents = 'none';
            } else {
JS;
$jsNewView = <<<'JS'
            if (mode === 'view') {
                footerView.style.display = 'flex';
                if(guardianToggleBox) guardianToggleBox.style.display = 'none';
                if(photoUploadText) photoUploadText.style.display = 'none';
                if(photoUploadTrigger) photoUploadTrigger.style.pointerEvents = 'none';
                document.getElementById('btnHapusFoto').style.display = 'none';
            } else {
JS;
$content = str_replace($jsOldView, $jsNewView, $content);

// 3. REMOVE THE FAB BUTTON
// The user said "di pinggir kanan layar terdapat kotak memanjang vertikal dengan tombol tambah yang berada di tengahnya. silahkan hapus."
$fabPattern = '/<!-- FAB Button \(for Admin\) -->[\s\S]*?<\/button>\s*@endif/';
$content = preg_replace($fabPattern, '', $content);

// 4. RESTORE INLINE + TAMBAH BUTTON NEXT TO EXCEL
// We will insert a button next to Download Excel in the header
$headerOld = <<<'HTML'
                <div style="display: flex; align-items: center; gap: 12px;">
                    @if(Auth::guard('web')->check() && Auth::user()->isAdmin())
HTML;
$headerNew = <<<'HTML'
                <div style="display: flex; align-items: center; gap: 12px;">
                    @if(Auth::guard('web')->check() && Auth::user()->isAdmin())
                    <button onclick="openAlumniModal('add')" style="background:#7D5BA6; color:white; border:none; padding:8px 18px; border-radius:10px; font-weight:600; display:flex; align-items:center; gap:6px; font-size:13px; cursor:pointer; transition:transform 0.15s;">
                        <i class="bi bi-plus-lg"></i> Tambah
                    </button>
HTML;
$content = str_replace($headerOld, $headerNew, $content);


file_put_contents('resources/views/alumni/index.blade.php', $content);
echo "Fixes applied.";
?>
