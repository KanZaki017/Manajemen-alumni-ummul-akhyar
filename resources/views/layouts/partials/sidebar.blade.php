{{-- resources/views/layouts/partials/sidebar.blade.php --}}
{{-- Sidebar bersama untuk semua halaman, diambil dari struktur asli alumni/index.blade.php
     (desain ini yang dipilih sebagai acuan final).
     Perbaikan yang diterapkan di file ini:
       1. Posisi menu Logout tidak lagi didorong mentok ke bawah (dulu pakai margin-top: auto).
       2. Animasi hover pada foto profil disamakan dengan versi dashboard (lebih sederhana/mulus).
     Include dengan: @include('layouts.partials.sidebar') --}}

<style>
    :root {
        --sidebar-bg: #B71C1C;
        --sidebar-active-bg: #D4AF37;
        --sidebar-active-color: #000;
        --sidebar-hover-bg: rgba(212,175,55,0.15);
        --sidebar-w-full: 280px;
        --sidebar-w-mini: 64px;
        --avatar-border: #7D5BA6;
        --transition-sidebar: 250ms ease-in-out;
    }

    .app-wrapper {
        display: flex;
        height: 100vh;
        width: 100vw;
        overflow: hidden;
    }

    /* ===== SIDEBAR ===== */
    .sidebar {
        width: var(--sidebar-w-full);
        min-width: var(--sidebar-w-full);
        background-image: url("{{ asset('images/background depan.png') }}");
        background-size: cover;
        background-position: left top;
        background-position: center;
        background-repeat: no-repeat;
        display: flex;
        flex-direction: column;
        height: 100vh;
        padding: 0;
        position: relative;
        z-index: 200;
        flex-shrink: 0;
        overflow: hidden;
        transition: width var(--transition-sidebar), min-width var(--transition-sidebar);
        /* Entrance animation: durasi & easing disamakan dengan dashboard supaya terasa lebih mulus */
        animation: slideInLeft 0.4s ease-out forwards;
    }

    @keyframes slideInLeft {
        from { transform: translateX(-100%); opacity: 0; }
        to   { transform: translateX(0);     opacity: 1; }
    }

    .sidebar-toggle-btn {
        display: none;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        background: rgba(255,255,255,0.15);
        border: none;
        border-radius: 8px;
        color: #fff;
        font-size: 16px;
        cursor: pointer;
        transition: background 0.18s;
        flex-shrink: 0;
    }

    @media (hover: hover) and (pointer: fine) {
        .sidebar-toggle-btn:hover { background: rgba(255,255,255,0.25); }
    }

    .sidebar-top-row { display: none; }
    .sidebar-brand-header {
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 16px 8px 16px;
        border-bottom: 1px solid rgba(255,255,255,0.2);
        box-shadow: 0 6px 15px -4px rgba(0, 0, 0, 0.4);
        gap: 12px;
        transition: padding var(--transition-sidebar), gap var(--transition-sidebar);
        flex-shrink: 0;
    }
    .sidebar-brand-logo {
        width: 55px;
        height: 55px;
        object-fit: contain;
        filter: drop-shadow(2px 4px 6px rgba(0,0,0,0.4));
        flex-shrink: 0;
        transition: width var(--transition-sidebar), height var(--transition-sidebar);
    }
    .sidebar-brand-text {
        display: flex;
        flex-direction: column;
        color: #fff;
        font-weight: 800;
        font-size: 20px;
        text-shadow: 1px 1px 0px #8b1515, 2px 2px 0px #5e0e0e, 3px 3px 6px rgba(0,0,0,0.6);
        line-height: 1.1;
        letter-spacing: 1px;
        white-space: nowrap;
        overflow: hidden;
        transition: opacity var(--transition-sidebar), max-width var(--transition-sidebar);
        max-width: 160px;
    }
    
    @media (min-width: 769px) and (max-width: 1199px) {
        .sidebar-brand-header { padding: 14px 8px; gap: 0; }
        .sidebar.tablet-expanded .sidebar-brand-header { padding: 1.5rem 1rem 1rem; gap: 12px; }
        .sidebar-brand-logo { width: 35px; height: 35px; }
        .sidebar.tablet-expanded .sidebar-brand-logo { width: 65px; height: 65px; }
        .sidebar-brand-text { opacity: 0; max-width: 0; }
        .sidebar.tablet-expanded .sidebar-brand-text { opacity: 1; max-width: 160px; }
    }

    /* --- Profile Section --- */
    .sidebar-profile {
        display: flex;
        flex-direction: column;
        background: rgba(0,0,0,0.25);
        align-items: center;
        padding: 2rem 1rem 1.5rem;
        border-bottom: 1px solid rgba(255,255,255,0.1);
        transition: padding var(--transition-sidebar);
        min-height: 0;
    }

    .avatar-container {
        width: 90px;
        height: 90px;
        border-radius: 50%;
        border: 1px solid #fff;
        overflow: hidden;
        background: rgba(239, 246, 247, 1);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        transition: transform 0.3s ease, width var(--transition-sidebar), height var(--transition-sidebar), border-width var(--transition-sidebar);
    }

    @media (hover: hover) and (pointer: fine) {
        .avatar-container:hover { transform: scale(1.05); }
    }

    .avatar-container img { width: 100%; height: 100%; object-fit: cover; }
    .avatar-initial { font-size: 2rem; font-weight: 800; color: #3f3f3f; }

    .profile-name {
        color: #fff;
        font-weight: 700;
        font-size: 1rem;
        text-align: center;
        margin-top: 0.75rem;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        max-width: 100%;
        transition: opacity var(--transition-sidebar), max-height var(--transition-sidebar);
    }

    .profile-username {
        color: #fff;
        font-weight: bold;
        font-size: 0.85rem;
        text-align: center;
        margin-top: 0.25rem;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        max-width: 100%;
        transition: opacity var(--transition-sidebar), max-height var(--transition-sidebar);
    }

    /* --- Navigation --- */
    .sidebar-nav {
        display: flex;
        flex-direction: column;
        padding-right: 1.5rem;
        padding-top: 0.5rem;
        overflow: hidden;
    }

    .nav-item {
        display: flex;
        align-items: center;
        padding: 0.9rem 1.5rem;
        color: rgba(255,255,255,0.85);
        text-decoration: none;
        font-size: 14px;
        font-weight: 600;
        border-radius: 0 50px 50px 0;
        transition: background 0.2s, color 0.2s;
        cursor: pointer;
        position: relative;
        white-space: nowrap;
        overflow: hidden;
    }

    @media (hover: hover) and (pointer: fine) {
        .nav-item:hover { background: var(--sidebar-hover-bg); color: #fff; }
        .nav-item:hover i { transform: translateX(3px); }
    }

    .nav-item.active { background: #e1b300; color: #000; }
    .nav-item i { font-size: 1.2rem; flex-shrink: 0; margin-right: 0.85rem; transition: transform 0.2s ease; }
    .nav-item-text { transition: opacity var(--transition-sidebar); white-space: nowrap; }

    /* FIX: Logout tidak lagi didorong mentok ke bawah (dulu margin-top: auto).
       Sekarang cukup jarak wajar (3rem) dari menu terakhir di atasnya. */
    .nav-item-logout {
        margin-top: 3rem;
        padding-right: 1.5rem;
        border-top: 1px solid rgba(255,255,255,0.1);
        padding-top: 0.75rem;
        flex-shrink: 0;
    }

    .nav-item-logout .nav-item { width: 100%; text-align: left; background: transparent; }
    .nav-item-logout-btn { width: 100%; text-align: left; background: transparent; border: none; font-family: inherit; cursor: pointer; }

    /* ===== SIDEBAR OVERLAY (mobile) ===== */
    .sidebar-overlay {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(0,0,0,0.5);
        z-index: 190;
    }

    /* ===== TABLET (769px - 1199px): MINI SIDEBAR ===== */
    @media (min-width: 769px) and (max-width: 1199px) {
        .sidebar { width: var(--sidebar-w-mini); min-width: var(--sidebar-w-mini); }
        .sidebar.tablet-expanded { width: var(--sidebar-w-full); min-width: var(--sidebar-w-full); box-shadow: 6px 0 30px rgba(0,0,0,0.2); }
        .sidebar-toggle-btn { display: flex; }
        .sidebar-top-row {
            display: flex; align-items: center; justify-content: center;
            padding: 14px 8px; gap: 8px; flex-shrink: 0;
            border-bottom: 1px solid rgba(255,255,255,0.08);
        }
        .avatar-container { width: 36px; height: 36px; border-width: 2px; }
        .avatar-initial { font-size: 0.9rem; }
        .profile-name, .profile-username, .nav-item-text { opacity: 0; max-height: 0; overflow: hidden; pointer-events: none; }
        .sidebar.tablet-expanded .profile-name { opacity: 1; max-height: 40px; }
        .sidebar.tablet-expanded .profile-username { opacity: 1; max-height: 20px; }
        .sidebar.tablet-expanded .nav-item-text { opacity: 1; max-height: 30px; overflow: visible; }
        .sidebar-profile { padding: 10px 8px; flex-direction: row; justify-content: center; border-bottom: none; }
        .sidebar.tablet-expanded .sidebar-profile { flex-direction: column; padding: 1.5rem 1rem 1rem; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .sidebar.tablet-expanded .avatar-container { width: 80px; height: 80px; border-width: 3px; }
        .sidebar.tablet-expanded .avatar-initial { font-size: 1.8rem; }
        .sidebar-nav { padding-right: 0; padding-top: 8px; align-items: center; }
        .sidebar.tablet-expanded .sidebar-nav { padding-right: 1.5rem; align-items: stretch; }
        .nav-item { padding: 0.85rem; border-radius: 12px; justify-content: center; width: 44px; margin: 2px auto; }
        .nav-item i { margin-right: 0; }
        .sidebar.tablet-expanded .nav-item { padding: 0.85rem 1.5rem; border-radius: 0 50px 50px 0; justify-content: flex-start; width: auto; margin: 0; }
        .sidebar.tablet-expanded .nav-item i { margin-right: 0.85rem; }
        .nav-item-logout { margin-top: 1.5rem; padding-right: 0; border-top: 1px solid rgba(255,255,255,0.1); padding-top: 8px; display: flex; justify-content: center; }
        .sidebar.tablet-expanded .nav-item-logout { padding-right: 1.5rem; justify-content: stretch; }
        .nav-item-logout .nav-item { padding: 0.85rem; border-radius: 12px; justify-content: center; width: 44px; }
        .sidebar.tablet-expanded .nav-item-logout .nav-item { padding: 0.85rem 1.5rem; border-radius: 0 50px 50px 0; justify-content: flex-start; width: auto; }
    }

    /* --- Profile Badge --- */
    .avatar-wrapper { display: inline-block;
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
        border: 2px solid var(--avatar-border);
        color: var(--avatar-border);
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
        background: var(--avatar-border);
        color: #fff;
        border-color: #fff;
        transform: scale(1.1);
    }
    .profile-badge-btn.badge-hapus:hover {
        background: #9a1717; /* slightly darker on hover */
        transform: scale(1.1);
    }

    /* ===== MOBILE (<= 768px) ===== */
    @media (max-width: 768px) {
        .sidebar {
            position: fixed;
            left: -280px;
            top: 0;
            height: 100%;
            transition: left 0.3s cubic-bezier(0.22, 1, 0.36, 1);
            animation: none;
            width: var(--sidebar-w-full);
            min-width: var(--sidebar-w-full);
            z-index: 999;
        }
        .sidebar.open { left: 0; box-shadow: 6px 0 24px rgba(0,0,0,0.25); }
        .sidebar-toggle-btn { display: none; }
        .sidebar-overlay { display: none; }
        .nav-item-logout { margin-top: 1.5rem; }
    }

    @media (min-width: 769px) and (max-width: 1199px) {
        
        
    }
.avatar-overlay {
    position: absolute;
    inset: 0;
    background: rgba(0,0,0,0.45);
    border-radius: 50%;
    opacity: 0;
    transition: opacity 0.2s ease;
    pointer-events: none;
    z-index: 5;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-size: 22px;
}
.avatar-container.has-photo .avatar-overlay { pointer-events: auto; cursor: pointer; }
@media (hover: hover) and (pointer: fine) {
    .avatar-container.has-photo:hover .avatar-overlay { opacity: 1; }
}
.avatar-container.has-photo.tapped .avatar-overlay { opacity: 1; }

.avatar-hover-overlay {
    position: absolute;
    inset: 0;
    border-radius: 50%;
    background: rgba(0,0,0,0.4);
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: opacity 0.2s;
    cursor: pointer;
    color: #fff;
    font-size: 24px;
    z-index: 5;
}
.avatar-wrapper:hover .avatar-hover-overlay {
    opacity: 1;
}
</style>

<!-- ===== SIDEBAR OVERLAY (mobile) ===== -->
<div class="sidebar-overlay" id="sidebarOverlay" onclick="closeSidebar()"></div>

<!-- ===== SIDEBAR ===== -->
<aside class="sidebar" id="sidebar" role="navigation" aria-label="Sidebar">

    <!-- Tablet toggle row (tampil di tablet via CSS) -->
    <div class="sidebar-top-row" id="sidebarTopRow">
        <button class="sidebar-toggle-btn" id="tabletToggleBtn" onclick="toggleTabletSidebar()" aria-label="Toggle sidebar">
            <i class="bi bi-list" id="tabletToggleIcon"></i>
        </button>
    </div>

        <!-- Header Sidebar -->
    <div class="sidebar-brand-header">
        <img src="{{ asset('images/Logo UA Revisi.png') }}" alt="Logo Ummul Akhyar" class="sidebar-brand-logo">
        <div class="sidebar-brand-text">
            <span>UMMUL</span>
            <span>AKHYAR</span>
        </div>
    </div>

    <!-- Profile -->
    <div class="sidebar-profile">
          <div class="avatar-wrapper">
              @if(!empty(Auth::user()->foto_profil))
                  <div class="avatar-container has-photo" id="sidebarAvatarContainer">
                      <img src="{{ asset('storage/' . Auth::user()->foto_profil) }}" alt="Foto Profil">
                      <div class="avatar-overlay" onclick="confirmDeleteProfilePhoto()"><i class="bi bi-trash-fill"></i></div>
                  </div>
              @else
                  <label class="avatar-container" id="sidebarAvatarContainer" for="profilePhotoInput" style="cursor: pointer; position: relative;">
                      <span class="avatar-initial">{{ strtoupper(substr(Auth::user()->nama ?? Auth::user()->username, 0, 1)) }}</span>
                      <div class="avatar-hover-overlay">
                          <i class="bi bi-camera-fill"></i>
                      </div>
                  </label>
              @endif
          </div>
          
          <!-- Forms for Photo Upload/Delete -->
          <form id="uploadProfilePhotoForm" action="{{ route('profile.photo.update') }}" method="POST" enctype="multipart/form-data" style="display: none;">
            @csrf
            <input type="file" id="profilePhotoInput" name="foto_profil" accept="image/jpeg,image/png,image/jpg" onchange="document.getElementById('uploadProfilePhotoForm').submit()">
        </form>
        <form id="deleteProfilePhotoForm" action="{{ route('profile.photo.delete') }}" method="POST" style="display: none;">
            @csrf
            @method('DELETE')
        </form>
        <div class="profile-name">{{ Auth::user()->nama ?? Auth::user()->username }}</div>
        
    </div>

    <!-- Navigation -->
    <nav class="sidebar-nav">
        <a href="{{ route('dashboard') }}" class="nav-item {{ Request::routeIs('dashboard') ? 'active' : '' }}" title="Dashboard">
            <i class="bi bi-grid-1x2-fill"></i>
            <span class="nav-item-text">Dashboard</span>
        </a>
        <a href="{{ route('alumni.index') }}" class="nav-item {{ Request::routeIs('alumni.*') ? 'active' : '' }}" title="Data Alumni">
            <i class="bi bi-person-fill"></i>
            <span class="nav-item-text">Data Alumni</span>
        </a>
        
        @if(Auth::guard('web')->check() && Auth::user()->isAdmin())
        <a href="{{ route('kelola-admin.index') }}" class="nav-item {{ Request::is('kelola-admin*') ? 'active' : '' }}" title="Kelola Admin">
            <i class="bi bi-person-badge"></i>
            <span class="nav-item-text">Kelola Admin</span>
        </a>
        @endif


        <!-- Logout -->
        <div class="nav-item-logout">
            <form id="sidebarLogoutForm" action="{{ route('logout') }}" method="POST" style="display: none;">
                @csrf
            </form>
            <button type="button" onclick="openLogoutModal()" class="nav-item nav-item-logout-btn" title="Logout">
                <i class="bi bi-door-open-fill"></i>
                <span class="nav-item-text">Logout</span>
            </button>
        </div>
    </nav>
</aside>

<script>
    /* ======================================================
       SIDEBAR BEHAVIOR (dipakai bersama semua halaman)
    ====================================================== */

    function openSidebar() {
        document.getElementById('sidebar').classList.add('open');
        document.body.classList.add('sidebar-open');
        document.getElementById('sidebarOverlay').style.display = 'block';
    }

    function closeSidebar() {
        document.getElementById('sidebar').classList.remove('open');
        document.body.classList.remove('sidebar-open');
        document.getElementById('sidebarOverlay').style.display = 'none';
    }

    let tabletExpanded = false;
    let tabletCollapseTimer = null;

    function toggleTabletSidebar() {
        const sidebar = document.getElementById('sidebar');
        const icon = document.getElementById('tabletToggleIcon');

        if (tabletCollapseTimer) { clearTimeout(tabletCollapseTimer); tabletCollapseTimer = null; }

        if (tabletExpanded) {
            collapseSidebar();
        } else {
            sidebar.classList.add('tablet-expanded');
            document.body.classList.add('sidebar-open');
            tabletExpanded = true;
            icon.className = 'bi bi-x';
        }
    }

    function collapseSidebar() {
        const sidebar = document.getElementById('sidebar');
        const icon = document.getElementById('tabletToggleIcon');
        sidebar.classList.remove('tablet-expanded');
        document.body.classList.remove('sidebar-open');
        tabletExpanded = false;
        icon.className = 'bi bi-list';
    }

    function handleTabletNavClick() {
        const mq = window.matchMedia('(min-width: 769px) and (max-width: 1199px)');
        if (mq.matches && tabletExpanded) {
            tabletCollapseTimer = setTimeout(collapseSidebar, 150);
        }
    }

    document.querySelectorAll('.sidebar .nav-item').forEach(el => {
        el.addEventListener('click', handleTabletNavClick);
    });

    document.addEventListener('click', function(e) {
        const mq = window.matchMedia('(min-width: 769px) and (max-width: 1199px)');
        if (mq.matches && tabletExpanded) {
            const sidebar = document.getElementById('sidebar');
            if (!sidebar.contains(e.target)) {
                collapseSidebar();
            }
        }
    });

    function confirmDeleteProfilePhoto() {
        if (confirm('Apakah Anda yakin ingin menghapus foto profil ini?')) {
            document.getElementById('deleteProfilePhotoForm').submit();
        }
    }
    
    // Touch Logic for mobile avatar overlay
    document.addEventListener('DOMContentLoaded', function() {
        const avatarContainer = document.getElementById('sidebarAvatarContainer');
        if (avatarContainer) {
            avatarContainer.addEventListener('click', function(e) {
                if (window.matchMedia('(hover: none)').matches && this.classList.contains('has-photo')) {
                    if (!this.classList.contains('tapped')) {
                        e.preventDefault();
                        e.stopPropagation();
                        this.classList.add('tapped');
                    }
                }
            });
            
            document.addEventListener('click', function(e) {
                if (avatarContainer && !avatarContainer.contains(e.target)) {
                    avatarContainer.classList.remove('tapped');
                }
            });
        }
    });
</script>

<!-- Logout Modal Component -->
<x-logout-modal />
