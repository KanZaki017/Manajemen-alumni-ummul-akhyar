<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Data Alumni - Sistem Informasi Manajemen Alumni</title>
    <meta name="description" content="Halaman data alumni Sistem Informasi Manajemen Alumni MA Ummul Akhyar">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        .preview-modal-backdrop {
            display: none;
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 2000;
            align-items: center;
            justify-content: center;
        }
        .preview-modal-backdrop.open {
            display: flex !important;
        }
    
    

        /* ===== RESET & BASE ===== */
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        html, body { height: 100%; overflow: hidden; font-family: 'Plus Jakarta Sans', sans-serif; font-size: 14px; }

        /* ===== CSS VARIABLES ===== */
        :root {
            --main-bg: #E5E7EB;
            --header-bg: #F5FDFD;
            --accent: #7D5BA6;
        }

        /* ===== MAIN CONTENT ===== */
        .main-content {
            flex: 1;
            background: var(--main-bg);
            display: flex;
            flex-direction: column;
            height: 100vh;
            overflow-y: auto; -webkit-overflow-scrolling: touch;
            /* Page transition fade-in */
            animation: fadeIn 200ms ease both;
            min-width: 0;
            transition: margin-left var(--transition-sidebar);
        }

        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }

        /* ===== CONTENT AREA ===== */
        .content-area {
    padding: 18px 20px 16px;
}

        /* ===== TABLE WRAPPER ===== */
        .table-outer {
            flex: 1;
            display: flex;
            flex-direction: column;
            background: transparent;
            /* FIX: use 'clip' not 'hidden' so sticky works but dropdowns from filter-bar (above) still show */
            overflow: hidden;
            min-height: 0;
            position: relative;
            z-index: 1; /* lower than filter-bar */
            animation: filterFadeIn 200ms ease 100ms both;
        }

        .table-scroll-container {
            flex: 1;
            overflow: auto;
            position: relative;
        }

        .data-table {
            width: max-content;
            min-width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }

        /* Table Header */
        .data-table thead {
            animation: filterFadeIn 200ms ease 150ms both;
        }

        .data-table thead th {
            background: #1A2980;
            color: #fff;
            font-weight: 700;
            font-size: 12px;
            padding: 12px 14px;
            white-space: nowrap;
            position: sticky;
            top: 0;
            z-index: 10;
            border-right: 1px solid rgba(255,255,255,0.1);
            user-select: none;
            text-align: center;
        }

        .data-table thead th:last-child { border-right: none; }

        /* Sticky Action Column Header */
        .th-sticky-right {
            position: sticky !important;
            right: 0;
            z-index: 20 !important;
            background: #1A2980 !important;
            box-shadow: -3px 0 8px rgba(0,0,0,0.12);
        }

        /* Table Body Rows */
        .data-table tbody tr {
            border-bottom: 1px solid #f0f0f0;
            transition: background 0.18s;
            opacity: 0;
            animation: rowFadeIn 0.3s ease forwards;
        }

        .data-table tbody tr:hover { background: #f7f8fc; }

        /* FIX: CENTER ALIGN tbody td */
        .data-table tbody td {
            padding: 10px 14px;
            font-size: 12.5px;
            color: #333;
            white-space: nowrap;
            vertical-align: middle;
            text-align: center;
        }

        @keyframes rowFadeIn {
            to { opacity: 1; }
        }

        /* Sticky action column body */
        .td-sticky-right {
            position: sticky;
            right: 0;
            background: #fff;
            box-shadow: -3px 0 8px rgba(0,0,0,0.08);
            z-index: 5;
        }

        .data-table tbody tr:hover .td-sticky-right {
            background: #f7f8fc;
        }

        /* Alumni Avatar in table */
        .alumni-avatar {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            font-weight: 700;
            color: #fff;
            flex-shrink: 0;
            overflow: hidden;
            padding: 0;
            vertical-align: middle;
        }

        /* Name cell: keep avatar + name inline */
        .td-nama-cell {
            display: flex;
            align-items: center;
            gap: 10px;
            white-space: nowrap;
        }

        /* Empty row */
        .empty-row td {
            text-align: center;
            padding: 40px;
            color: #888;
            font-size: 14px;
        }

        /* ===== PAGINATION ===== */
        .pagination-bar {
            background: transparent;
            border: none;
            padding: 16px 20px 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            gap: 10px;
            flex-wrap: wrap;
        }

        .pagination-bar .page-item {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            border: 1px solid #cbd5e1;
            background: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13.5px;
            font-weight: 700;
            color: #475569;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.2s ease;
            box-shadow: 0 2px 4px rgba(0,0,0,0.02);
        }

        .pagination-bar .page-item:hover,
        .pagination-bar .page-item.active {
            background: #091e99;
            color: #fff;
            border-color: #091e99;
            box-shadow: 0 4px 12px rgba(9, 30, 153, 0.4);
            transform: translateY(-2px);
        }

        .pagination-bar .page-arrow {
            background: #fff;
            border: 1px solid #cbd5e1;
            color: #475569;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.2s ease;
            box-shadow: 0 2px 4px rgba(0,0,0,0.02);
        }

        .pagination-bar .page-arrow:hover { 
            background: #f1f5f9; 
            color: #1e293b;
        }
        .pagination-bar .page-arrow.disabled { 
            opacity: 0.5; 
            pointer-events: none; 
            background: transparent;
            border-color: #e2e8f0;
        }

        /* ===== ALUMNI FORM MODAL ===== */
        .alumni-modal-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.4);
            backdrop-filter: blur(5px);
            z-index: 5000;
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.2s ease;
        }

        .alumni-modal-backdrop.active {
            opacity: 1;
            pointer-events: all;
        }

        .alumni-modal-container {
        padding: 0;
            background: #8A97CC;
            border-radius: 16px;
            width: 100%;
            max-width: 1000px;
            max-height: 90vh;
            display: flex;
            flex-direction: column;
            transform: scale(0.95);
            opacity: 0;
            transition: transform 0.25s ease-out, opacity 0.25s ease-out;
            box-shadow: 0 10px 40px rgba(0,0,0,0.15);
            overflow: hidden;
        }

        .alumni-modal-backdrop.active .alumni-modal-container {
        padding: 0;
            transform: scale(1);
            opacity: 1;
        }

        .alumni-modal-backdrop.closing .alumni-modal-container {
        padding: 0;
            transform: scale(0.95);
            opacity: 0;
        }

        .alumni-modal-header {
            background: linear-gradient(135deg, #091e99, #b71c1c);
            padding: 24px;
            border-bottom: 1px solid #d0dbe3;
            display: flex;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 10;
        }

        .btn-modal-close {
            background: transparent;
            border: none;
            font-size: 24px;
            color: #ffffff;
            cursor: pointer;
            width: 32px;
            height: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            transition: background 0.15s;
        }
        
        .btn-modal-close:hover {
            background: rgba(255, 255, 255, 0.2);
        }

        .alumni-modal-title {
            flex: 1;
            text-align: center;
            font-weight: 750;
            font-size: 24px;
            color: #fff;
            margin-right: 0;
        }

        .alumni-modal-body {
            padding: 20px 30px 20px;
            overflow-y: auto;
            flex: 1;
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        /* Staggered animation for modal body content */
        .alumni-modal-backdrop.active .alumni-modal-body > * {
            animation: fadeUp 0.3s ease forwards;
            opacity: 0;
        }

        .alumni-modal-backdrop.active .photo-upload-section { animation-delay: 60ms; }
        .alumni-modal-backdrop.active .card-section-1 { animation-delay: 120ms; }
        .alumni-modal-backdrop.active .card-section-2 { animation-delay: 180ms; }
        .alumni-modal-backdrop.active .card-section-3 { animation-delay: 240ms; }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Modal Profile Layout */
        .modal-profile-area {
            display: grid;
            grid-template-columns: 140px 1fr;
            gap: 32px;
            background: #fff;
            border-radius: 16px;
            padding: 24px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.03);
            border: none;
            align-items: start;
        }

        .photo-upload-section {
            position: relative;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .photo-square {
            width: 140px;
            height: 140px;
            border-radius: 16px;
            border: 2px dashed #cbd5e1;
            background: #f8fafc;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            overflow: visible;
            cursor: pointer;
            transition: all 0.2s ease;
            position: relative;
        }

        .photo-square:hover {
            border-color: #7D5BA6;
            background: #f1f5f9;
        }

        .photo-square img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .photo-upload-text {
            font-size: 11.5px;
            color: #64748b;
            margin-top: 10px;
            font-weight: 500;
            text-align: center;
            pointer-events: none;
        }

                .avatar-wrapper {
            position: relative;
            display: inline-block;
        }
        .profile-badge-btn {
            position: absolute;
            bottom: 0;
            right: 0;
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: #fff;
            border: 2px solid #fff;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s ease;
            padding: 0;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
        }
        .profile-badge-btn.badge-hapus {
            background: #B71C1C;
            color: #fff;
            border-color: #fff;
        }
        .profile-badge-btn:hover {
            transform: scale(1.1);
        }
        .profile-badge-btn.badge-hapus:hover {
            background: #9a1717;
            transform: scale(1.1);
        }

        .modal-profile-fields {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        /* Modal Details Layout */
        .modal-details-area {
            background: #fff;
            border-radius: 16px;
            padding: 24px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.03);
            border: none;
            margin-top: 24px;
        }

        .modal-details-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }
        .modal-details-header {
            grid-column: 1 / -1;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 8px;
            font-size: 15px;
            display: flex;
            align-items: center;
            gap: 8px;
            padding-bottom: 8px;
            border-bottom: 1px solid #f1f5f9;
        }

        .form-group.full-width { grid-column: 1 / -1; }

        .form-group label {
            display: block;
            font-size: 12px;
            color: #475569;
            margin-bottom: 6px;
            font-weight: 600;
        }
        .form-control {
            width: 100%;
            padding: 10px 14px;
            border: 1px solid rgba(0,0,0,0.2);
            border-radius: 10px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
            font-size: 15px;
            font-family: inherit;
            transition: all 0.2s;
            background: #f8fafc;
        }
        .form-control:focus {
            background: #fff;
            border-color: #091e99;
            outline: none;
            box-shadow: 0 0 0 3px rgba(125, 91, 166, 0.1);
        }
        .form-control:disabled, .form-control[readonly] {
            background: #f8f9fa;
            color: #64748b;
        }

        /* Guardian Toggle Modernized */
        .guardian-toggle {
            grid-column: 1 / -1;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: #f8fafc;
            padding: 14px 16px;
            border-radius: 10px;
            border: 1px solid #e2e8f0;
            cursor: pointer;
            margin-top: 8px;
        }
        .guardian-toggle-text { font-size: 13.5px; font-weight: 600; color: #1e293b; }
        .guardian-fields { display: none; grid-template-columns: 1fr 1fr; gap: 16px; grid-column: 1 / -1; margin-top: 8px; }
        .guardian-fields.active { display: grid; }

        /* Mobile specific adjustments */
        @media (max-width: 768px) {
            .modal-profile-area { grid-template-columns: 1fr; justify-items: center; text-align: left; }
            .modal-profile-fields { width: 100%; grid-template-columns: 1fr; }
            .modal-details-grid { grid-template-columns: 1fr; }
        }
        
        /* Switch */
        .switch { position: relative; display: inline-block; width: 44px; height: 24px; }
        .switch input { opacity: 0; width: 0; height: 0; }
        .slider { position: absolute; cursor: pointer; top: 0; left: 0; right: 0; bottom: 0; background-color: #cbd5e1; transition: .3s; border-radius: 24px; }
        .slider:before { position: absolute; content: ""; height: 18px; width: 18px; left: 3px; bottom: 3px; background-color: white; transition: .3s; border-radius: 50%; box-shadow: 0 2px 4px rgba(0,0,0,0.2); }
        input:checked + .slider { background-color: #091e99; }
        input:checked + .slider:before { transform: translateX(20px); }

        
        
        /* ===== MODAL FOOTER CSS ===== */
        .alumni-modal-footer {
            padding: 16px 24px;
            border-top: 1px solid #e2e8f0;
            background: #f8fafc;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            border-radius: 0 0 16px 16px;
        }

        .alumni-modal-footer .btn-modal-action {
            flex: 1;
            justify-content: center;
        }
        
        .btn-modal-action {
            padding: 10px 20px;
            border-radius: 10px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 12px;
            border: none;
            transition: all 0.2s;
        }

        .btn-secondary-action {
            background: transparent;
            color: #334155;
            border: 1px solid #94a3b8;
        }
        .btn-secondary-action:hover { background: #cbd5e1; }

        .btn-primary-action {
            background: #091e99;
            color: #fff;
        }
        .btn-primary-action:hover { background: #071677; transform: translateY(-1px); box-shadow: 0 4px 12px rgba(9, 30, 153, 0.2); }
        .btn-danger-action {
            background: #B71C1C;
            color: #fff;
        }
        .btn-danger-action:hover {
            background: #9a1717;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(183, 28, 28, 0.2);
        }

        
        .btn-outline-primary {
            background: transparent;
            color: #7D5BA6;
            border: 2px solid #7D5BA6;
        }
        .btn-outline-primary:hover {
            background: #fcfaff;
        }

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
    padding: 24px;
    display: flex;
    align-items: center;
    gap: 16px;
    transition: transform 0.2s, box-shadow 0.2s;
    position: relative;
}

.alumni-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 15px rgba(0,0,0,0.08);
}

.card-top-row {
    display: flex;
    align-items: center;
    gap: 16px;
    flex-shrink: 0;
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
    overflow: hidden;
}

.card-zone-2 {
    min-width: 160px;
    display: flex;
    flex-direction: column;
}

.cz2-name {
    font-size: 15px;
    font-weight: 700;
    color: #1e293b;
    margin-bottom: 4px;
}

.cz2-nisn, .cz2-angkatan {
    font-size: 12px;
    color: #64748b;
}

.card-info-row {
    display: flex; flex-wrap: wrap;
    gap: 16px;
    flex: 1;
    font-size: 12.5px;
    color: #475569;
    line-height: 1.6;
    align-items: center;
    align-self: flex-end;
    padding-bottom: 2px;
}

.card-info-row > div:first-child {
    width: 200px;
    flex-shrink: 0;
}

.card-info-row > div:last-child {
    flex: 1; min-width: 0;
}

.card-zone-4 {
    display: flex;
    flex-direction: row;
    gap: 6px;
    flex-shrink: 0;
    align-items: center;
    justify-content: flex-end;
}

.btn-card-action {
    padding: 6px 14px;
    border-radius: 20px;
    font-size: 11.5px;
    font-weight: 600;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 5px;
    transition: filter 0.2s, transform 0.1s;
    border: none;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    min-width: 75px;
    width: 75px;
    white-space: nowrap;
}

.btn-card-action:hover { filter: brightness(1.1); transform: scale(1.03); }
.btn-card-action:active { transform: scale(0.97); }

        /* Fix weird vertical boxes */
        

        /* ===== MOBILE RESPONSIVE (<= 768px) ===== */
        @media (max-width: 768px) {
    .alumni-card {
        flex-direction: column;
        align-items: stretch;
        gap: 16px;
        padding: 16px;
    }

    .card-top-row {
        display: grid;
        grid-template-columns: 60px 1fr;
        gap: 12px;
        align-items: center;
        width: 100%;
    }

    .card-info-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 8px;
        width: 100%;
        font-size: 12px;
    }

    .card-zone-4 {
        display: flex;
        flex-direction: row;
        gap: 8px;
        width: 100%;
        border-top: 1px solid #eee;
        padding-top: 10px;
        justify-content: center;
    }

    .btn-card-action {
        padding: 7px 16px;
        width: auto;
        min-width: 80px;
        flex: none;
    }
}
.photo-overlay {
    position: absolute;
    inset: 0;
    background: rgba(0,0,0,0.45);
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-size: 22px;
    opacity: 0;
    pointer-events: none;
    transition: opacity 0.2s ease;
    z-index: 5;
}
.photo-square.has-photo .photo-overlay { pointer-events: auto; }
@media (hover: hover) and (pointer: fine) {
    .photo-square.has-photo:hover .photo-overlay { opacity: 1; }
}
.photo-square.has-photo.tapped .photo-overlay { opacity: 1; }

</style>
</head>
<body>

<!-- ===== ALUMNI FORM MODAL ===== -->
<div class="alumni-modal-backdrop" id="alumniModal">
    <div class="alumni-modal-container" id="alumniModalContainer">
        <form id="alumniForm" method="POST" enctype="multipart/form-data" style="display:contents;">
            @csrf
            <input type="hidden" name="_method" id="alumniFormMethod" value="POST">
            <input type="hidden" id="alumniId" value="">
            
            <div class="alumni-modal-header">
                <span class="mobile-drag-handle d-md-none"></span>
                <div class="alumni-modal-title" id="alumniModalTitle">Lihat Data Alumni</div>
            </div>

            <div class="alumni-modal-body" style="background:#e1e6eb;">
                <!-- AREA 1: PROFIL UTAMA -->
                <div class="modal-profile-area">
                    <!-- Kiri: Foto Profil -->
                    <div class="photo-upload-section">
                                                                              <div class="avatar-wrapper">
                                <div class="photo-square" id="photoUploadTrigger">
                                    <div style="width:100%; height:100%; overflow:hidden; border-radius:14px;">
                                        <div id="photoPreviewCircle" style="width:100%; height:100%; display:flex; align-items:center; justify-content:center;">
                                            <i class="bi bi-plus-lg" id="photoPlaceholder" style="font-size: 36px; color: #94a3b8;"></i>
                                        </div>
                                        <input type="file" name="foto_profil" id="fotoProfilInput" style="display:none;" accept="image/jpeg,image/png,image/jpg">
                                    <div class="photo-overlay" id="photoOverlay" onclick="event.stopPropagation(); hapusFotoProfil()"><i class="bi bi-trash-fill"></i></div></div>
                                </div>
                                
                            </div>
                          <div class="photo-upload-text" id="photoUploadText">Ketuk untuk<br>unggah foto</div>
                        <input type="hidden" name="hapus_foto" id="hapusFotoInput" value="0">
                    </div>
                    
                    <!-- Kanan: Info Kunci -->
                    <div class="modal-profile-fields">
                        <div class="form-group full-width">
                            <label>Nama Lengkap</label>
                            <input type="text" name="nama" id="form_nama" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>NIS Lokal</label>
                            <input type="text" name="nis_lokal" id="form_nis_lokal" class="form-control">
                        </div>
                        <div class="form-group">
                            <label>NISN</label>
                            <input type="text" name="nisn" id="form_nisn" class="form-control" pattern="[0-9]*" title="Hanya angka">
                        </div>
                        <div class="form-group">
                            <label>Angkatan</label>
                            <select id="form_angkatan_display" class="form-control" disabled>
                                <option value="">- Otomatis -</option>
                            </select>
                            <input type="hidden" name="angkatan" id="form_angkatan">
                        </div>
                        <div class="form-group">
                            <label>Tingkat Awal</label>
                            <select name="tingkat_awal" id="form_tingkat_awal" class="form-control" onchange="calcAngkatan()">
                                <option value="">Pilih...</option>
                                <option value="X">X</option>
                                <option value="XI">XI</option>
                                <option value="XII">XII</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Tanggal Diterima</label>
                            <input type="date" name="tanggal_terima" id="form_tanggal_terima" class="form-control" onchange="calcAngkatan()" oninput="calcAngkatan()">
                        </div>
                    </div>
                </div>

                <!-- AREA 2: DATA TAMBAHAN -->
                <div class="modal-details-area">
                    <div class="modal-details-grid">
                        <div class="modal-details-header"><i class="bi bi-person-lines-fill"></i> Rincian Identitas</div>
                        
                        <div class="form-group">
                            <label>Jenis Kelamin</label>
                            <select name="jenis_kelamin" id="form_jenis_kelamin" class="form-control" required>
                                <option value="" disabled selected>Pilih...</option>
                                <option value="Laki-laki">Laki-laki</option>
                                <option value="Perempuan">Perempuan</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Agama</label>
                            <select name="agama" id="form_agama" class="form-control">
                                <option value="">Pilih...</option>
                                <option value="Islam">Islam</option>
                                <option value="Kristen">Kristen</option>
                                <option value="Katolik">Katolik</option>
                                <option value="Hindu">Hindu</option>
                                <option value="Buddha">Buddha</option>
                                <option value="Konghucu">Konghucu</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Tempat Lahir</label>
                            <input type="text" name="tempat_lahir" id="form_tempat_lahir" class="form-control">
                        </div>
                        <div class="form-group">
                            <label>Tanggal Lahir</label>
                            <input type="date" name="tanggal_lahir" id="form_tanggal_lahir" class="form-control">
                        </div>
                        <div class="form-group full-width">
                            <label>Alamat</label>
                            <textarea name="alamat" id="form_alamat" class="form-control" rows="2"></textarea>
                        </div>
                        <div class="form-group">
                            <label>Status Keluarga</label>
                            <select name="status_keluarga" id="form_status_keluarga" class="form-control">
                                <option value="">Pilih...</option>
                                <option value="Anak Kandung">Anak Kandung</option>
                                <option value="Anak Angkat">Anak Angkat</option>
                                <option value="Anak Tiri">Anak Tiri</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Anak Ke-</label>
                            <input type="number" name="anak_ke" id="form_anak_ke" class="form-control" min="1">
                        </div>
                        <div class="form-group full-width">
                            <label>Sekolah Asal (Sebelumnya)</label>
                            <input type="text" name="sekolah_asal" id="form_sekolah_asal" class="form-control">
                        </div>

                        <div class="modal-details-header" style="margin-top: 24px;"><i class="bi bi-people-fill"></i> Data Orang Tua</div>
                        
                        <div class="form-group">
                            <label>Nama Ayah</label>
                            <input type="text" name="nama_ayah" id="form_nama_ayah" class="form-control">
                        </div>
                        <div class="form-group">
                            <label>Pekerjaan Ayah</label>
                            <select name="pekerjaan_ayah" id="form_pekerjaan_ayah" class="form-control">
                                <option value="">Pilih...</option>
                                <option value="Petani/Peternak">Petani/Peternak</option>
                                <option value="Wiraswasta/Wirausaha">Wiraswasta/Wirausaha</option>
                                <option value="Pedagang">Pedagang</option>
                                <option value="Lainnya">Lainnya</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Nama Ibu</label>
                            <input type="text" name="nama_ibu" id="form_nama_ibu" class="form-control">
                        </div>
                        <div class="form-group">
                            <label>Pekerjaan Ibu</label>
                            <select name="pekerjaan_ibu" id="form_pekerjaan_ibu" class="form-control">
                                <option value="">Pilih...</option>
                                <option value="Petani/Peternak">Petani/Peternak</option>
                                <option value="Wiraswasta/Wirausaha">Wiraswasta/Wirausaha</option>
                                <option value="Pedagang">Pedagang</option>
                                <option value="Lainnya">Lainnya</option>
                            </select>
                        </div>
                        <div class="form-group full-width">
                            <label>Alamat Orang Tua</label>
                            <textarea name="alamat_orang_tua" id="form_alamat_orang_tua" class="form-control" rows="2"></textarea>
                        </div>

                        <div class="guardian-toggle" id="guardianToggleBox">
                            <div class="guardian-toggle-text">Tambahkan Data Wali</div>
                            <label class="switch">
                                <input type="checkbox" id="toggleWaliCheck">
                                <span class="slider"></span>
                            </label>
                        </div>
                        
                        <div class="guardian-fields" id="guardianFields">
                            <div class="form-group">
                                <label>Nama Wali</label>
                                <input type="text" name="nama_wali" id="form_nama_wali" class="form-control">
                            </div>
                            <div class="form-group">
                                <label>Pekerjaan Wali</label>
                                <select name="pekerjaan_wali" id="form_pekerjaan_wali" class="form-control">
                                    <option value="">Pilih...</option>
                                    <option value="Petani/Peternak">Petani/Peternak</option>
                                    <option value="Wiraswasta/Wirausaha">Wiraswasta/Wirausaha</option>
                                    <option value="Pedagang">Pedagang</option>
                                    <option value="Lainnya">Lainnya</option>
                                </select>
                            </div>
                            <div class="form-group full-width">
                                <label>Alamat Wali</label>
                                <textarea name="alamat_wali" id="form_alamat_wali" class="form-control" rows="2"></textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="alumni-modal-footer" id="modalFooterAdd">
                <button type="button" class="btn-modal-action btn-secondary-action" onclick="closeAlumniModal()">
                    Tutup
                </button>
                <button type="submit" class="btn-modal-action btn-primary-action" id="btnSubmitAdd">
                    <i class="bi bi-floppy-fill"></i> Simpan
                </button>
            </div>
            
            <div class="alumni-modal-footer" id="modalFooterView" style="display:none;">
                <button type="button" class="btn-modal-action btn-secondary-action" onclick="closeAlumniModal()">
                    Tutup
                </button>
            </div>
            
            <div class="alumni-modal-footer" id="modalFooterEdit" style="display:none;">
                <button type="button" class="btn-modal-action btn-secondary-action" onclick="closeAlumniModal()">
                    Batal
                </button>
                <button type="submit" class="btn-modal-action btn-primary-action" id="btnSubmitEdit">
                    <i class="bi bi-floppy-fill"></i> Simpan
                </button>
            </div>
        </form>
    </div>
</div>


@include('layouts.partials.delete-modal', ['deleteModalId' => 'deleteModal', 'deleteNamaId' => 'deleteAlumniName', 'confirmBtnId' => 'btnModalHapus', 'cancelFn' => 'closeDeleteModal()'])

@include('layouts.partials.toast')

<!-- ===== APP WRAPPER ===== -->
<div class="app-wrapper">

    @include('layouts.partials.sidebar')

    <!-- ===== MAIN CONTENT ===== -->
    <div class="main-content" id="mainContent">

        @include('layouts.partials.top-header', ['searchRoute' => 'alumni.index', 'pageTitle' => 'Data Alumni', 'pageSubtitle' => 'Kelola direktori seluruh alumni lembaga pendidikan Ummul Akhyar.', 'searchPlaceholder' => 'Cari Nama, Angkatan, atau Jenis Kelamin...'])

<!-- ===== CONTENT AREA ===== -->
        <div class="content-area">

            @php
                $slotRight = '';
                if(Auth::user()->isAdmin() && request('angkatan')) {
                    $slotRight = '<button type="button" id="btnDownloadExcel" class="btn-filter" style="background:#B71C1C; border:none; color:#000;" onclick="openPreviewModal(new URLSearchParams(window.location.search).get(\'angkatan\'))"><i class="bi bi-file-earmark-excel"></i> <span id="btnDownloadExcelText">Download Excel</span></button>';
                }
            @endphp
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; flex-wrap: wrap; gap: 12px;">
                <div style="display: flex; align-items: center;">
                    <h5 style="margin:6px 0 0; font-weight:700; color:#1a1a1a; font-size:13px;">
                        Daftar Alumni : <span id="totalDataBadge" style="font-weight:700; color: #b71c1c;">{{ $alumnis instanceof \Illuminate\Pagination\LengthAwarePaginator ? $alumnis->total() : $alumnis->count() }} </span>
                    </h5>
                </div>
                
                <div style="display: flex; align-items: center; gap: 12px;">
                    @if(Auth::guard('web')->check() && Auth::user()->isAdmin())

                    <style>
    
    

                        .dropdown-item-custom:hover { background: #f5f5f5; color: #1a1a1a; }
                    </style>
                    <div class="dropdown-wrap" id="dropExportWrap" style="position:relative; display:inline-block;">
                        <button id="btnExport" onclick="toggleDropdown('dropExport', this)" style="background:#115e2b; border:none; color:#fff; padding: 8px 18px; border-radius: 50px; font-weight: 600; display:flex; align-items:center; gap:6px; cursor:pointer; font-size:13px; font-family:inherit; transition: transform 0.15s, filter 0.15s;">
                            <i class="bi bi-file-earmark-excel-fill"></i>
                            <span id="labelExport">Download Excel</span>
                            <i class="bi bi-chevron-down" style="font-size:11px;"></i>
                        </button>
                        <div class="dropdown-menu-custom" id="dropExport" style="display:none; position:absolute; right:0; top:100%; margin-top:8px; background:white; border-radius:10px; box-shadow:0 4px 12px rgba(0,0,0,0.15); padding:8px; z-index:1000; min-width: 160px;">
                            @if(isset($angkatanList) && $angkatanList->isNotEmpty())
                                @foreach($angkatanList as $ang)
                                    <button type="button" onclick="openPreviewModal('{{ $ang }}')" class="dropdown-item-custom" style="display:block; padding:8px 12px; color:#333; text-decoration:none; border-radius:6px; font-size:13px; font-weight:500; font-family:inherit;; width:100%; text-align:left; border:none; background:transparent; cursor:pointer;">Angkatan {{ $ang }}</button>
                                @endforeach
                            @else
                                <div class="dropdown-item-custom" style="color:#aaa; pointer-events:none; padding:8px 12px; font-size:13px; font-weight:500;">Belum ada data</div>
                            @endif
                        </div>
                    </div>
                    <script>
                        function toggleDropdown(id, btn) {
                            var menu = document.getElementById(id);
                            if(menu.style.display === 'none') {
                                menu.style.display = 'block';
                            } else {
                                menu.style.display = 'none';
                            }
                        }
                        document.addEventListener('click', function(e) {
                            if (!e.target.closest('#dropExportWrap')) {
                                var menu = document.getElementById('dropExport');
                                if (menu) menu.style.display = 'none';
                            }
                        });
</script>
                    @endif
                </div>
            </div>

            
            


<!-- - UNIVERSAL CARD LIST - -->
            <div class="card-list-container" id="mobileCards">
                @forelse($alumnis as $index => $alumni)
                <div class="alumni-card" id="card-{{ $alumni->id }}" style="animation-delay: {{ $index * 50 }}ms;">
                    <div class="card-top-row">
                        <div class="card-avatar-new">
                            @if($alumni->foto_profil)
                            <img src="{{ asset('storage/' . $alumni->foto_profil) }}" alt="{{ $alumni->nama }}" style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%;">
                            @else
                            <i class="bi bi-person-fill" style="font-size: 36px; color: #888;"></i>
                            @endif
                        </div>
                        <div class="card-zone-2">
                            <div class="cz2-name">{{ $alumni->nama }}</div>
                            <div class="cz2-nisn">NISN : {{ $alumni->nisn ?? '-' }}</div>
                            <div class="cz2-angkatan">Angkatan : {{ $alumni->angkatan ?? '-' }}</div>
                        </div>
                    </div>
                    <div class="card-info-row">
                        <div>
                            Jenis Kelamin : {{ $alumni->jenis_kelamin ?? '-' }}<br>
                            Agama : {{ $alumni->agama ?? '-' }}
                        </div>
                        <div  title="{{ $alumni->tempat_lahir ?? '-' }}, {{ $alumni->tanggal_lahir ? \Carbon\Carbon::parse($alumni->tanggal_lahir)->locale('id')->translatedFormat('d F Y') : '-' }}">
                            TTL : {{ $alumni->tempat_lahir ?? '-' }}, {{ $alumni->tanggal_lahir ? \Carbon\Carbon::parse($alumni->tanggal_lahir)->locale('id')->translatedFormat('d F Y') : '-' }}
                        </div>
                    </div>
                    <div class="card-zone-4">
                        <button onclick="openAlumniModal('view', {{ $alumni->id }})" class="btn-card-action lihat" style="background:#28a745; color:white; border:none;">
                            <i class="bi bi-eye-fill"></i> Lihat
                        </button>
                        @if(Auth::user()->isAdmin() || (Auth::guard('alumni')->check() && Auth::guard('alumni')->id() == $alumni->id))
                          <button onclick="openAlumniModal('edit', {{ $alumni->id }})" class="btn-card-action edit" style="background:#ffc107; color:white; border:none;">
                              <i class="bi bi-pencil-fill"></i> Edit
                          </button>
                          @endif
                          @if(Auth::user()->isAdmin())
                          <button class="btn-card-action hapus" onclick="openDeleteModal({{ $alumni->id }}, this.dataset.nama)" data-nama="{{ $alumni->nama }}" style="background:#B71C1C; color:#fff; border:none;">
                              <i class="bi bi-trash3-fill"></i> Hapus
                          </button>
                          @endif
                    </div>
                </div>
                @empty
                <div style="text-align:center; padding:40px; color:#888;">
                    <i class="bi bi-inbox" style="font-size:32px; display:block; margin-bottom:8px;"></i>
                    Tidak ada data alumni ditemukan.
                </div>
                @endforelse

                @include('layouts.partials.pagination', ['paginator' => $alumnis])

</div><!-- /content-area -->
    </div><!-- /main-content -->
</div><!-- /app-wrapper -->



<script>
    /* - HELPER - Avatar Color Generator (consistent per name) - */

    // Close all kebab menus on outside click or scroll
    
    

    /* - RIPPLE EFFECT - */
    document.querySelectorAll('.btn-filter').forEach(btn => {
        btn.addEventListener('mousedown', function(e) {
            const r = document.createElement('span');
            r.classList.add('ripple');
            const rect = this.getBoundingClientRect();
            const size = Math.max(rect.width, rect.height);
            r.style.width = r.style.height = size + 'px';
            r.style.left = (e.clientX - rect.left - size / 2) + 'px';
            r.style.top  = (e.clientY - rect.top  - size / 2) + 'px';
            this.appendChild(r);
            setTimeout(() => r.remove(), 600);
        });
    });

    /* - DELETE MODAL - */
    function openDeleteModal(id, nama) {
        // Tutup kebab menu yang masih terbuka sebelum modal hapus tampil
        
        document.getElementById('deleteAlumniName').textContent = nama;
        document.getElementById('deleteModalForm').action = `/alumni/${id}`;
        const backdrop = document.getElementById('deleteModal');
        backdrop.style.display = 'flex';
        requestAnimationFrame(() => backdrop.classList.add('active'));
    }

    function closeDeleteModal(callback) {
        const box = document.getElementById('deleteModalBox');
        const backdrop = document.getElementById('deleteModal');
        box.classList.add('closing');
        backdrop.classList.remove('active');
        setTimeout(() => {
            backdrop.style.display = 'none';
            box.classList.remove('closing');
            if (callback) callback();
        }, 200);
    }

    // Prevent closing when clicking outside the delete modal
    // document.getElementById('deleteModal').addEventListener('click', function(e) { if(e.target === this) closeDeleteModal(); });

    // Handle delete with row animation
    document.getElementById('deleteModalForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const form = this;
        const url = form.action;
        const csrf = document.querySelector('meta[name="csrf-token"]').content;

        const rowIdMatch = url.match(/\/alumni\/(\d+)/);
        const alumniId = rowIdMatch ? rowIdMatch[1] : null;

        const box = document.getElementById('deleteModalBox');
        const backdrop = document.getElementById('deleteModal');
        box.style.transition = 'transform 0.2s ease, opacity 0.2s ease';
        box.style.transform = 'translateY(20px)';
        box.style.opacity = '0';
        backdrop.style.background = 'rgba(0,0,0,0)';
        setTimeout(() => {
            backdrop.style.display = 'none';
            box.style.transform = '';
            box.style.opacity = '';

            fetch(url, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrf,
                    'X-HTTP-Method-Override': 'DELETE',
                    'Accept': 'application/json',
                },
                body: new URLSearchParams({ '_method': 'DELETE', '_token': csrf }),
            })
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    animateRowDelete(alumniId);
                    showToast('success', 'Data alumni berhasil dihapus.');
                }
            })
            .catch(() => { window.location.reload(); });
        }, 200);
    });

    function animateRowDelete(id) {
        // Desktop row
        const row = document.getElementById('row-' + id);
        if (row) {
            row.style.background = '#ffeaea';
            row.style.transition = 'all 0.35s ease';
            setTimeout(() => {
                row.style.maxHeight = row.offsetHeight + 'px';
                row.style.overflow  = 'hidden';
                setTimeout(() => {
                    row.style.maxHeight = '0';
                    row.style.padding   = '0';
                    row.style.opacity   = '0';
                    setTimeout(() => row.remove(), 400);
                }, 80);
            }, 200);
        }

        // Mobile card
        const card = document.getElementById('card-' + id);
        if (card) {
            card.style.background = '#ffeaea';
            card.style.transition = 'all 0.35s ease';
            setTimeout(() => {
                card.style.maxHeight = card.offsetHeight + 'px';
                card.style.overflow  = 'hidden';
                setTimeout(() => {
                    card.style.maxHeight = '0';
                    card.style.margin    = '0';
                    card.style.padding   = '0';
                    card.style.opacity   = '0';
                    setTimeout(() => card.remove(), 400);
                }, 80);
            }, 200);
        }
    }



    
    const staggerDelay = 30;
    document.querySelectorAll('.alumni-card').forEach((el, i) => {
        el.style.animationDelay = (i * staggerDelay) + 'ms';
    });

    // - EXCEL DOWNLOAD LOGIC -
    const currentAngkatanFilter = new URLSearchParams(window.location.search).get('angkatan');
    const btnDownloadExcel = document.getElementById('btnDownloadExcel');
    
    if (currentAngkatanFilter && btnDownloadExcel) {
        checkAngkatanData(currentAngkatanFilter);
    }

    function checkAngkatanData(angkatan) {
        if (!angkatan || !btnDownloadExcel) { hideDownloadButton(); return; }
        
        fetch(`/alumni/check-angkatan?angkatan=${encodeURIComponent(angkatan)}`, {
            headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
        })
        .then(res => res.json())
        .then(data => {
            if (data.hasData) { showDownloadButton(angkatan); }
            else { hideDownloadButton(); }
        })
        .catch(() => hideDownloadButton());
    }

    function showDownloadButton(angkatan) {
        if (!btnDownloadExcel) return;
        const textSpan = document.getElementById('btnDownloadExcelText');
        if (textSpan) textSpan.textContent = 'Unduh Data ' + angkatan;
        btnDownloadExcel.classList.add('show-excel');
    }

    function hideDownloadButton() {
        if (!btnDownloadExcel) return;
        btnDownloadExcel.classList.remove('show-excel');
    }

    

        function openAlumniModal(mode, id = null) {
        const alumniForm = document.getElementById('alumniForm');
        const titleEl = document.getElementById('alumniModalTitle');
        
        // Reset form
        alumniForm.reset();
        const allInputs = alumniForm.querySelectorAll('input:not([type="hidden"]), select, textarea');
        allInputs.forEach(input => input.disabled = false);
        
        const formAngkatanDisplay = document.getElementById('form_angkatan_display');
        if (formAngkatanDisplay) {
            formAngkatanDisplay.disabled = true;
            if (mode === 'add') {
                formAngkatanDisplay.innerHTML = '<option value="">- Otomatis -</option>';
            }
        }
        
        const toggleWaliCheck = document.getElementById('toggleWaliCheck');
        if (toggleWaliCheck) toggleWaliCheck.checked = false;
        
        const guardianFields = document.getElementById('guardianFields');
        if (guardianFields) guardianFields.classList.remove('active');
        
        const guardianToggleBox = document.getElementById('guardianToggleBox');
        if (guardianToggleBox) guardianToggleBox.style.display = 'flex';
        
        // Reset Foto
        document.getElementById('hapusFotoInput').value = '0';
        document.getElementById('fotoProfilInput').value = '';
        document.getElementById('photoPreviewCircle').innerHTML = '<i class="bi bi-plus-lg" id="photoPlaceholder" style="font-size: 36px; color: #94a3b8;"></i>';
        document.getElementById('photoUploadTrigger').classList.remove('has-photo');
        const textUpload = document.getElementById('photoUploadText');
        if (textUpload) textUpload.style.display = (mode === 'view') ? 'none' : 'block';

        // Setup UI for mode
        const btnSubmitEdit = document.getElementById('btnSubmitEdit');
        const btnSubmitAdd = document.getElementById('btnSubmitAdd');
        
        if (mode === 'add') {
            titleEl.textContent = 'Tambah Data Alumni';
            document.getElementById('modalFooterAdd').style.display = 'flex';
            document.getElementById('modalFooterEdit').style.display = 'none';
            document.getElementById('modalFooterView').style.display = 'none';
            
            alumniForm.action = "/alumni";
            document.getElementById('alumniFormMethod').value = 'POST';
            document.getElementById('alumniId').value = '';
            
            showModalUI();
        } else if (mode === 'edit' || mode === 'view') {
            titleEl.textContent = mode === 'edit' ? 'Edit Data Alumni' : 'Detail Data Alumni';
            document.getElementById('modalFooterAdd').style.display = 'none';
            document.getElementById('modalFooterEdit').style.display = mode === 'edit' ? 'flex' : 'none';
            document.getElementById('modalFooterView').style.display = mode === 'view' ? 'flex' : 'none';
            
            alumniForm.action = `/alumni/${id}`;
            document.getElementById('alumniFormMethod').value = 'PUT';
            document.getElementById('alumniId').value = id;

            // Fetch data
            fetch(`/alumni/${id}`, {
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(res => res.json())
            .then(res => {
                if (res.success) {
                    populateForm(res.data, mode === 'view');
                    showModalUI();
                } else {
                    alert('Gagal mengambil data alumni.');
                }
            })
            .catch(err => {
                console.error(err);
                alert('Terjadi kesalahan jaringan saat mengambil data.');
            });
        }
    }

    function populateForm(data, isViewMode) {
        // Map all scalar fields
        const fieldMap = {
            'nama': 'form_nama',
            'nis_lokal': 'form_nis_lokal',
            'nisn': 'form_nisn',
            'jenis_kelamin': 'form_jenis_kelamin',
            'tempat_lahir': 'form_tempat_lahir',
            'tanggal_lahir': 'form_tanggal_lahir',
            'alamat': 'form_alamat',
            'agama': 'form_agama',
            'status_keluarga': 'form_status_keluarga',
            'anak_ke': 'form_anak_ke',
            'tingkat_awal': 'form_tingkat_awal',
            'angkatan': 'form_angkatan',
            'sekolah_asal': 'form_sekolah_asal',
            'tanggal_terima': 'form_tanggal_terima',
            'nama_ayah': 'form_nama_ayah',
            'pekerjaan_ayah': 'form_pekerjaan_ayah',
            'nama_ibu': 'form_nama_ibu',
            'pekerjaan_ibu': 'form_pekerjaan_ibu',
            'alamat_orang_tua': 'form_alamat_orang_tua',
            'nama_wali': 'form_nama_wali',
            'pekerjaan_wali': 'form_pekerjaan_wali',
            'alamat_wali': 'form_alamat_wali',
        };

        for (const [dataKey, elId] of Object.entries(fieldMap)) {
            const el = document.getElementById(elId);
            if (!el) continue;
            const val = data[dataKey];
            if (val === null || val === undefined) {
                el.value = '';
                continue;
            }
            // Date fields: strip time portion
            if (dataKey === 'tanggal_lahir' || dataKey === 'tanggal_terima') {
                el.value = val ? String(val).split('T')[0] : '';
            } else {
                el.value = val;
            }
        }

        // Populate angkatan display dropdown
        const angkatanDisplay = document.getElementById('form_angkatan_display');
        const angkatanVal = data.angkatan;
        if (angkatanDisplay) {
            if (angkatanVal) {
                angkatanDisplay.innerHTML = `<option value="${angkatanVal}" selected>${angkatanVal}</option>`;
            } else {
                angkatanDisplay.innerHTML = '<option value="">- Otomatis -</option>';
            }
            angkatanDisplay.disabled = true;
        }
        
        // Show wali fields if any wali data exists
        if (data.nama_wali || data.pekerjaan_wali || data.alamat_wali) {
            document.getElementById('toggleWaliCheck').checked = true;
            document.getElementById('guardianFields').classList.add('active');
        }
        
        // Photo
        const textUpload = document.getElementById('photoUploadText');
        if (data.foto_profil) {
            document.getElementById('photoPreviewCircle').innerHTML = 
                `<img src="/storage/${data.foto_profil}" 
                alt="Foto Profil" 
                style="width:100%;height:100%;object-fit:cover;border-radius:12px;">`;
            if(!isViewMode) {
                document.getElementById('photoUploadTrigger').classList.add('has-photo'); 
                if (textUpload) textUpload.style.display = 'none';
            } else {
                document.getElementById('photoUploadTrigger').classList.remove('has-photo');
                if (textUpload) textUpload.style.display = 'none';
            }
        } else {
            // Reset foto ke icon upload awal
            document.getElementById('photoPreviewCircle').innerHTML = 
                `<i class="bi bi-plus-lg" id="photoPlaceholder" style="font-size: 36px; color: #94a3b8;"></i>`;
            document.getElementById('photoUploadTrigger').classList.remove('has-photo');
            if (textUpload) textUpload.style.display = isViewMode ? 'none' : 'block';
        }
        
        // View mode: disable all inputs
        if (isViewMode) {
            const inputs = document.getElementById('alumniForm').querySelectorAll('input:not([type="hidden"]), select, textarea');
            inputs.forEach(input => input.disabled = true);
            // Hide guardian toggle, keep fields visible if has data
            if(document.getElementById('toggleWaliCheck').checked) {
                document.getElementById('guardianToggleBox').style.display = 'none';
                const waliInputs = document.getElementById('guardianFields').querySelectorAll('input, select, textarea');
                waliInputs.forEach(i => i.disabled = true);
            }
        }
    }

    const modalBackdrop = document.getElementById('alumniModal');

        function calcAngkatan() {
        const tgl = document.getElementById('form_tanggal_terima').value;
        const tingkat = document.getElementById('form_tingkat_awal').value;
        const display = document.getElementById('form_angkatan_display');
        const input = document.getElementById('form_angkatan');

        if (tgl && tingkat) {
            const d = new Date(tgl);
            let year = d.getFullYear();
            if (tingkat === 'X') year += 3;
            else if (tingkat === 'XI') year += 2;
            else if (tingkat === 'XII') year += 1;
            
            input.value = year;
            display.innerHTML = `<option value="${year}" selected>${year}</option>`;
        } else {
            input.value = '';
            display.innerHTML = '<option value="">- Otomatis -</option>';
        }
    }

    function showModalUI() {
        modalBackdrop.style.display = 'flex';
        requestAnimationFrame(() => {
            modalBackdrop.classList.add('active');
        });
    }

    function closeAlumniModal() {
        modalBackdrop.classList.remove('active');
        modalBackdrop.classList.add('closing');
        setTimeout(() => {
            modalBackdrop.style.display = 'none';
            modalBackdrop.classList.remove('closing');
        }, 250);
    }
    
    // Close on outside click (Disabled per request)
    // modalBackdrop.addEventListener('click', function(e) {
    //     if (e.target === this) closeAlumniModal();
    // });

    // Handle Photo Upload Preview
    document.getElementById('photoUploadTrigger').addEventListener('click', function() {
        if(document.getElementById('alumniModalTitle').textContent === 'Detail Data Alumni') return;
        document.getElementById('fotoProfilInput').click();
    });

    document.getElementById('fotoProfilInput').addEventListener('change', function(e) {
        if (this.files && this.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('photoPreviewCircle').innerHTML = `<img src="${e.target.result}" alt="Foto Profil" style="width:100%; height:100%; object-fit:cover; border-radius:12px;">`;
                const text = document.getElementById('photoUploadText');
                
                if(text) text.style.display = 'none';
                document.getElementById('photoUploadTrigger').classList.add('has-photo');
            }
            reader.readAsDataURL(this.files[0]);
        }
    });

    // Handle Wali Toggle
    document.getElementById('toggleWaliCheck').addEventListener('change', function() {
        const fields = document.getElementById('guardianFields');
        if (this.checked) {
            fields.classList.add('active');
        } else {
            fields.classList.remove('active');
            document.getElementById('form_nama_wali').value = '';
            document.getElementById('form_pekerjaan_wali').value = '';
            document.getElementById('form_alamat_wali').value = '';
        }
    });

    // Handle Form Submit via AJAX
    document.getElementById('alumniForm').addEventListener('submit', function(e) {
        e.preventDefault();
        console.log('FORM SUBMIT TERPANGGIL');
        const method = document.getElementById('alumniFormMethod').value;
        const id = document.getElementById('alumniId').value;
        console.log('Method:', method, 'ID:', id);
        let url = '/alumni';
        
        const formData = new FormData(this);
        
        if (method === 'PUT') {
            url = `/alumni/${id}`;
            formData.append('_method', 'PUT');
        }
        
        const btnSubmit = method === 'POST' ? document.getElementById('btnSubmitAdd') : document.getElementById('btnSubmitEdit');
        const originalText = btnSubmit.innerHTML;
        btnSubmit.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Menyimpan...';
        btnSubmit.disabled = true;

        fetch(url, {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            },
            body: formData
        })
        .then(async res => {
            if (!res.ok) {
                const data = await res.json();
                if (res.status === 422) {
                    alert('Mohon periksa kembali input Anda.\n' + Object.values(data.errors).map(e => '- ' + e).join('\n'));
                } else {
                    alert('Terjadi kesalahan sistem.');
                }
                throw new Error('Validation failed');
            }
            return res.json();
        })
        .then(data => {
            if (data.success) {
                window.location.reload();
            }
        })
        .catch(err => {
            console.error(err);
        })
        .finally(() => {
            btnSubmit.innerHTML = originalText;
            btnSubmit.disabled = false;
        });
    });

    document.addEventListener('DOMContentLoaded', function() {
        // Adjust card-info-row vertical alignment
        document.querySelectorAll('.alumni-card').forEach(card => {
            const nameEl = card.querySelector('.cz2-name');
            const infoRow = card.querySelector('.card-info-row');
            if (nameEl && infoRow) {
                const nameHeight = nameEl.getBoundingClientRect().height;
                infoRow.style.marginTop = (nameHeight + 4) + 'px';
            }
        });

        // --- Pass server-side vars to JS ---
        const IS_ADMIN = {{ Auth::user()->isAdmin() ? 'true' : 'false' }};
        const IS_SUPER_ADMIN = {{ Auth::guard('web')->check() && Auth::user()->isSuperAdmin() ? 'true' : 'false' }};
        const IS_ALUMNI = {{ Auth::guard('alumni')->check() ? 'true' : 'false' }};
        const AUTH_ALUMNI_ID = {{ Auth::guard('alumni')->check() ? Auth::guard('alumni')->id() : 'null' }};

        // --- Avatar colour (mirrors PHP avatarColor() helper) ---
        function avatarColorJs(name) {
            let hash = 0;
            for (let i = 0; i < name.length; i++) {
                hash = name.charCodeAt(i) + ((hash << 5) - hash);
            }
            const h = Math.abs(hash) % 360;
            return `hsl(${h}, 55%, 52%)`;
        }

        // --- Highlight query in text ---
        function hl(text, q) {
            if (!q || !text) return text ?? '-';
            const esc = q.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
            return String(text).replace(new RegExp(`(${esc})`, 'gi'),
                                        '<span class="ls-highlight">$1</span>');
        }
        function safe(val) { return val ?? '-'; }
        function fmtDate(val) {
            if (!val) return '-';
            const d = new Date(val);
            return isNaN(d) ? val : d.toLocaleDateString('id-ID', {day:'2-digit',month:'2-digit',year:'numeric'});
        }

        // --- Build desktop <tr> ---
        function buildRow(a, idx, q) {
            const initial   = (a.nama ?? '').charAt(0).toUpperCase();
            const avatarInner = a.foto_profil
                ? `<img src="/storage/${a.foto_profil}" alt="${a.nama}"
                        style="width:100%;height:100%;object-fit:cover;border-radius:50%;">`
                : initial;
            const color = avatarColorJs(a.nama ?? '');

            const adminBtns = (IS_ADMIN || (IS_ALUMNI && AUTH_ALUMNI_ID == a.id)) ? `
                <button onclick="openAlumniModal('edit',${a.id})" class="btn-aksi edit">
                    <i class="bi bi-pencil-fill"></i> Edit
                </button>
                ${IS_ADMIN ? `<button class="btn-aksi hapus"
                        onclick="openDeleteModal(${a.id},'${(a.nama ?? '').replace(/'/g,"\\'")}')">
                    <i class="bi bi-trash3-fill"></i> Hapus
                </button>` : ''}` : '';

            return `<tr id="row-${a.id}" style="animation-delay:${idx*30}ms">
                <td style="font-weight:600;color:#888;">${idx + 1}</td>
                <td>${safe(a.nis_lokal)}</td>
                <td>${safe(a.nisn)}</td>
                <td>${safe(a.angkatan)}</td>
                <td>
                    <div class="td-nama-cell">
                        <span class="alumni-avatar"
                              style="background:${color};overflow:hidden;padding:0;">
                            ${avatarInner}
                        </span>
                        ${safe(a.nama)}
                    </div>
                </td>
                <td>${safe(a.jenis_kelamin)}</td>
                <td>${safe(a.tempat_lahir)}</td>
                <td>${fmtDate(a.tanggal_lahir)}</td>
                <td>${a.password ? '********' : '-'}</td>
                <td>${safe(a.alamat)}</td>
                <td>${safe(a.agama)}</td>
                <td>${safe(a.status_keluarga)}</td>
                <td>${safe(a.anak_ke)}</td>
                <td>${safe(a.sekolah_asal)}</td>
                <td>${fmtDate(a.tanggal_terima)}</td>
                <td>${safe(a.tingkat_awal)}</td>
                <td>${safe(a.nama_ayah)}</td>
                <td>${safe(a.nama_ibu)}</td>
                <td>${safe(a.pekerjaan_ayah)}</td>
                <td>${safe(a.pekerjaan_ibu)}</td>
                <td>${safe(a.alamat_orang_tua)}</td>
                <td>${safe(a.nama_wali)}</td>
                <td>${safe(a.pekerjaan_wali)}</td>
                <td>${safe(a.alamat_wali)}</td>
                <td class="td-sticky-right">
                    <div class="aksi-group">
                        <button onclick="openAlumniModal('view',${a.id})" class="btn-aksi lihat">
                            <i class="bi bi-eye-fill"></i> Lihat
                        </button>
                        ${adminBtns}
                    </div>
                </td>
            </tr>`;
        }

        // --- Build mobile card ---
        function buildCard(a, idx, q) {
            const avatarInner = a.foto_profil
                ? `<img src="/storage/${a.foto_profil}" alt="${a.nama}" style="width:100%;height:100%;object-fit:cover;border-radius:50%;">`
                : '<i class="bi bi-person-fill" style="font-size: 36px; color: #888;"></i>';

            const adminItems = (IS_ADMIN || (IS_ALUMNI && AUTH_ALUMNI_ID == a.id)) ? `
                        <button onclick="openAlumniModal('edit', ${a.id})" class="btn-card-action edit" style="background:#ffc107; color:white; border:none;">
                            <i class="bi bi-pencil-fill"></i> Edit
                        </button>
                        ${IS_ADMIN ? `<button class="btn-card-action hapus" onclick="openDeleteModal(${a.id}, '${(a.nama ?? '').replace(/'/g, "\\'")}')" data-nama="${safe(a.nama)}" style="background:#B71C1C; color:white; border:none;">
                            <i class="bi bi-trash3-fill"></i> Hapus
                        </button>` : ''}` : '';

            const tanggalLahir = a.tanggal_lahir ? new Date(a.tanggal_lahir).toLocaleDateString('id-ID', {day:'2-digit', month:'long', year:'numeric'}) : '-';

            return `<div class="alumni-card" id="card-${a.id}" style="animation-delay:${idx*30}ms;">
                    <div class="card-top-row">
                        <div class="card-avatar-new">
                            ${avatarInner}
                        </div>
                        <div class="card-zone-2">
                            <div class="cz2-name">${safe(a.nama)}</div>
                            <div class="cz2-nisn">NISN : ${safe(a.nisn)}</div>
                            <div class="cz2-angkatan">Angkatan : ${safe(a.angkatan)}</div>
                        </div>
                    </div>
                    <div class="card-info-row">
                        <div>
                            Jenis Kelamin : ${safe(a.jenis_kelamin)}<br>
                            Agama : ${safe(a.agama)}
                        </div>
                        <div  title="${safe(a.tempat_lahir)}, ${tanggalLahir}">
                            TTL : ${safe(a.tempat_lahir)}, ${tanggalLahir}
                        </div>
                    </div>
                    <div class="card-zone-4">
                        <button onclick="openAlumniModal('view', ${a.id})" class="btn-card-action lihat" style="background:#28a745; color:white; border:none;">
                            <i class="bi bi-eye-fill"></i> Lihat
                        </button>
                        ${adminItems}
                    </div>
                </div>`;
        }

        // --- DOM targets ---
        const tbody      = document.getElementById('alumniTableBody');
        const mobileList = document.getElementById('mobileCards');

        // Store original server-rendered HTML so we can restore it
        const origTbody  = tbody      ? tbody.innerHTML      : '';
        const origCards  = mobileList ? mobileList.innerHTML : '';

        // ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ Core update function ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬
        function applyResults(data, q) {
            if (!mobileList) return;
            
            let badge = document.getElementById('totalDataBadge');
            if(badge) badge.textContent = data.length;

            if (data.length === 0) {
                mobileList.innerHTML = `<div class="ls-no-result" style="text-align:center;padding:40px;color:#888;">
                    <i class="bi bi-search" style="font-size:32px;display:block;margin-bottom:8px;"></i>
                    Tidak ada alumni ditemukan untuk "<strong>${q}</strong>".
                </div>`;
                return;
            }

            mobileList.innerHTML = data.map((a, i) => buildCard(a, i, q)).join('');
        }

        function restoreOriginal() {
            let badge = document.getElementById('totalDataBadge');
            if(badge) badge.textContent = '{{ $alumnis instanceof \Illuminate\Pagination\LengthAwarePaginator ? $alumnis->total() : $alumnis->count() }}';
            if (mobileList) mobileList.innerHTML = origCards;
        }

        // ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ Debounce util ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬
        let debounceTimer = null;

        function onSearchInput(val, formEl) {
            clearTimeout(debounceTimer);

            if (val === '') {
                // Jika URL saat ini ada ?search=..., berarti halaman dimuat dengan filter aktif.
                // Harus submit form agar server mengembalikan semua data (tanpa param search).
                const urlHasSearch = new URLSearchParams(window.location.search).has('search');
                if (urlHasSearch) {
                    // Kosongkan input search sebelum submit agar tidak dikirim sebagai param
                    const searchInputs = formEl.querySelectorAll('input[name="search"]');
                    searchInputs.forEach(el => el.disabled = true);
                    formEl.submit();
                } else {
                    // Halaman sudah menampilkan semua data, cukup kembalikan snapshot
                    restoreOriginal();
                }
                return;
            }

            if (val.length < 2) return;   // wait for at least 2 chars

            debounceTimer = setTimeout(() => {
                fetch(`/alumni/live-search?q=${encodeURIComponent(val)}`, {
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                })
                .then(r => r.json())
                .then(data => applyResults(data, val))
                .catch(err => console.error('Live search error', err));
            }, 300);
        }

        // ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ Wire inputs (desktop + mobile share same handler) ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬
        const inputDesktop = document.getElementById('searchInput');
        const inputMobile  = document.getElementById('searchInputMobile');
        const formDesktop  = document.getElementById('searchForm');
        const formMobile   = document.getElementById('searchFormMobile');

        if (inputDesktop) {
            inputDesktop.addEventListener('input', function() {
                // keep mobile input in sync
                if (inputMobile) inputMobile.value = this.value;
                onSearchInput(this.value.trim(), formDesktop);
            });
        }

        if (inputMobile) {
            inputMobile.addEventListener('input', function() {
                // keep desktop input in sync
                if (inputDesktop) inputDesktop.value = this.value;
                onSearchInput(this.value.trim(), formMobile);
            });
        }
    });
</script>

    
            <!-- FAB Button -->
            @if(Auth::guard('web')->check() && Auth::user()->isAdmin())
            <button onclick="openAlumniModal('add')" class="fab-btn" title="Tambah Alumni" style="position: fixed; bottom: 30px; right: 30px; width: 60px; height: 60px; border-radius: 50%; background: #091e99; color: #fff; border: none; font-size: 24px; box-shadow: 0 4px 15px rgba(9, 30, 153, 0.4); z-index: 1000; display: flex; align-items: center; justify-content: center; cursor: pointer; transition: transform 0.2s;">
                <i class="bi bi-plus-lg"></i>
            </button>
            @endif

<!-- Modal Preview Excel -->
<div class="preview-modal-backdrop" id="previewModalBackdrop">
    <div class="preview-modal-container" style="width:90%; max-width: 1200px; max-height: 90vh; display:flex; flex-direction:column; background:#fff; border-radius:12px; overflow:hidden; box-shadow: 0 10px 40px rgba(0,0,0,0.2);">
        <div class="preview-modal-header" style="padding:24px; border-bottom:1px solid #ddd; display:flex; justify-content:center; align-items:center; background: linear-gradient(135deg, #091e99 0%, #b71c1c 100%);">
            <h5 id="previewModalTitle" style="margin:0; font-weight:750; font-size: 20px; color:#fff; text-align:center;">Data Alumni</h5>
        </div>
        
        <div class="preview-modal-body" style="padding:20px; overflow:auto; flex:1; position:relative; background:#fff;">
            <div id="previewLoading" style="text-align:center; padding:50px;">
                <div class="spinner-border text-danger" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <div style="margin-top:10px; font-weight:500; color:#666;">Menyiapkan preview data...</div>
            </div>
            
            <div id="previewEmpty" style="display:none; text-align:center; padding:50px; color:#666; font-weight:500;">
                Tidak ada data untuk ditampilkan.
            </div>

            <table id="previewTable" style="display:none; width:100%; border-collapse:collapse; white-space:nowrap; border:1px solid #6B7280;">
                <thead>
                    <tr id="previewThead" style="background-color:#E5E7EB; height:30px;">
                    </tr>
                </thead>
                <tbody id="previewTbody">
                </tbody>
            </table>
        </div>

        <div class="preview-modal-footer" style="padding:24px; border-top:1px solid #ddd; display:flex; justify-content:center; align-items:center; gap:12px; background:#f8fafc;">
            <button type="button" class="btn-modal-action btn-secondary-action" onclick="closePreviewModal()">
                Batal
            </button>
            <button type="button" class="btn-modal-action btn-primary-action" id="btnDownloadConfirm">
                <i class="bi bi-download"></i> Download
            </button>
        </div>
    </div>
</div>

<style>
    
    

    #previewTable th, #previewTable td {
        border: 1px solid #000;
        padding: 4px 8px;
        font-family: Calibri, sans-serif;
        font-size: 11pt;
        color: #000;
    }
    #previewTable th {
        font-weight: bold;
        text-align: center;
        vertical-align: middle;
    }
    .center-col { text-align: center; }

    </style>

<script>
    let currentPreviewAngkatan = null;

    function openPreviewModal(angkatan) {
    if (!angkatan) {
        alert('Pilih angkatan terlebih dahulu');
        return;
    }
    
    currentPreviewAngkatan = angkatan;
    
    const backdrop = document.getElementById('previewModalBackdrop');
    const loading = document.getElementById('previewLoading');
    const table = document.getElementById('previewTable');
    const empty = document.getElementById('previewEmpty');
    const confirmBtn = document.getElementById('btnDownloadConfirm');
    const titleEl = document.getElementById('previewModalTitle');
    
    // Tampilkan modal
    backdrop.classList.add('open');
    loading.style.display = 'block';
    table.style.display = 'none';
    empty.style.display = 'none';
    confirmBtn.disabled = true;

        var xhr = new XMLHttpRequest();
    xhr.open('GET', '/alumni/export-preview?angkatan=' + encodeURIComponent(angkatan), true);
    xhr.setRequestHeader('Accept', 'application/json');
    xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');

    xhr.onload = function() {
        loading.style.display = 'none';
        
        if (xhr.status !== 200) {
            empty.innerText = 'Error: ' + xhr.status;
            empty.style.display = 'block';
            return;
        }
        
        var data = JSON.parse(xhr.responseText);
        
        if (!data.data || data.data.length === 0) {
            empty.innerText = 'Tidak ada data alumni untuk angkatan ' + angkatan;
            empty.style.display = 'block';
            return;
        }

        titleEl.innerText = data.title || 'Data Alumni ' + angkatan;
        
        var theadHtml = '';
        data.headings.forEach(function(h) {
            theadHtml += '<th style="padding:6px 10px; border:1px solid #6B7280; white-space:nowrap;">' + h + '</th>';
        });
        document.getElementById('previewThead').innerHTML = theadHtml;
        
        var tbodyHtml = '';
        data.data.forEach(function(row) {
            tbodyHtml += '<tr>';
            row.forEach(function(cell) {
                tbodyHtml += '<td style="padding:5px 10px; border:1px solid #ddd;">' + (cell !== null && cell !== undefined ? cell : '') + '</td>';
            });
            tbodyHtml += '</tr>';
        });
        document.getElementById('previewTbody').innerHTML = tbodyHtml;
        
        table.style.display = 'table';
        confirmBtn.disabled = false;
    };

    xhr.onerror = function() {
        loading.style.display = 'none';
        empty.innerText = 'Terjadi kesalahan jaringan.';
        empty.style.display = 'block';
    };

    xhr.send();
}

    function closePreviewModal() {
        document.getElementById('previewModalBackdrop').classList.remove('open');
    }

    function hapusFotoProfil() {
        document.getElementById('photoPreviewCircle').innerHTML = '<i class="bi bi-person-fill" style="font-size:2.5rem; color:#94a3b8;"></i>';
        document.getElementById('fotoProfilInput').value = '';
        if(document.getElementById('hapusFotoInput')) {
            document.getElementById('hapusFotoInput').value = '1';
        }
        document.getElementById('photoUploadTrigger').classList.remove('has-photo');
        const text = document.getElementById('photoUploadText');
        if (text) text.style.display = 'block';
    }

    document.getElementById('btnDownloadConfirm').addEventListener('click', function() {
        if(currentPreviewAngkatan) {
            window.location.href = `/alumni/export-excel?angkatan=${currentPreviewAngkatan}`;
            closePreviewModal();
        }
    });
    
    // Touch Logic for mobile photo overlay
    const photoSquare = document.getElementById('photoUploadTrigger');
    if (photoSquare) {
        photoSquare.addEventListener('click', function(e) {
            if (window.matchMedia('(hover: none)').matches && this.classList.contains('has-photo')) {
                // If it's a tap on mobile and has photo, don't trigger file input yet if it's not tapped
                if (!this.classList.contains('tapped')) {
                    e.preventDefault();
                    e.stopPropagation();
                    this.classList.add('tapped');
                }
            }
        });
        
        document.addEventListener('click', function(e) {
            if (photoSquare && !photoSquare.contains(e.target)) {
                photoSquare.classList.remove('tapped');
            }
        });
    }
</script>

    </body>
</html>
