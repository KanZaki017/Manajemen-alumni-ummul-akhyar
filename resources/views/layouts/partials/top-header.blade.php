<style>
/* ===== HEADER ===== */
.top-header {
    background: #ffffff;
    box-shadow: 0 4px 20px rgba(0,0,0,0.04);
    padding: 23px 20px 20px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-shrink: 0;
    gap: 16px;
    /* Entrance */
    animation: fadeDown 200ms ease 100ms both;
}

@keyframes fadeDown {
    from { opacity: 0; transform: translateY(-16px); }
    to   { opacity: 1; transform: translateY(0); }
}

.search-bar-wrap {
    flex: 1;
    max-width: 480px;
}

.search-bar {
    width: 100%;
    display: flex;
    align-items: center;
    background: #fff;
    border: 1.5px solid #A0A2A3;
    border-radius: 50px;
    overflow: hidden;
    transition: border-color 0.2s, box-shadow 0.2s;
}

.search-bar:focus-within {
    border-color: #7D5BA6;
    box-shadow: 0 0 0 3px rgba(125, 91, 166, 0.18);
}

.search-input {
    flex: 1;
    border: none;
    outline: none;
    padding: 9px 16px;
    font-family: inherit;
    font-size: 13px;
    color: #333;
    background: transparent;
}

.search-input::placeholder { color: #A0A2A3; }

.search-btn {
    background: #e8e8e8;
    border: none;
    padding: 9px 14px;
    cursor: pointer;
    display: flex;
    align-items: center;
    color: #555;
    border-radius: 0 50px 50px 0;
    transition: background 0.15s;
}

.search-btn:hover { background: #d4d4d4; }

/* Header Logo */
.header-logo {
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.header-logo-container {
    display: flex;
    flex-direction: column;
    align-items: center;
}

.header-logo-text {
    font-size: 0.65rem;
    font-weight: 800;
    color: #000;
    margin-top: 2px;
}

/* Mobile hamburger header */
.mobile-header {
    display: none;
    background: #ffffff;
    padding: 12px 16px;
    align-items: center;
    justify-content: space-between;
    flex-shrink: 0;
    gap: 10px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.04);
    position: sticky;
    top: 0;
    z-index: 100;
}

.hamburger-btn {
    background: transparent;
    border: none;
    color: #555;
    font-size: 24px;
    cursor: pointer;
    padding: 4px;
}

.mobile-search-wrap {
    flex: 1;
    display: none;
    min-width: 0;
    max-width: 350px;
    margin-left: auto;
}

/* ===== MOBILE RESPONSIVE (<= 768px) ===== */
@media (max-width: 768px) {
    .mobile-header { display: flex; }
    .top-header { display: none; }
    .mobile-search-wrap { display: block !important; }
    .search-input { font-size: 12px; padding: 8px 14px; }
}

@media (min-width: 769px) and (max-width: 1199px) {
    /* Header: slightly smaller logo text */
    .header-logo-icon { width: 32px; height: 32px; font-size: 18px; }
    .header-logo-text { font-size: 10px; }
    .search-bar-wrap { max-width: 360px; }
}
</style>

<!-- Mobile Header -->
<div class="mobile-header">
    <button class="hamburger-btn" onclick="openSidebar()" 
        aria-label="Buka menu">
        <i class="bi bi-list"></i>
    </button>
    
    <div class="mobile-search-wrap">
        <form action="{{ route($searchRoute) }}" method="GET" 
            id="searchFormMobile">
            @foreach(request()->except(['search','page']) as $key => $val)
                <input type="hidden" name="{{ $key }}" value="{{ $val }}">
            @endforeach
            <div class="search-bar">
                <input type="text" name="search" 
                    class="search-input" id="searchInputMobile"
                    placeholder="{{ $searchPlaceholder ?? 'Cari Nama, Angkatan, atau Jenis Kelamin...' }}"
                    value="{{ request('search') }}"
                    autocomplete="off">
                <button type="submit" class="search-btn">
                    <i class="bi bi-search"></i>
                </button>
            </div>
        </form>
    </div>


</div>

<!-- Desktop/Tablet Header -->
<div class="top-header">
    <div class="header-title-container d-none d-md-flex flex-column" style="margin-right:auto;">
        <h2 style="margin:0; font-weight:800; font-size:22px; background: linear-gradient(135deg, #091e99  0%, #b71c1c 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">{{ $pageTitle ?? 'Sistem Informasi Alumni' }}</h2>
        <span style="font-size:13px; font-weight:500; color: #64748b; margin-top: 2px;">{{ $pageSubtitle ?? 'Manajemen data alumni Ummul Akhyar' }}</span>
    </div>
    <div class="live-search-wrap search-bar-wrap">
        <form action="{{ route($searchRoute) }}" method="GET" id="searchForm">
            @foreach(request()->except(['search','page']) as $key => $val)
                <input type="hidden" name="{{ $key }}" value="{{ $val }}">
            @endforeach
            <div class="search-bar">
                <input type="text" name="search" class="search-input" id="searchInput"
                       placeholder="{{ $searchPlaceholder ?? 'Cari Nama, Angkatan, atau Jenis Kelamin...' }}"
                       value="{{ request('search') }}"
                       autocomplete="off">
                <button type="submit" class="search-btn"><i class="bi bi-search"></i></button>
            </div>
        </form>
    </div>
    
</div>
