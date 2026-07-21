<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Kelola Admin - Sistem Informasi Manajemen Alumni</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/style.min.css" rel="stylesheet">
    <style>
        /* ===== RESET & BASE ===== */
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        html, body { height: 100%; overflow: hidden; font-family: 'Plus Jakarta Sans', sans-serif; font-size: 14px; }

        /* ===== CSS VARIABLES ===== */
        :root {
            --main-bg: #d0d3d4;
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
    padding: 24px;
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
            transform: scale(1);
            opacity: 1;
        }

        .alumni-modal-backdrop.closing .alumni-modal-container {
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
            padding: 24px 30px 24px;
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
            border: 2px solid #8A97CC;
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
            border: 1px solid #fff;
            border-radius: 12px;
            padding: 16px;
        }

        .form-section-header {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #b71c1c;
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
            border: 1px solid rgba(0,0,0,0.2);
            border-radius: 10px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.08);
            font-size: 15px;
            font-family: inherit;
            transition: border-color 0.15s, box-shadow 0.15s;
        }

        .form-control:focus {
            outline: none;
            border-color: #091e99;
            box-shadow: 0 0 0 3px rgba(125, 91, 166, 0.1);
        }
        
        .form-control:disabled, .form-control[readonly] {
            background: #f8f9fa;
            color: #64748b;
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
            color: #ffffff;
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
        input:checked + .slider { background-color: #ffffff; }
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
            padding: 24px;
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
            font-size: 15px;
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
            background: #091e99;
            color: #fff;
        }

        .btn-secondary-action {
            background: #f8fafc;
            color: #334155;
            border: 1px solid #94a3b8;
        }

        .btn-outline-primary {
            background: #fff;
            border: 1px solid #03105B;
            color: #ffffff;
        }
        
        /* Mobile adjustments for Alumni Form Modal */
        @media (max-width: 768px) {
            .modal-profile-area { grid-template-columns: 1fr; justify-items: center; text-align: left; }
            

            .alumni-card {
                display: flex;
                flex-direction: column;
                gap: 16px;
                padding: 16px;
            }
            .card-top-row {
                display: grid;
                grid-template-columns: 60px 1fr;
                gap: 16px;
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
            .card-zone-3 {
                grid-column: 1 / 3;
                width: 100%;
            }
            .card-zone-4 {
                display: flex;
                flex-direction: column;
                width: 100%;
                border-top: 1px solid #eee;
                padding-top: 12px;
                gap: 8px;
            }
            .btn-card-action {
                padding: 8px 16px;
                width: auto;
            }
        }

        /* ===== MOBILE CARD VIEW ===== */
        .fab-btn {
            align-items: center;
            justify-content: center;
            position: fixed;
            bottom: 24px;
            right: 24px;
            width: 56px;
            height: 56px;
            border-radius: 50%;
            background: #091e99;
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

        .card-list-container { display: flex; flex-direction: column; gap: 12px; overflow-y: auto; padding-bottom: 80px; flex: 1; margin-top: 8px; }

        .alumni-card {
            background: #fff;
            border-radius: 12px;
            display: grid;
            grid-template-columns: 80px 1.5fr 1fr 1.5fr 100px;
            gap: 16px;
            align-items: center;
            padding: 24px;
            margin-top: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.07);
            position: relative;
            animation: rowFadeIn 0.3s ease both;
        }
        
        .card-top-row { display: contents; }
        
        .card-avatar-new {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            background: rgba(255, 255, 255, 0.2);
            overflow: hidden;
        }

        .card-zone-2, .card-zone-3 {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }
        
        .cz2-name { font-size: 15.5px; font-weight: 700; color: #1a1a1a; margin-bottom: 2px; }
        .cz2-nisn, .cz2-angkatan, .cz3-ttl, .cz3-agama { font-size: 13px; color: #666; }

        .card-zone-4 {
            display: flex;
            flex-direction: column;
            gap: 8px;
            justify-self: end;
            width: 100%;
        }
        
        .btn-card-action {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 6px 12px;
            border-radius: 50px;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            transition: opacity 0.2s;
            width: 100%;
        }
        .btn-card-action:hover { opacity: 0.85; }

        /* ===== MOBILE RESPONSIVE ===== */
        @media (max-width: 768px) {
            .alumni-card {
                display: flex;
                flex-direction: column;
                gap: 16px;
                padding: 16px;
            }
            .card-top-row {
                display: grid;
                grid-template-columns: 60px 1fr;
                gap: 16px;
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
            .card-zone-3 {
                grid-column: 1 / 3;
                width: 100%;
            }
            .card-zone-4 {
                display: flex;
                flex-direction: column;
                width: 100%;
                border-top: 1px solid #eee;
                padding-top: 12px;
                gap: 8px;
            }
            .btn-card-action {
                padding: 8px 16px;
                width: auto;
            }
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
            border: 1px solid #D4AF37;
            color: #D4AF37;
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
            .alumni-card {
                display: flex;
                flex-direction: column;
                gap: 16px;
                padding: 16px;
            }
            .card-top-row {
                display: grid;
                grid-template-columns: 60px 1fr;
                gap: 16px;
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
            .card-zone-3 {
                grid-column: 1 / 3;
                width: 100%;
            }
            .card-zone-4 {
                display: flex;
                flex-direction: column;
                width: 100%;
                border-top: 1px solid #eee;
                padding-top: 12px;
                gap: 8px;
            }
            .btn-card-action {
                padding: 8px 16px;
                width: auto;
            }
        }

            
        /* === NEW GRID LAYOUT FOR ADMIN === */
        .desktop-cards {
            display: grid !important;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)) !important;
            gap: 24px !important;
            padding: 8px 20px !important;
        }

        .alumni-card {
            background: rgba(255, 255, 255, 0.85) !important;
            backdrop-filter: blur(10px) !important;
            border: 1px solid rgba(255, 255, 255, 0.5) !important;
            border-radius: 16px !important;
            display: flex !important;
            flex-direction: column !important;
            align-items: center !important;
            text-align: center !important;
            padding: 28px 24px !important;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05) !important;
            position: relative !important;
            animation: rowFadeIn 0.3s ease both !important;
            transition: transform 0.25s ease, box-shadow 0.25s ease !important;
            margin-top: 0 !important;
        }
        
        .alumni-card:hover {
            transform: translateY(-5px) !important;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1) !important;
        }

        /* Photo Upload */
        .photo-upload-section {
            display: flex;
            flex-direction: column;
            align-items: center;
            margin-bottom: 8px;
        }

        .modal-profile-area {
            display: grid;
            grid-template-columns: 140px 1fr;
            gap: 32px;
            background: #fff;
            border-radius: 16px;
            padding: 24px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.03);
            border: 1px solid #e2e8f0;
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


/* Mobile specific adjustments for modal layout */
@media (max-width: 768px) {
    .modal-profile-area { 
        grid-template-columns: 1fr; 
        justify-items: center; 
        text-align: left; 
    }
    .photo-upload-section {
        margin-bottom: 16px;
    }
}
    </style>
</head>
<body>
    @include('layouts.partials.delete-modal', ['deleteModalId' => 'deleteModal', 'deleteNamaId' => 'deleteAdminName', 'confirmBtnId' => 'btnModalHapus', 'cancelFn' => 'closeDeleteModal()'])
    @include('layouts.partials.toast')

    <div class="app-wrapper">
        @include('layouts.partials.sidebar')
        <div class="main-content" id="mainContent">
            @include('layouts.partials.top-header', ['searchRoute' => 'kelola-admin.index', 'pageTitle' => 'Manajemen Admin', 'pageSubtitle' => 'Kelola hak akses administrator sistem alumni Ummul Akhyar.', 'searchPlaceholder' => 'Cari nama, peran...'])

            <div class="content-area">


                                  <!-- Section Daftar Pengelola -->
                  <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; flex-wrap: wrap; gap: 12px;">
                      <div style="display: flex; align-items: center;">
                          <h5 style="margin:16px 20px 0; font-weight:700; color:#1a1a1a; font-size:13px;">
                              Daftar Pengelola : <span id="totalDataBadge" style="font-weight:700; color: #b71c1c;">{{ $semuaPengelola->count() }}</span>
                          </h5>
                      </div>
                  </div>
                  <div class="desktop-cards mb-4">
                      @foreach($semuaPengelola as $idx => $a)
                      <div class="alumni-card" style="animation-delay:{{ $idx * 30 }}ms;">
                          <div class="card-avatar-new" style="margin-bottom: 16px; width:80px; height:80px; display:flex; align-items:center; justify-content:center; background:#f3f4f6; border-radius:50%; overflow:hidden;">
                                @if($a->foto_profil)
                                    <img src="{{ asset('storage/' . $a->foto_profil) }}" 
                                         alt="{{ $a->nama }}"
                                         style="width:100%; height:100%; object-fit:cover; border-radius:50%;">
                                @else
                                    <i class="bi bi-person-fill" style="font-size: 36px; color: #888;"></i>
                                @endif
                            </div>
                          <h4 style="font-weight: 700; margin-bottom: 4px; color: #1f2937;">{{ $a->nama }}</h4>
                          <div style="font-size: 13px; color: #6b7280; margin-bottom: 12px;">{{ $a->jabatan ?? '-' }}</div>
                          <div style="margin-bottom: 24px;">
                              @if($a->role === 'super_admin' || $a->role === 'superadmin')
                                  <span style="background:#091e99; color:#fff; padding:6px 12px; border-radius:20px; font-size:12px; font-weight:600; box-shadow: 0 4px 10px rgba(9, 30, 153, 0.2);">Super Admin</span>
                              @else
                                  <span style="background:#091e99; color:#fff; padding:6px 12px; border-radius:20px; font-size:12px; font-weight:600; box-shadow: 0 4px 10px rgba(220, 53, 69, 0.2);">Admin</span>
                              @endif
                          </div>
                          <div style="display:flex; gap:8px; width: 100%; justify-content:center;">
                              @if(Auth::user()->isSuperAdmin() || Auth::id() == $a->id)
                                  <button onclick="openAdminModal('view', {{ $a->id }}, '{{ addslashes($a->nama) }}', '{{ addslashes($a->username) }}', '{{ addslashes($a->jabatan) }}', '{{ $a->role }}', '{{ $a->foto_profil ? asset('storage/'.$a->foto_profil) : '' }}')" class="btn-card-action lihat" style="background:#28a745; color:white; border:none; flex:1; justify-content:center;">
                                      <i class="bi bi-eye-fill"></i> Lihat
                                  </button>
                              @endif
                              @if(Auth::user()->isSuperAdmin() || Auth::id() == $a->id)
                              <button onclick="openAdminModal('edit', {{ $a->id }}, '{{ addslashes($a->nama) }}', '{{ addslashes($a->username) }}', '{{ addslashes($a->jabatan) }}', '{{ $a->role }}', '{{ $a->foto_profil ? asset('storage/'.$a->foto_profil) : '' }}')" class="btn-card-action edit" style="background:#ffc107; color:#fff; border:none; flex:1; justify-content:center;">
                                  <i class="bi bi-pencil-fill"></i> Edit
                              </button>
                              @endif
                              @if(Auth::user()->isSuperAdmin())
                              <button class="btn-card-action hapus" onclick="openDeleteModal({{ $a->id }}, '{{ addslashes($a->nama) }}')" style="background:#B71C1C; color:white; border:none; flex:1; justify-content:center;">
                                  <i class="bi bi-trash3-fill"></i> Hapus
                              </button>
                              @endif
                          </div>
                      </div>
                      @endforeach
                  </div>
              </div>
          </div>
      </div>

                    

    <!-- ADMIN MODAL -->
    <div class="alumni-modal-backdrop" id="adminModal">
        <div class="alumni-modal-container" id="adminModalContainer">
            <form id="adminForm" method="POST" enctype="multipart/form-data" style="display:contents;">
                @csrf
                <input type="hidden" name="_method" id="formMethod" value="POST">
                <input type="hidden" name="hapus_foto" id="hapusFotoAdmin" value="0">
                
                <div class="alumni-modal-header">
                    <span class="mobile-drag-handle d-md-none"></span>
                    <div class="alumni-modal-title" id="adminModalTitle">Tambah Admin</div>
                </div>

                <div class="alumni-modal-body" style="background:#e1e6eb;">
                    <div class="modal-profile-area">
                        <!-- Kiri: Foto Profil -->
                        <div class="photo-upload-section">
                                                                                        <div class="avatar-wrapper">
                                    <div class="photo-square" id="photoUploadTrigger">
                                        <div style="width:100%; height:100%; overflow:hidden; border-radius:14px;">
                                            <div id="photoPreviewCircle" style="width:100%; height:100%; display:flex; align-items:center; justify-content:center;">
                                                <i class="bi bi-plus-lg" id="photoPlaceholder" style="font-size: 36px; color: #94a3b8;"></i>
                                            </div>
                                            <input type="file" name="foto_profil" id="inputFotoProfil" class="d-none" accept="image/*" style="display:none;">
                                        <div class="photo-overlay" id="photoOverlay" onclick="hapusFotoProfil(event)"><i class="bi bi-trash-fill"></i></div></div>
                                    </div>
                                    
                                </div>
                            <div class="photo-upload-text" id="photoUploadText" style="font-size: 11px; color: #666; margin-top: 8px;">Maks. 2MB</div>
                        </div>

                        <!-- Kanan: Form Data -->
                        <div class="form-grid">
                            <div class="form-group full-width">
                                <label>Nama Lengkap</label>
                                <input type="text" name="nama" id="inputNama" class="form-control" required>
                            </div>
                            
                            <div class="form-group">
                                <label>Username</label>
                                <input type="text" name="username" id="inputUsername" class="form-control" required>
                            </div>

                            <div class="form-group">
                                <label>Jabatan</label>
                                <input type="text" name="jabatan" id="inputJabatan" class="form-control">
                            </div>

                            <div class="form-group" id="groupPeran">
                                <label>Peran (Role)</label>
                                <select name="role" id="inputRole" class="form-control" required>
                                    <option value="admin">Admin</option>
                                    @if(Auth::user()->isSuperAdmin())
                                    <option value="superadmin">Super Admin</option>
                                    @endif
                                </select>
                            </div>

                            <div class="form-group">
                                <label>Password</label>
                                <div style="position:relative;">
                                      <input type="text" name="password" id="inputPassword" 
                                          autocomplete="new-password" class="form-control" required>
                                      <button type="button" id="btnTogglePassword"
                                          onclick="togglePasswordVisibility()"
                                          style="position:absolute; right:10px; top:50%; 
                                          transform:translateY(-50%); background:none; 
                                          border:none; cursor:pointer; color:#6b7280; 
                                          font-size:16px; padding:0; line-height:1; z-index:10; display:flex; align-items:center; justify-content:center; width:24px; height:24px;">
                                          <i class="bi bi-eye" id="iconTogglePassword"></i>
                                      </button>
                                  </div>
                                <small id="passHelp" class="text-muted d-block mt-1" style="font-size:11px;"></small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="alumni-modal-footer" id="modalFooterAdd">
                    <button type="button" class="btn-modal-action btn-secondary-action" onclick="closeAdminModal()">
                        Batal
                    </button>
                    <button type="submit" class="btn-modal-action btn-primary-action" id="btnSubmitAdd" style="background:#091e99; color:white; border:none; padding:10px 20px; border-radius:10px; font-weight:600; cursor:pointer;">
                        <i class="bi bi-floppy-fill"></i> Simpan Data
                    </button>
                </div>
                
                <div class="alumni-modal-footer" id="modalFooterView" style="display:none;">
                    <button type="button" class="btn-modal-action btn-secondary-action" onclick="closeAdminModal()">
                        Tutup
                    </button>
                </div>
                
                <div class="alumni-modal-footer" id="modalFooterEdit" style="display:none;">
                    <button type="button" class="btn-modal-action btn-secondary-action" onclick="closeAdminModal()">
                        Batal
                    </button>
                    <button type="submit" class="btn-modal-action btn-primary-action" id="btnSubmitEdit" style="background:#091e99; color:white; border:none; padding:10px 20px; border-radius:10px; font-weight:600; cursor:pointer;">
                        <i class="bi bi-floppy-fill"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>

<script>
    const adminModal = document.getElementById('adminModal');
    const adminModalContainer = document.getElementById('adminModalContainer');
    const adminForm = document.getElementById('adminForm');
    const formMethod = document.getElementById('formMethod');
    const adminModalTitle = document.getElementById('adminModalTitle');
    const passHelp = document.getElementById('passHelp');

    function togglePasswordVisibility() {
          const input = document.getElementById('inputPassword');
          const icon = document.getElementById('iconTogglePassword');
          if (input.type === 'text') {
              input.type = 'password';
              icon.className = 'bi bi-eye-slash';
          } else {
              input.type = 'text';
              icon.className = 'bi bi-eye';
          }
      }

      function openAdminModal(mode, id = null, nama = '', username = '', jabatan = '', role = 'admin', fotoUrl = '') {
        const inputs = adminForm.querySelectorAll('input, select');
        
        // Hide all footers
        document.getElementById('modalFooterAdd').style.display = 'none';
        document.getElementById('modalFooterView').style.display = 'none';
        document.getElementById('modalFooterEdit').style.display = 'none';
        
        // Reset Foto
        document.getElementById('hapusFotoAdmin').value = '0';
        document.getElementById('inputFotoProfil').value = '';
        if (fotoUrl) {
            document.getElementById('photoPreviewCircle').innerHTML = `<img src="${fotoUrl}" alt="Foto Profil" style="width:100%; height:100%; object-fit:cover; border-radius:10px;">`;
            if (mode !== 'view') {
                document.getElementById('photoUploadTrigger').classList.add('has-photo');
                document.getElementById('photoUploadText').style.display = 'none';
            } else {
                document.getElementById('photoUploadTrigger').classList.remove('has-photo');
                document.getElementById('photoUploadText').style.display = 'none';
            }
        } else {
            document.getElementById('photoPreviewCircle').innerHTML = '<i class="bi bi-plus-lg" id="photoPlaceholder" style="font-size: 36px; color: #94a3b8;"></i>';
            document.getElementById('photoUploadTrigger').classList.remove('has-photo');
            if (mode !== 'view') {
                document.getElementById('photoUploadText').style.display = 'block';
            } else {
                document.getElementById('photoUploadText').style.display = 'none';
            }
        }
        
        if(mode === 'add') {
            adminModalTitle.textContent = 'Tambah Admin';
            adminForm.action = "/kelola-admin";
            formMethod.value = 'POST';
            document.getElementById('inputNama').value = '';
            document.getElementById('inputUsername').value = '';
            document.getElementById('inputJabatan').value = '';
            document.getElementById('inputRole').value = 'admin';
            document.getElementById('inputPassword').required = true;
            document.getElementById('inputPassword').value = '';
            document.getElementById('inputPassword').type = 'text';
            document.getElementById('iconTogglePassword').className = 'bi bi-eye';
            passHelp.textContent = '';
            
            inputs.forEach(el => el.disabled = false);
            document.getElementById('modalFooterAdd').style.display = 'flex';
            
        } else if(mode === 'edit') {
            adminModalTitle.textContent = 'Edit Admin';
            adminForm.action = `/kelola-admin/${id}`;
            formMethod.value = 'PUT';
            document.getElementById('inputNama').value = nama;
            document.getElementById('inputUsername').value = username;
            document.getElementById('inputJabatan').value = jabatan;
            document.getElementById('inputRole').value = role;
            document.getElementById('inputPassword').required = false;
            document.getElementById('inputPassword').value = '';
            document.getElementById('inputPassword').type = 'text';
            document.getElementById('iconTogglePassword').className = 'bi bi-eye';
            passHelp.textContent = 'Kosongkan jika tidak ingin mengubah password';
            
            inputs.forEach(el => el.disabled = false);
            document.getElementById('modalFooterEdit').style.display = 'flex';
            
        } else if(mode === 'view') {
            adminModalTitle.textContent = 'Detail Admin';
            adminForm.action = '#';
            formMethod.value = '';
            document.getElementById('inputNama').value = nama;
            document.getElementById('inputUsername').value = username;
            document.getElementById('inputJabatan').value = jabatan;
            document.getElementById('inputRole').value = role;
            document.getElementById('inputPassword').required = false;
            document.getElementById('inputPassword').value = '********';
            document.getElementById('inputPassword').type = 'password';
            document.getElementById('iconTogglePassword').className = 'bi bi-eye-slash';
            passHelp.textContent = '';
            
            inputs.forEach(el => {
                if (el.name !== '_token') el.disabled = true;
            });
            document.getElementById('modalFooterView').style.display = 'flex';
        }

        adminModal.style.display = 'flex';
        // Trigger reflow
        void adminModal.offsetWidth;
        adminModal.classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    function closeAdminModal(e = null) {
        if(e && e.target !== adminModal && e.target.closest('.btn-modal-close') === null) return;
        adminModal.classList.remove('active');
        adminModal.classList.add('closing');
        setTimeout(() => {
            adminModal.classList.remove('closing');
            adminModal.style.display = 'none';
            document.body.style.overflow = '';
        }, 250);
    }
    
    function togglePassword() {
        const passInput = document.getElementById('inputPassword');
        const passIcon = document.getElementById('togglePasswordIcon');
        if (passInput.type === 'password') {
            passInput.type = 'text';
            passIcon.classList.remove('bi-eye-slash');
            passIcon.classList.add('bi-eye');
        } else {
            passInput.type = 'password';
            passIcon.classList.remove('bi-eye');
            passIcon.classList.add('bi-eye-slash');
        }
    }
    
    // Photo Upload JS
    document.getElementById('photoUploadTrigger').addEventListener('click', function(e) {
        if(document.getElementById('adminModalTitle').textContent === 'Detail Admin') return;
        if(e.target.closest('#photoOverlay')) return;
        document.getElementById('inputFotoProfil').click();
    });

    document.getElementById('inputFotoProfil').addEventListener('change', function(e) {
        if (this.files && this.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('photoPreviewCircle').innerHTML = `<img src="${e.target.result}" alt="Foto Profil" style="width:100%; height:100%; object-fit:cover; border-radius:10px;">`;
                document.getElementById('photoUploadText').style.display = 'none';
                document.getElementById('photoUploadTrigger').classList.add('has-photo');
                document.getElementById('hapusFotoAdmin').value = '0';
            }
            reader.readAsDataURL(this.files[0]);
        }
    });

    function hapusFotoProfil(e) {
        e.stopPropagation();
        document.getElementById('inputFotoProfil').value = '';
        document.getElementById('photoPreviewCircle').innerHTML = '<i class="bi bi-plus-lg" id="photoPlaceholder" style="font-size: 36px; color: #94a3b8;"></i>';
        document.getElementById('photoUploadTrigger').classList.remove('has-photo');
        document.getElementById('photoUploadText').style.display = 'block';
        document.getElementById('hapusFotoAdmin').value = '1';
    }

    document.addEventListener('keydown', function(e) {
        if(e.key === 'Escape' && adminModal.classList.contains('active')) {
            closeAdminModal();
        }
    });
</script>
<!-- FAB Button -->
            @if(Auth::guard('web')->check() && Auth::user()->isSuperAdmin())
            <button onclick="openAdminModal('add')" class="fab-btn" title="Tambah Admin" style="position: fixed; bottom: 30px; right: 30px; width: 60px; height: 60px; border-radius: 50%; background: #091e99; color: #fff; border: none; font-size: 24px; box-shadow: 0 4px 15px rgba(9, 30, 153, 0.4); z-index: 1000; display: flex; align-items: center; justify-content: center; cursor: pointer; transition: transform 0.2s;">
                <i class="bi bi-plus-lg"></i>
            </button>
            @endif
<script>
    function openDeleteModal(id, nama) {
        document.getElementById('deleteAdminName').textContent = nama;
        document.getElementById('deleteModalForm').action = `/kelola-admin/${id}`;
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
            if (callback && typeof callback === 'function') callback();
        }, 200);
    }
    
    document.addEventListener('DOMContentLoaded', function() {
        const deleteForm = document.getElementById('deleteModalForm');
        if (deleteForm) {
            deleteForm.addEventListener('submit', function(e) {
                e.preventDefault();
                const btn = document.getElementById('btnModalHapus');
                const originalText = btn.innerHTML;
                btn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Menghapus...';
                btn.disabled = true;
                
                fetch(this.action, {
                    method: 'POST',
                    body: new FormData(this),
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    }
                })
                .then(res => res.json())
                .then(res => {
                    if (res.success) {
                        window.location.reload();
                    } else {
                        alert(res.message || 'Gagal menghapus admin.');
                    }
                })
                .catch(err => {
                    console.error('Delete error:', err);
                    alert('Terjadi kesalahan jaringan.');
                })
                .finally(() => {
                    btn.innerHTML = originalText;
                    btn.disabled = false;
                    closeDeleteModal();
                });
            });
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

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('searchInput');
        const searchInputMobile = document.getElementById('searchInputMobile');
        
        function filterAdmins(query) {
            query = query.toLowerCase();
            
            let visibleCount = 0;
            
            // Filter cards
            const cards = document.querySelectorAll('.desktop-cards .alumni-card');
            cards.forEach(card => {
                const text = card.textContent.toLowerCase();
                if (text.includes(query)) {
                    card.style.setProperty('display', 'flex', 'important');
                    visibleCount++;
                } else {
                    card.style.setProperty('display', 'none', 'important');
                }
            });
            
            // Update total badge if exists
            const badge = document.getElementById('totalDataBadge');
            if (badge) {
                // Since mobile and desktop duplicate data, visibleCount holds the correct number of distinct records 
                // ONLY if we just count rows.
                badge.textContent = visibleCount;
            }
        }
        
        if (searchInput) {
            searchInput.addEventListener('input', function() {
                if (searchInputMobile) searchInputMobile.value = this.value;
                filterAdmins(this.value);
            });
            
            // Prevent form submit if we just want live filtering
            const form = document.getElementById('searchForm');
            if(form) {
                form.addEventListener('submit', function(e) {
                    e.preventDefault();
                });
            }
        }
        
        if (searchInputMobile) {
            searchInputMobile.addEventListener('input', function() {
                if (searchInput) searchInput.value = this.value;
                filterAdmins(this.value);
            });
            
            const formMobile = document.getElementById('searchFormMobile');
            if(formMobile) {
                formMobile.addEventListener('submit', function(e) {
                    e.preventDefault();
                });
            }
        }
    });
</script>
</body>

