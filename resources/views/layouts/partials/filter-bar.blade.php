<style>
/* ===== FILTER BAR ===== */
.filter-bar {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-shrink: 0;
    position: relative;
    z-index: 500; /* Higher than table */
    animation: filterFadeIn 300ms ease 250ms both;
}

@keyframes filterFadeIn {
    from { opacity: 0; }
    to   { opacity: 1; }
}

.filter-left { display: flex; align-items: center; gap: 10px; flex: 1; flex-wrap: wrap; }
.filter-right { display: flex; align-items: center; gap: 10px; }

/* Purple pill buttons */
.btn-filter {
    background: #7D5BA6;
    color: #fff;
    border: none;
    border-radius: 50px;
    padding: 8px 18px;
    font-family: inherit;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 6px;
    white-space: nowrap;
    position: relative;
    overflow: hidden;
    transition: transform 0.15s, filter 0.15s;
}

@media (hover: hover) and (pointer: fine) {
    .btn-filter:hover {
        transform: scale(1.03);
        filter: brightness(1.12);
    }
    .btn-filter:active { transform: scale(0.98); }
}

/* Ripple */
.btn-filter .ripple {
    position: absolute;
    border-radius: 50%;
    background: rgba(255,255,255,0.35);
    transform: scale(0);
    animation: rippleAnim 0.5s linear;
    pointer-events: none;
}

@keyframes rippleAnim {
    to { transform: scale(4); opacity: 0; }
}

/* Tambah button — border-radius 10px */
.btn-tambah {
    background: #7D5BA6;
    color: #fff;
    border: none;
    border-radius: 10px;
    padding: 8px 18px;
    font-family: inherit;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 6px;
    white-space: nowrap;
    position: relative;
    overflow: hidden;
    transition: transform 0.15s ease, filter 0.15s ease;
    text-decoration: none;
}

@media (hover: hover) and (pointer: fine) {
    .btn-tambah:hover {
        transform: scale(1.03);
        filter: brightness(1.12);
        color: #fff;
    }
    .btn-tambah:active {
        transform: scale(0.98) !important;
        filter: brightness(0.95) !important;
    }
}

.btn-tambah:active {
    transform: scale(0.98) !important;
    filter: brightness(0.95) !important;
}

/* Action Buttons */
.btn-aksi {
    border: none;
    border-radius: 6px;
    padding: 4px 10px;
    font-size: 11px;
    font-weight: 700;
    color: #fff;
    cursor: pointer;
    transition: filter 0.15s;
    display: inline-flex;
    align-items: center;
    gap: 3px;
    white-space: nowrap;
    text-decoration: none;
}

.btn-aksi.lihat  { background: #3CE683; }
.btn-aksi.edit   { background: #E6B03C; }
.btn-aksi.hapus  { background: #E43134; }

.btn-aksi:hover { filter: brightness(0.88); }

/* ===== DROPDOWN ===== */
.dropdown-wrap {
    position: relative;
    display: inline-block;
}

.dropdown-menu-custom {
    position: absolute;
    top: calc(100% + 6px);
    left: 50%;
    transform: translateX(-50%) translateY(-8px);
    background: #fff;
    border: 1px solid #d0d0d0;
    border-radius: 10px;
    box-shadow: 0 8px 24px rgba(0,0,0,0.12);
    min-width: 160px;
    max-height: 200px;
    overflow-y: auto;
    z-index: 9999;
    opacity: 0;
    pointer-events: none;
    transition: opacity 0.15s ease-out, transform 0.15s ease-out;
    transform-origin: top center;
}

.dropdown-menu-custom.open {
    opacity: 1;
    pointer-events: all;
    transform: translateX(-50%) translateY(0);
}

.dropdown-menu-custom.closing {
    opacity: 0;
    transform: translateX(-50%) translateY(-8px);
}

.dropdown-item-custom {
    display: block;
    width: 100%;
    padding: 9px 16px;
    text-align: center;
    color: #222;
    font-size: 13px;
    font-weight: 500;
    cursor: pointer;
    background: transparent;
    border: none;
    transition: background 0.1s;
    font-family: inherit;
}

.dropdown-item-custom:hover {
    background: #eef3fb;
}

.dropdown-item-custom.selected {
    background: #7D5BA6;
    color: #fff;
}

/* Bottom Sheet */
.bottom-sheet { display: none; }
.bottom-sheet-overlay { display: none; }

/* Scrollbar styling for dropdown */
.dropdown-menu-custom::-webkit-scrollbar { width: 4px; }
.dropdown-menu-custom::-webkit-scrollbar-thumb { background: #ccc; border-radius: 4px; }

/* ===== TABLET RESPONSIVE (769px – 1199px) ===== */
@media (min-width: 769px) and (max-width: 1199px) {
    .filter-left { flex-wrap: wrap; }
    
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

    /* BOTTOM SHEET */
    .dropdown-menu-custom { display: none !important; }
    .bottom-sheet {
        display: block;
        position: fixed;
        bottom: 0;
        left: 0;
        width: 100%;
        background: #fff;
        border-radius: 20px 20px 0 0;
        padding: 24px;
        transform: translateY(100%);
        transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        z-index: 1001;
        box-shadow: 0 -10px 40px rgba(0,0,0,0.15);
    }
    .bottom-sheet.open { transform: translateY(0); }
    .sheet-handle {
        width: 40px; height: 5px;
        background: #e0e0e0;
        border-radius: 10px;
        margin: 0 auto 16px;
    }
    .sheet-title {
        font-size: 16px; font-weight: 700; color: #1a1a1a;
        margin-bottom: 16px; text-align: center;
    }
    .sheet-item {
        display: block; width: 100%;
        padding: 14px; text-align: left;
        font-size: 15px; font-weight: 500; color: #333;
        border: none; background: transparent;
        border-bottom: 1px solid #f0f0f0;
        font-family: inherit;
    }
    .sheet-item:last-child { border-bottom: none; }
    .sheet-item.selected {
        color: #7D5BA6;
        font-weight: 700;
        background: #fcfaff;
    }
    .bottom-sheet-overlay {
        display: none; position: fixed; inset: 0;
        background: rgba(0,0,0,0.4); z-index: 1000;
        backdrop-filter: blur(2px);
    }
    .bottom-sheet-overlay.active { display: block; }
}
</style>

<div class="filter-bar">
    <div class="filter-left">
@if(Auth::user()->isAdmin())
        <div class="dropdown-wrap" id="dropExportWrap">
            <button class="btn-tambah" id="btnExport" onclick="toggleDropdown('dropExport', this)" style="background:#B71C1C; border:none;">
                <i class="bi bi-file-earmark-excel-fill"></i>
                <span id="labelExport">Export Excel</span>
                <i class="bi bi-chevron-down" style="font-size:11px;"></i>
            </button>
            <div class="dropdown-menu-custom" id="dropExport">
                @if(isset($angkatanList))
                    @forelse($angkatanList as $ang)
                        <a href="{{ route('alumni.export-excel', ['angkatan' => $ang]) }}" class="dropdown-item-custom" style="text-decoration:none; display:block;">Angkatan {{ $ang }}</a>
                    @empty
                        <div class="dropdown-item-custom" style="color:#aaa; pointer-events:none;">Belum ada data</div>
                    @endforelse
                @else
                    <div class="dropdown-item-custom" style="color:#aaa; pointer-events:none;">Belum ada data</div>
                @endif
        

        
    </div>

    <div class="filter-right">
        @if(isset($slotRight))
            {!! $slotRight !!}
        @endif
                
            </div>
        </div>
        @endif
    </div>
</div>

<!-- Mobile Bottom Sheets -->
<div class="bottom-sheet-overlay" id="sheetOverlay" onclick="closeAllSheets()"></div>

<div class="bottom-sheet" id="sheetAngkatan">
    <div class="sheet-handle"></div>
    <div class="sheet-title">Pilih Tahun Angkatan</div>
    <button class="sheet-item {{ !$currentAngkatan ? 'selected' : '' }}" onclick="applySheetFilter('angkatan', '')">Semua</button>
    @foreach($angkatanList as $ang)
        <button class="sheet-item {{ $currentAngkatan == $ang ? 'selected' : '' }}" onclick="applySheetFilter('angkatan', '{{ $ang }}')">{{ $ang }}</button>
    @endforeach
</div>

@if(isset($jenisKelaminList))
<div class="bottom-sheet" id="sheetGender">
    <div class="sheet-handle"></div>
    <div class="sheet-title">Pilih Jenis Kelamin</div>
    <button class="sheet-item {{ !$currentGender ? 'selected' : '' }}" onclick="applySheetFilter('jenis_kelamin', '')">Semua</button>
    @foreach($jenisKelaminList as $jk)
        <button class="sheet-item {{ $currentGender == $jk ? 'selected' : '' }}" onclick="applySheetFilter('jenis_kelamin', '{{ $jk }}')">{{ $jk }}</button>
    @endforeach
</div>
@endif

<script>
    /* - DROPDOWN & BOTTOM SHEET IMPLEMENTATION - */
    let activeDropdown = null;

    function toggleDropdown(id, triggerEl) {
        const menu = document.getElementById(id);
        if (!menu) return;

        if (activeDropdown && activeDropdown !== menu) {
            closeDropdown(activeDropdown, 80);
        }

        if (menu.classList.contains('open')) {
            closeDropdown(menu, 100);
        } else {
            menu.classList.add('open');
            activeDropdown = menu;
        }
    }

    function closeDropdown(menu, delay = 100) {
        if (!menu) return;
        menu.classList.add('closing');
        setTimeout(() => {
            menu.classList.remove('open', 'closing');
            if (activeDropdown === menu) activeDropdown = null;
        }, delay);
    }

    // Close dropdown on outside click
    document.addEventListener('click', function(e) {
        if (activeDropdown && !e.target.closest('.dropdown-wrap')) {
            closeDropdown(activeDropdown, 100);
        }
    });

    function applyFilter(param, value, labelId, defaultLabel, dropId) {
        const menu = document.getElementById(dropId);
        if (menu) closeDropdown(menu, 80);

        const labelEl = document.getElementById(labelId);
        if (labelEl) labelEl.textContent = value || defaultLabel;

        const url = new URL(window.location.href);
        if (value) {
            url.searchParams.set(param, value);
        } else {
            url.searchParams.delete(param);
        }
        url.searchParams.delete('page');
        window.location.href = url.toString();
    }

    /* - MOBILE BOTTOM SHEET - */
    function openSheet(id) {
        document.getElementById(id)?.classList.add('open');
        document.getElementById('sheetOverlay')?.classList.add('active');
    }

    function closeAllSheets() {
        document.querySelectorAll('.bottom-sheet').forEach(s => s.classList.remove('open'));
        document.getElementById('sheetOverlay')?.classList.remove('active');
    }

    function applySheetFilter(param, value) {
        closeAllSheets();
        const url = new URL(window.location.href);
        if (value) { url.searchParams.set(param, value); }
        else { url.searchParams.delete(param); }
        url.searchParams.delete('page');
        window.location.href = url.toString();
    }

    // Responsive listener: replace dropdown buttons with bottom sheets on mobile
    function setupFilterButtons() {
        const btnAng = document.getElementById('btnAngkatan');
        const btnGender = document.getElementById('btnGender');
        if (window.innerWidth <= 768) {
            if (btnAng) {
                btnAng.onclick = function(e) {
                    e.stopPropagation();
                    openSheet('sheetAngkatan');
                };
            }
            if (btnGender) {
                btnGender.onclick = function(e) {
                    e.stopPropagation();
                    openSheet('sheetGender');
                };
            }
        } else {
            if (btnAng) {
                btnAng.onclick = function(e) {
                    toggleDropdown('dropAngkatan', this);
                };
            }
            if (btnGender) {
                btnGender.onclick = function(e) {
                    toggleDropdown('dropGender', this);
                };
            }
        }
    }

    setupFilterButtons();
    window.addEventListener('resize', setupFilterButtons);

    // Close sheet on overlay click
    document.getElementById('sheetOverlay')?.addEventListener('click', function(e) {
        if (e.target === this) closeAllSheets();
    });
</script>
