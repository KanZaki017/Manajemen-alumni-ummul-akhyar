<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Data Alumni - Sistem Informasi Manajemen Alumni</title>
    <meta name="description" content="Halaman data alumni Sistem Informasi Manajemen Alumni SIMA Ummul Akhyar">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        /* ===== RESET & BASE ===== */
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        html, body { height: 100%; overflow: hidden; font-family: 'Plus Jakarta Sans', sans-serif; font-size: 14px; }

        /* ===== CSS VARIABLES ===== */
        :root {
            --main-bg: #C8E1F1;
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
            overflow: hidden;
            /* Page transition fade-in */
            animation: fadeIn 350ms ease both;
            min-width: 0;
            transition: margin-left var(--transition-sidebar);
        }

        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }

        /* ===== CONTENT AREA ===== */
        .content-area {
            flex: 1;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            padding: 18px 20px 16px;
            gap: 14px;
        }

        /* ===== TABLE WRAPPER ===== */
        .table-outer {
            flex: 1;
            display: flex;
            flex-direction: column;
            background: #fff;
            border-radius: 10px;
            /* FIX: use 'clip' not 'hidden' so sticky works but dropdowns from filter-bar (above) still show */
            overflow: hidden;
            min-height: 0;
            box-shadow: 0 2px 12px rgba(0,0,0,0.08);
            position: relative;
            z-index: 1; /* lower than filter-bar */
            animation: filterFadeIn 300ms ease 300ms both;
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
            animation: filterFadeIn 300ms ease 320ms both;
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
            background: #fff;
            border-top: 1px solid #ebebeb;
            padding: 10px 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            gap: 8px;
            flex-wrap: wrap;
        }

        .pagination-bar .page-item {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            border: 1.5px solid #222;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            font-weight: 600;
            color: #222;
            cursor: pointer;
            text-decoration: none;
            transition: background 0.15s, color 0.15s;
        }

        .pagination-bar .page-item:hover,
        .pagination-bar .page-item.active {
            background: #1A2980;
            color: #fff;
            border-color: #1A2980;
        }

        .pagination-bar .page-arrow {
            background: transparent;
            border: 1.5px solid #888;
            color: #666;
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            text-decoration: none;
            transition: background 0.15s;
        }

        .pagination-bar .page-arrow:hover { background: #eee; }
        .pagination-bar .page-arrow.disabled { opacity: 0.4; pointer-events: none; }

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
            background: #C8E1F1;
            border-radius: 16px;
            width: 100%;
            max-width: 480px;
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
            transform: scale(1);
            opacity: 1;
        }

        .alumni-modal-backdrop.closing .alumni-modal-container {
            transform: scale(0.95);
            opacity: 0;
        }

        .alumni-modal-header {
            background: #EBF7FE;
            padding: 16px 20px;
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
            color: #03105B;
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
            background: #f0f0f0;
        }

        .alumni-modal-title {
            flex: 1;
            text-align: center;
            font-weight: 700;
            font-size: 16px;
            color: #03105B;
            margin-right: 0;
        }

        .alumni-modal-body {
            padding: 20px;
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

        /* Photo Upload */
        .photo-upload-section {
            display: flex;
            flex-direction: column;
            align-items: center;
            margin-bottom: 8px;
        }

        .photo-circle-wrap {
            position: relative;
            cursor: pointer;
            transition: transform 0.15s;
        }

        .photo-circle-wrap:hover {
            transform: scale(1.05);
        }

        .photo-circle-wrap:hover .photo-badge {
            transform: scale(1.1);
        }

        .photo-circle {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: #f5f5f5;
            border: 3px solid #7D5BA6;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            color: #aaa;
            font-size: 32px;
        }
        
        .photo-circle img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .photo-badge {
            position: absolute;
            bottom: 0;
            right: 0;
            background: #03105B;
            color: #fff;
            width: 24px;
            height: 24px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            border: 2px solid #C8E1F1;
            transition: transform 0.15s;
        }

        .photo-upload-text {
            font-size: 11px;
            color: #666;
            margin-top: 8px;
        }

        /* Form Cards */
        .form-section-card {
            background: #fff;
            border: 1px solid #1A2980;
            border-radius: 12px;
            padding: 16px;
        }

        .form-section-header {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #03105B;
            font-weight: 600;
            font-size: 14px;
            margin-bottom: 14px;
        }
        
        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }
        
        .full-width {
            grid-column: 1 / -1;
        }

        .form-group label {
            display: block;
            font-size: 12px;
            color: #444;
            margin-bottom: 4px;
            font-weight: 500;
        }

        .form-control {
            width: 100%;
            padding: 8px 12px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 13px;
            font-family: inherit;
            transition: border-color 0.15s, box-shadow 0.15s;
        }

        .form-control:focus {
            outline: none;
            border-color: #03105B;
            box-shadow: 0 0 0 3px rgba(3, 16, 91, 0.1);
        }
        
        .form-control:disabled, .form-control[readonly] {
            background: #f8f9fa;
            cursor: default;
        }

        /* Toggle Guardian */
        .guardian-toggle {
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: #f0f3ff;
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 12px;
            cursor: pointer;
        }

        .guardian-toggle-text {
            font-size: 13px;
            font-weight: 600;
            color: #03105B;
        }
        
        /* Switch */
        .switch {
            position: relative;
            display: inline-block;
            width: 40px;
            height: 22px;
        }
        .switch input { opacity: 0; width: 0; height: 0; }
        .slider {
            position: absolute;
            cursor: pointer;
            top: 0; left: 0; right: 0; bottom: 0;
            background-color: #ccc;
            transition: .3s;
            border-radius: 22px;
        }
        .slider:before {
            position: absolute;
            content: "";
            height: 16px;
            width: 16px;
            left: 3px;
            bottom: 3px;
            background-color: white;
            transition: .3s;
            border-radius: 50%;
        }
        input:checked + .slider { background-color: #03105B; }
        input:checked + .slider:before { transform: translateX(18px); }

        .guardian-fields {
            display: none;
        }
        
        .guardian-fields.active {
            display: grid;
            animation: slideDownFade 0.3s ease;
        }
        
        @keyframes slideDownFade {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .alumni-modal-footer {
            background: #fff;
            padding: 16px 20px;
            border-top: 1px solid #eee;
            position: sticky;
            bottom: 0;
            z-index: 10;
            display: flex;
            gap: 12px;
        }

        .btn-modal-action {
            flex: 1;
            padding: 10px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 14px;
            cursor: pointer;
            transition: filter 0.2s ease-in-out;
            font-family: inherit;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            border: none;
        }

        .btn-modal-action:hover {
            filter: brightness(0.9);
        }

        .btn-primary-action {
            background: #03105B;
            color: #fff;
        }

        .btn-secondary-action {
            background: #fff;
            border: 1px solid #ccc;
            color: #666;
        }

        .btn-outline-primary {
            background: #fff;
            border: 1px solid #03105B;
            color: #03105B;
        }
        
        /* Mobile adjustments for Alumni Form Modal */
        @media (max-width: 768px) {
            .alumni-modal-container {
                max-width: 100%;
                height: 90vh;
                max-height: 90vh;
                border-radius: 16px 16px 0 0;
                transform: translateY(100%);
                position: absolute;
                bottom: 0;
                box-shadow: 0 -4px 20px rgba(0,0,0,0.1);
            }
            
            .alumni-modal-backdrop.active .alumni-modal-container {
                transform: translateY(0);
            }
            
            .alumni-modal-backdrop.closing .alumni-modal-container {
                transform: translateY(100%);
            }
            
            .mobile-drag-handle {
                width: 40px;
                height: 4px;
                background: #ccc;
                border-radius: 4px;
                margin: 0 auto 8px;
                display: block;
            }
            
            .alumni-modal-header {
                flex-direction: column;
                align-items: center;
                padding-top: 12px;
            }
            
            .alumni-modal-title {
                margin-right: 0;
                margin-top: 4px;
            }
            
            .form-grid {
                grid-template-columns: 1fr;
            }
            
            .photo-circle {
                width: 70px;
                height: 70px;
                font-size: 28px;
            }
        }

        /* ===== MOBILE CARD VIEW ===== */
        .fab-btn {
            display: none;
            position: fixed;
            bottom: 24px;
            right: 24px;
            width: 56px;
            height: 56px;
            border-radius: 50%;
            background: #7D5BA6;
            color: #fff;
            border: none;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            box-shadow: 0 4px 14px rgba(3, 16, 91, 0.35);
            z-index: 1000;
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .fab-btn:active {
            transform: scale(0.95);
        }

        .card-list-container { display: flex; flex-direction: column; gap: 12px; overflow-y: auto; padding-bottom: 80px; flex: 1; }

        .alumni-card {
            background: #fff;
            border-radius: 12px;
            padding: 14px 16px;
            display: flex;
            align-items: center;
            gap: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.07);
            position: relative;
            animation: rowFadeIn 0.3s ease both;
        }

        .card-avatar {
            width: 46px;
            height: 46px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            font-weight: 700;
            color: #fff;
            flex-shrink: 0;
        }

        /* ===== EXCEL DOWNLOAD BUTTON ===== */
        .btn-download-excel {
            display: none;
            align-items: center;
            gap: 8px;
            background: #fff;
            border: 1px solid #28a745;
            color: #28a745;
            padding: 8px 16px;
            border-radius: 8px;
            font-size: 13.5px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            transition: background 0.15s, transform 0.2s ease-in-out;
            transform: scale(0.95);
            opacity: 0;
            white-space: nowrap;
        }

        .btn-download-excel.show-excel {
            display: inline-flex;
            align-self: center;
            animation: popIn 0.2s forwards ease-out;
        }

        @keyframes popIn {
            0% { transform: scale(0.95); opacity: 0; }
            100% { transform: scale(1); opacity: 1; }
        }

        .btn-download-excel:hover:not(:disabled) {
            background: #eafbf0;
            color: #218838;
        }

        .btn-download-excel:disabled {
            opacity: 0.7;
            cursor: not-allowed;
            background: #f8f9fa;
            border-color: #ccc;
            color: #6c757d;
        }

        .card-info { flex: 1; min-width: 0; }
        .card-name { font-weight: 700; font-size: 14.5px; color: #1a1a1a; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .card-meta { font-size: 12px; color: #777; margin-top: 2px; }
        .card-gender { font-size: 12px; color: #555; margin-top: 2px; }

        .card-kebab {
            background: transparent;
            border: none;
            cursor: pointer;
            font-size: 18px;
            color: #888;
            padding: 4px 6px;
            align-self: flex-start;
            flex-shrink: 0;
        }

        /* Kebab dropdown */
        .kebab-menu {
            position: absolute;
            top: 40px;
            right: 12px;
            background: #fff;
            border: 1px solid #e0e0e0;
            border-radius: 10px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.12);
            z-index: 500;
            overflow: hidden;
            display: none;
        }

        .kebab-menu.open { display: block; }

        .kebab-item {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 10px 18px;
            font-size: 13.5px;
            color: #222;
            cursor: pointer;
            border: none;
            background: transparent;
            width: 100%;
            font-family: inherit;
            transition: background 0.1s;
            text-decoration: none;
        }

        .kebab-item:hover { background: #f5f5f5; }
        .kebab-item.del { color: #E43134; }

        /* Scrollbar styling */
        .table-scroll-container::-webkit-scrollbar { width: 6px; height: 6px; }
        .table-scroll-container::-webkit-scrollbar-thumb { background: #ccc; border-radius: 4px; }
        .dropdown-menu-custom::-webkit-scrollbar { width: 4px; }
        .dropdown-menu-custom::-webkit-scrollbar-thumb { background: #ccc; border-radius: 4px; }

        /* ====================================================
           TABLET RESPONSIVE (769px - 1199px)
        ==================================================== */
        @media (min-width: 769px) and (max-width: 1199px) {

            /* Header: slightly smaller logo text */
            .header-logo-icon { width: 32px; height: 32px; font-size: 18px; }
            .header-logo-text { font-size: 10px; }
            .search-bar-wrap { max-width: 360px; }

            /* Filter: allow wrap if needed */
            .filter-left { flex-wrap: wrap; }

            /* Table: smaller font & padding on tablet */
            .data-table thead th {
                font-size: 11px;
                padding: 10px 10px;
            }

            .data-table tbody td {
                font-size: 12px;
                padding: 8px 10px;
            }

            /* Stagger faster on tablet (30ms) */
            /* Applied via JS */

            /* Ensure hover effects remain for mouse/trackpad */
            @media (hover: hover) and (pointer: fine) {
            .btn-filter:hover { transform: scale(1.03); filter: brightness(1.12); }
            .btn-tambah:hover { transform: scale(1.03); filter: brightness(1.12); }
            .btn-aksi:hover { filter: brightness(0.88); }
            }
        }

        /* ===== MOBILE RESPONSIVE (<= 768px) ===== */
        @media (max-width: 768px) {
                                    .filter-bar { overflow-x: auto; flex-wrap: nowrap; padding-bottom: 4px; }
            .filter-bar::-webkit-scrollbar { height: 4px; }
            .filter-bar::-webkit-scrollbar-thumb { background: #ccc; border-radius: 2px; }
            .filter-right .btn-tambah { display: none; }

            
            .pagination-bar { position: static; }

            /* FAB */
            .fab-btn { display: flex; }

                    }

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
                <div class="alumni-modal-title" id="alumniModalTitle">Tambah Data Alumni</div>
            </div>

            <div class="alumni-modal-body">
                <!-- Photo Upload -->
                <div class="photo-upload-section">
                    <div class="photo-circle-wrap" id="photoUploadTrigger">
                        <div class="photo-circle" id="photoPreviewCircle">
                            <i class="bi bi-person-fill" id="photoPlaceholder"></i>
                        </div>
                        <div class="photo-badge" id="photoBadge"><i class="bi bi-camera-fill"></i></div>
                        <input type="file" name="foto_profil" id="fotoProfilInput" style="display:none;" accept="image/jpeg,image/png,image/jpg">
                    </div>
                    <div class="photo-upload-text" id="photoUploadText">Ketuk untuk unggah foto</div>
                    <button type="button" id="btnHapusFoto" onclick="hapusFotoProfil()"
                        style="display:none; margin-top:6px; background:none; border:none;
                               color:#E43134; font-size:0.8rem; font-weight:600; cursor:pointer;">
                        <i class="bi bi-trash-fill"></i> Hapus Foto
                    </button>
                    <input type="hidden" name="hapus_foto" id="hapusFotoInput" value="0">
                </div>

                <!-- Section 1: Data Pribadi dan Kontak -->
                <div class="form-section-card card-section-1">
                    <div class="form-section-header">
                        <i class="bi bi-person-vcard"></i> Data Pribadi dan Kontak
                    </div>
                    <div class="form-grid">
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
                            <label>Jenis Kelamin</label>
                            <select name="jenis_kelamin" id="form_jenis_kelamin" class="form-control" required>
                                <option value="" disabled selected>Pilih...</option>
                                <option value="Laki-laki">Laki-laki</option>
                                <option value="Perempuan">Perempuan</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Tempat Lahir</label>
                            <input type="text" name="tempat_lahir" id="form_tempat_lahir" class="form-control">
                        </div>
                        <div class="form-group full-width">
                            <label>Tanggal Lahir</label>
                            <input type="date" name="tanggal_lahir" id="form_tanggal_lahir" class="form-control">
                        </div>
                        <div class="form-group full-width">
                            <label>Alamat Siswa</label>
                            <textarea name="alamat" id="form_alamat" class="form-control" rows="2"></textarea>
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
                        <!-- GANTI no_hp -> tingkat_awal (dropdown X/XI/XII) -->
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
                            <label>Angkatan</label>
                            <select id="form_angkatan_display" class="form-control" disabled style="background:#f3f4f6;cursor:not-allowed;color:#374151;font-weight:600;">
                                <option value="">- Otomatis -</option>
                            </select>
                            <input type="hidden" name="angkatan" id="form_angkatan">
                        </div>
                    </div>
                </div>

                <!-- Section 2: Data Sekolah Asal -->
                <div class="form-section-card card-section-2">
                    <div class="form-section-header">
                        <i class="bi bi-building"></i> Data Sekolah Asal
                    </div>
                    <div class="form-grid">
                        <div class="form-group full-width">
                            <label>Nama Sekolah Asal</label>
                            <input type="text" name="sekolah_asal" id="form_sekolah_asal" class="form-control">
                        </div>
                        <div class="form-group">
                            <label>Tanggal Diterima</label>
                            <input type="date" name="tanggal_terima" id="form_tanggal_terima" class="form-control" onchange="calcAngkatan()" oninput="calcAngkatan()">
                        </div>
                    </div>
                </div>

                <!-- Section 3: Data Orang Tua dan Wali -->
                <div class="form-section-card card-section-3">
                    <div class="form-section-header">
                        <i class="bi bi-people-fill"></i> Data Orang Tua dan Wali
                    </div>
                    <div class="form-grid">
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
                    </div>
                    
                    <div class="guardian-toggle" id="guardianToggleBox">
                        <div class="guardian-toggle-text">Tambahkan data wali</div>
                        <label class="switch">
                            <input type="checkbox" id="toggleWaliCheck">
                            <span class="slider"></span>
                        </label>
                    </div>
                    
                    <div class="guardian-fields form-grid" id="guardianFields">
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

            <div class="alumni-modal-footer" id="modalFooterAdd">
                <button type="button" class="btn-modal-action btn-secondary-action" onclick="closeAlumniModal()">
                    Tutup
                </button>
                <button type="submit" class="btn-modal-action btn-primary-action" id="btnSubmitAdd">
                    <i class="bi bi-floppy-fill"></i> Simpan Data Alumni
                </button>
            </div>
            
            <div class="alumni-modal-footer" id="modalFooterView" style="display:none;">
                <button type="button" class="btn-modal-action btn-outline-primary" onclick="closeAlumniModal()">
                    Tutup
                </button>
            </div>
            
            <div class="alumni-modal-footer" id="modalFooterEdit" style="display:none;">
                <button type="button" class="btn-modal-action btn-secondary-action" onclick="closeAlumniModal()">
                    Batal
                </button>
                <button type="submit" class="btn-modal-action btn-primary-action" id="btnSubmitEdit">
                    <i class="bi bi-floppy-fill"></i> Simpan Perubahan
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

        @include('layouts.partials.top-header', ['searchRoute' => 'alumni.index', 'searchPlaceholder' => 'Masukkan nama alumni'])

<!-- ===== CONTENT AREA ===== -->
        <div class="content-area">

            @php
                $slotRight = '';
                if(Auth::user()->isAdmin() && request('angkatan')) {
                    $slotRight = '<button type="button" id="btnDownloadExcel" class="btn-filter" style="background:#207245; border:none; color:white;" onclick="downloadExcel()"><i class="bi bi-file-earmark-excel"></i> <span id="btnDownloadExcelText">Download Excel</span></button>';
                }
            @endphp
            @include('layouts.partials.filter-bar', [
                'addRoute' => "openAlumniModal('add')",
                'addLabel' => 'Tambah',
                'angkatanList' => $angkatanList,
                'jenisKelaminList' => $jenisKelaminList,
                'currentAngkatan' => request('angkatan'),
                'currentGender' => request('jenis_kelamin'),
                'slotRight' => $slotRight
            ])

<!-- ===== DESKTOP/TABLET TABLE ===== -->
            <div class="table-outer">
                <div class="table-scroll-container">
                    <table class="data-table" id="alumniTable">
                        <thead>
                            <tr>
                                <th style="width:46px; text-align:center;">No</th>
                                <th style="min-width:110px;">Nis Lokal</th>
                                <th style="min-width:110px;">NISN</th>
                                <th style="min-width:130px;">Angkatan</th>
                                <th style="min-width:180px;">Nama</th>
                                <th style="min-width:120px;">Jenis Kelamin</th>
                                <th style="min-width:130px;">Tempat Lahir</th>
                                <th style="min-width:120px;">Tanggal Lahir</th>
                                <th style="min-width:110px;">Password</th>
                                <th style="min-width:180px;">Alamat</th>
                                <th style="min-width:100px;">Agama</th>
                                <th style="min-width:130px;">Status Keluarga</th>
                                <th style="min-width:80px; text-align:center;">Anak ke</th>
                                <th style="min-width:160px;">Sekolah Asal</th>
                                <th style="min-width:120px;">Tanggal Terima</th>
                                <th style="min-width:110px;">Tingkat Awal</th>
                                <th style="min-width:150px;">Nama Ayah</th>
                                <th style="min-width:150px;">Nama Ibu</th>
                                <th style="min-width:140px;">Pekerjaan Ayah</th>
                                <th style="min-width:140px;">Pekerjaan Ibu</th>
                                <th style="min-width:180px;">Alamat Orang Tua</th>
                                <th style="min-width:150px;">Nama Wali</th>
                                <th style="min-width:140px;">Pekerjaan Wali</th>
                                <th style="min-width:180px;">Alamat Wali</th>
                                <th class="th-sticky-right" style="min-width:150px; text-align:center;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="alumniTableBody">
                            @forelse($alumnis as $index => $alumni)
                            <tr id="row-{{ $alumni->id }}" style="animation-delay: {{ ($index * 50) }}ms;">
                                <td style="font-weight:600; color:#888;">
                                    {{ $alumnis->firstItem() + $index }}
                                </td>
                                <td>{{ $alumni->nis_lokal ?? '-' }}</td>
                                <td>{{ $alumni->nisn ?? '-' }}</td>
                                <td>{{ $alumni->angkatan ?? '-' }}</td>
                                <td>
                                    <div class="td-nama-cell">
                                        <span class="alumni-avatar" style="background:{{ avatarColor($alumni->nama) }}; overflow: hidden; padding: 0;">
                                            @if($alumni->foto_profil)
                                            <img src="{{ asset('storage/' . $alumni->foto_profil) }}"
                                            alt="{{ $alumni->nama }}"
                                            style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%;">
                                            @else
                                            {{ strtoupper(substr($alumni->nama, 0, 1)) }}
                                            @endif
                                        </span>
                                        {{ $alumni->nama }}
                                    </div>
                                </td>
                                <td>{{ $alumni->jenis_kelamin ?? '-' }}</td>
                                <td>{{ $alumni->tempat_lahir ?? '-' }}</td>
                                <td>{{ $alumni->tanggal_lahir ? $alumni->tanggal_lahir->format('d/m/Y') : '-' }}</td>
                                <td>{{ $alumni->password ? '********' : '-' }}</td>
                                <td>{{ $alumni->alamat ?? '-' }}</td>
                                <td>{{ $alumni->agama ?? '-' }}</td>
                                <td>{{ $alumni->status_keluarga ?? '-' }}</td>
                                <td>{{ $alumni->anak_ke ?? '-' }}</td>
                                <td>{{ $alumni->sekolah_asal ?? '-' }}</td>
                                <td>{{ $alumni->tanggal_terima ? $alumni->tanggal_terima->format('d/m/Y') : '-' }}</td>
                                <td>{{ $alumni->tingkat_awal ?? '-' }}</td>
                                <td>{{ $alumni->nama_ayah ?? '-' }}</td>
                                <td>{{ $alumni->nama_ibu ?? '-' }}</td>
                                <td>{{ $alumni->pekerjaan_ayah ?? '-' }}</td>
                                <td>{{ $alumni->pekerjaan_ibu ?? '-' }}</td>
                                <td>{{ $alumni->alamat_orang_tua ?? '-' }}</td>
                                <td>{{ $alumni->nama_wali ?? '-' }}</td>
                                <td>{{ $alumni->pekerjaan_wali ?? '-' }}</td>
                                <td>{{ $alumni->alamat_wali ?? '-' }}</td>
                                <td class="td-sticky-right">
                                    <div class="aksi-group">
                                        <button onclick="openAlumniModal('view', {{ $alumni->id }})" class="btn-aksi lihat">
                                            <i class="bi bi-eye-fill"></i> Lihat
                                        </button>
                                        @if(Auth::user()->isAdmin())
                                        <button onclick="openAlumniModal('edit', {{ $alumni->id }})" class="btn-aksi edit">
                                            <i class="bi bi-pencil-fill"></i> Edit
                                        </button>
                                        <button class="btn-aksi hapus"
                                                onclick="openDeleteModal({{ $alumni->id }}, '{{ addslashes($alumni->nama) }}')">
                                            <i class="bi bi-trash3-fill"></i> Hapus
                                        </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr class="empty-row">
                                <td colspan="25">
                                    <i class="bi bi-inbox" style="font-size:32px; display:block; margin-bottom:8px; color:#bbb;"></i>
                                    Tidak ada data alumni ditemukan.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="pagination-bar">
                    @if($alumnis->onFirstPage())
                        <span class="page-arrow disabled"><i class="bi bi-chevron-left"></i></span>
                    @else
                        <a class="page-arrow" href="{{ $alumnis->previousPageUrl() }}"><i class="bi bi-chevron-left"></i></a>
                    @endif

                    @foreach($alumnis->getUrlRange(1, $alumnis->lastPage()) as $page => $url)
                        <a class="page-item {{ $page == $alumnis->currentPage() ? 'active' : '' }}"
                           href="{{ $url }}">{{ $page }}</a>
                    @endforeach

                    @if($alumnis->hasMorePages())
                        <a class="page-arrow" href="{{ $alumnis->nextPageUrl() }}"><i class="bi bi-chevron-right"></i></a>
                    @else
                        <span class="page-arrow disabled"><i class="bi bi-chevron-right"></i></span>
                    @endif
                </div>
            </div>

            <!-- - MOBILE CARD LIST - -->
            <div class="mobile-card-list" id="mobileCards">
                @forelse($alumnis as $index => $alumni)
                <div class="alumni-card" id="card-{{ $alumni->id }}" style="animation-delay: {{ $index * 50 }}ms; position:relative;">
                    <div class="card-avatar" style="background: {{ avatarColor($alumni->nama) }}; overflow: hidden; padding: 0;">
                        @if($alumni->foto_profil)
                        <img src="{{ asset('storage/' . $alumni->foto_profil) }}"
                        alt="{{ $alumni->nama }}"
                        style="width: 100%; height: 100%; object-fit: cover;">
                        @else
                        {{ strtoupper(substr($alumni->nama, 0, 1)) }}
                        @endif
                    </div>
                    <div class="card-info">
                        <div class="card-name">{{ $alumni->nama }}</div>
                        <div class="card-meta">{{ $alumni->agama ?? '-' }} - Angkatan {{ $alumni->angkatan ?? '-' }}</div>
                        <div class="card-gender">{{ $alumni->jenis_kelamin ?? '-' }}</div>
                    </div>
                    <button class="card-kebab" onclick="toggleKebab('kebab-{{ $alumni->id }}', event)">
                        <i class="bi bi-three-dots-vertical"></i>
                    </button>
                    <div class="kebab-menu" id="kebab-{{ $alumni->id }}">
                        <button onclick="openAlumniModal('view', {{ $alumni->id }})" class="kebab-item">
                            <i class="bi bi-eye-fill" style="color:#3CE683;"></i> Lihat
                        </button>
                        @if(Auth::user()->isAdmin())
                        <button onclick="openAlumniModal('edit', {{ $alumni->id }})" class="kebab-item">
                            <i class="bi bi-pencil-fill" style="color:#E6B03C;"></i> Edit
                        </button>
                        <button class="kebab-item del"
                                onclick="openDeleteModal({{ $alumni->id }}, '{{ addslashes($alumni->nama) }}')">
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

<!-- - FAB (mobile admin only) - -->
@if(Auth::user()->isAdmin())
<button onclick="openAlumniModal('add')" class="fab-btn" title="Tambah Alumni">
    <i class="bi bi-plus-lg"></i>
</button>
@endif

<script>
    /* - HELPER - Avatar Color Generator (consistent per name) - */

    // Close all kebab menus on outside click or scroll
    document.addEventListener('click', function(e) {
        if (!e.target.closest('.alumni-card') && !e.target.closest('.kebab-menu') && !e.target.closest('.card-kebab')) {
            _closeAllKebabs(null);
        }
    });
    document.querySelector('.card-list-container')?.addEventListener('scroll', () => {
        _closeAllKebabs(null);
    });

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
        _closeAllKebabs(null);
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

    /* - KEBAB MENU (mobile) - */
    const _kebabOrigParent = new WeakMap();
    const _kebabOrigNext   = new WeakMap();

    function _closeAllKebabs(exceptId) {
        document.querySelectorAll('.kebab-menu.open').forEach(m => {
            if (m.id === exceptId) return;
            m.classList.remove('open');
            // Restore to original parent if it was moved
            const origParent = _kebabOrigParent.get(m);
            const origNext   = _kebabOrigNext.get(m);
            if (origParent && m.parentElement !== origParent) {
                if (origNext) origParent.insertBefore(m, origNext);
                else          origParent.appendChild(m);
                m.style.cssText = '';
            }
        });
    }

    function toggleKebab(id, e) {
        e.stopPropagation();
        _closeAllKebabs(id);
        const menu = document.getElementById(id);
        if (!menu) return;
        const isOpen = menu.classList.contains('open');
        if (!isOpen) {
            if (window.innerWidth <= 900) {
                // Save original position in DOM
                if (!_kebabOrigParent.has(menu)) {
                    _kebabOrigParent.set(menu, menu.parentElement);
                    _kebabOrigNext.set(menu, menu.nextSibling);
                }
                // Move to body so no parent overflow:hidden clips it
                const btnRect = e.currentTarget.getBoundingClientRect();
                document.body.appendChild(menu);
                menu.style.position  = 'fixed';
                menu.style.top       = (btnRect.bottom + 4) + 'px';
                menu.style.right     = (window.innerWidth - btnRect.right) + 'px';
                menu.style.left      = 'auto';
                menu.style.zIndex    = '99999';
                menu.style.minWidth  = '150px';
            } else {
                menu.style.cssText = '';
            }
            menu.classList.add('open');
        } else {
            menu.classList.remove('open');
            const origParent = _kebabOrigParent.get(menu);
            const origNext   = _kebabOrigNext.get(menu);
            if (origParent && menu.parentElement !== origParent) {
                if (origNext) origParent.insertBefore(menu, origNext);
                else          origParent.appendChild(menu);
                menu.style.cssText = '';
            }
        }
    }

    /* - STAGGERED TABLE ROW ANIMATION
       Tablet: 30ms delay, Desktop: 50ms delay - */
    const isTablet = window.matchMedia('(min-width: 769px) and (max-width: 1199px)').matches;
    const staggerDelay = isTablet ? 30 : 50;

    document.querySelectorAll('#alumniTableBody tr').forEach((el, i) => {
        el.style.animationDelay = (i * staggerDelay) + 'ms';
    });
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

    function downloadExcel() {
        const angkatan = new URLSearchParams(window.location.search).get('angkatan');
        if (!angkatan || !btnDownloadExcel) return;

        const originalHtml = btnDownloadExcel.innerHTML;
        btnDownloadExcel.disabled = true;
        btnDownloadExcel.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true" style="width: 14px; height: 14px;"></span><span id="btnDownloadExcelText">Menyiapkan file...</span>';

        fetch(`/alumni/export-excel?angkatan=${encodeURIComponent(angkatan)}`, {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(res => {
            if (!res.ok) throw new Error('Gagal mengunduh data');
            return res.blob().then(blob => ({ blob, disposition: res.headers.get('Content-Disposition') }));
        })
        .then(({ blob, disposition }) => {
            let filename = `data-alumni-angkatan-${angkatan}-${new Date().toISOString().slice(0,10)}.xlsx`;
            if (disposition && disposition.indexOf('attachment') !== -1) {
                const filenameRegex = /filename[^;=\n]*=((['"]).*?\2|[^;\n]*)/;
                const matches = filenameRegex.exec(disposition);
                if (matches != null && matches[1]) filename = matches[1].replace(/['"]/g, '');
            }
            const url = window.URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.style.display = 'none';
            a.href = url;
            a.download = filename;
            document.body.appendChild(a);
            a.click();
            window.URL.revokeObjectURL(url);
            a.remove();
        })
        .catch(err => {
            console.error(err);
            showToast('error', 'Gagal mengunduh data, silakan coba lagi');
        })
        .finally(() => {
            btnDownloadExcel.innerHTML = originalHtml;
            btnDownloadExcel.disabled = false;
        });
    }

</script>

<!-- - ALUMNI MODAL JS - -->
<script>
    // Modal State Management
    const modalBackdrop = document.getElementById('alumniModal');
    const modalContainer = document.getElementById('alumniModalContainer');
    const alumniForm = document.getElementById('alumniForm');
    
    function resetModal() {
        alumniForm.reset();
        document.getElementById('alumniId').value = '';
        document.getElementById('photoPreviewCircle').innerHTML = '<i class="bi bi-person-fill" id="photoPlaceholder"></i>';
        document.getElementById('fotoProfilInput').value = '';
        
        document.getElementById('toggleWaliCheck').checked = false;
        document.getElementById('guardianFields').classList.remove('active');

        // Reset disabled states
        const inputs = alumniForm.querySelectorAll('input, select, textarea');
        inputs.forEach(input => { if (input.id !== 'form_angkatan_display') input.disabled = false; });
        
        const angkatanDisplay = document.getElementById('form_angkatan_display');
        if (angkatanDisplay) {
            angkatanDisplay.innerHTML = '<option value="">- Otomatis -</option>';
            angkatanDisplay.disabled = true;
        }
        const angkatanHidden = document.getElementById('form_angkatan');
        if (angkatanHidden) angkatanHidden.value = '';

        alumniForm.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
    }

    function calcAngkatan() {
        const tgl = document.getElementById('form_tanggal_terima')?.value;
        const tkt = document.getElementById('form_tingkat_awal')?.value;
        const angkatanDisplay = document.getElementById('form_angkatan_display');
        const angkatanHidden = document.getElementById('form_angkatan');
        if (!angkatanDisplay || !angkatanHidden) return;

        if (tgl && tkt) {
            const year = parseInt(tgl.split('-')[0], 10);
            let sisa = 3;
            if (tkt === 'XI') sisa = 2;
            else if (tkt === 'XII') sisa = 1;
            const res = String(year + sisa);
            angkatanDisplay.innerHTML = `<option value="${res}" selected>${res}</option>`;
            angkatanHidden.value = res;
        } else {
            angkatanDisplay.innerHTML = '<option value="">- Otomatis -</option>';
            angkatanHidden.value = '';
        }
    }

    function hapusFotoProfil() {
        document.getElementById('photoPreviewCircle').innerHTML = '<i class="bi bi-person-fill"></i>';
        document.getElementById('fotoProfilInput').value = '';
        document.getElementById('hapusFotoInput').value = '1';
        document.getElementById('btnHapusFoto').style.display = 'none';
    }

    function openAlumniModal(mode, id = null) {
        _closeAllKebabs(null);
        resetModal();
        
        const titleEl = document.getElementById('alumniModalTitle');
        const footerAdd = document.getElementById('modalFooterAdd');
        const footerView = document.getElementById('modalFooterView');
        const footerEdit = document.getElementById('modalFooterEdit');
        const formMethod = document.getElementById('alumniFormMethod');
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
        
        if (mode === 'add') {
            titleEl.textContent = 'Tambah Data Alumni';
            footerAdd.style.display = 'flex';
            formMethod.value = 'POST';
            showModalUI();

        } else if (mode === 'view' || mode === 'edit') {
            titleEl.textContent = mode === 'view' ? 'Detail Data Alumni' : 'Edit Data Alumni';

            if (mode === 'view') {
                footerView.style.display = 'flex';
                guardianToggleBox.style.display = 'none';
                photoBadge.style.display = 'none';
                photoUploadText.style.display = 'none';
                photoUploadTrigger.style.pointerEvents = 'none';
            } else {
                footerEdit.style.display = 'flex';
                formMethod.value = 'PUT';
            }
            
            document.getElementById('alumniId').value = id;
            
            // FIX: Show a loading state, then fetch data and ONLY show modal after data is populated
            showModalUI();

            fetch(`/alumni/${id}`, {
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(res => {
                console.log('Status:', res.status);
                return res.json();
            })
            .then(res => {
                console.log('Response:', res);
                if (res.success) {
                    populateForm(res.data, mode === 'view');
                }
            })
            .catch(err => {
                console.error('Error fetching alumni data:', err);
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
        if (data.foto_profil) {
            document.getElementById('photoPreviewCircle').innerHTML = `<img src="/storage/${data.foto_profil}" alt="Foto Profil">`;
            document.getElementById('btnHapusFoto').style.display = (!isViewMode) ? 'block' : 'none'; // tampilkan tombol hapus
        } else {
            document.getElementById('btnHapusFoto').style.display = 'none'; // sembunyikan jika tidak ada foto
        }
        
        // View mode: disable all inputs
        if (isViewMode) {
            const inputs = alumniForm.querySelectorAll('input:not([type="hidden"]), select, textarea');
            inputs.forEach(input => input.disabled = true);
            // Hide guardian toggle, keep fields visible if has data
            if(document.getElementById('toggleWaliCheck').checked) {
                document.getElementById('guardianToggleBox').style.display = 'none';
                const waliInputs = document.getElementById('guardianFields').querySelectorAll('input, select, textarea');
                waliInputs.forEach(i => i.disabled = true);
            }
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
                document.getElementById('photoPreviewCircle').innerHTML = `<img src="${e.target.result}" alt="Foto Profil">`;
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
    alumniForm.addEventListener('submit', function(e) {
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

        // --- Pass server-side vars to JS ---
        const IS_ADMIN = {{ Auth::user()->isAdmin() ? 'true' : 'false' }};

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

            const adminBtns = IS_ADMIN ? `
                <button onclick="openAlumniModal('edit',${a.id})" class="btn-aksi edit">
                    <i class="bi bi-pencil-fill"></i> Edit
                </button>
                <button class="btn-aksi hapus"
                        onclick="openDeleteModal(${a.id},'${(a.nama ?? '').replace(/'/g,"\\'")}')">
                    <i class="bi bi-trash3-fill"></i> Hapus
                </button>` : '';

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
                ? `<img src="/storage/${a.foto_profil}" alt="${a.nama}"
                        style="width:100%;height:100%;object-fit:cover;">`
                : (a.nama ? a.nama.charAt(0).toUpperCase() : '?');
            const color = avatarColorJs(a.nama ?? '');

            const adminItems = IS_ADMIN ? `
                <button onclick="openAlumniModal('edit',${a.id})" class="kebab-item">
                    <i class="bi bi-pencil-fill" style="color:#E6B03C;"></i> Edit
                </button>
                <button class="kebab-item del"
                        onclick="openDeleteModal(${a.id},'${(a.nama ?? '').replace(/'/g,"\'")}')">
                    <i class="bi bi-trash3-fill"></i> Hapus
                </button>` : '';

            const tanggalLahir = a.tanggal_lahir ? new Date(a.tanggal_lahir).toLocaleDateString('id-ID', {day:'2-digit', month:'short', year:'numeric'}) : '-';

            return `<div class="alumni-card" id="card-${a.id}"
                         style="animation-delay:${idx*30}ms;position:relative;">
                <div class="card-avatar" style="background:${color};overflow:hidden;padding:0;">
                    ${avatarInner}
                </div>
                <div class="card-info">
                    <div class="card-name">${safe(a.nama)}</div>
                    <div class="card-meta" style="color: #03105B; font-weight: 600;">NISN: ${safe(a.nisn)} &bull; Angkatan: ${safe(a.angkatan)}</div>
                    <div class="card-meta">Lahir: ${safe(a.tempat_lahir)}, ${tanggalLahir}</div>
                    <div class="card-gender">${safe(a.jenis_kelamin)}</div>
                </div>
                <button class="card-kebab" onclick="toggleKebab('ls-kebab-${a.id}',event)">
                    <i class="bi bi-three-dots-vertical"></i>
                </button>
                <div class="kebab-menu" id="ls-kebab-${a.id}">
                    <button onclick="openAlumniModal('view',${a.id})" class="kebab-item">
                        <i class="bi bi-eye-fill" style="color:#3CE683;"></i> Lihat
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

    
</body>
</html>

