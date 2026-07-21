<style>
        .logout-modal-backdrop {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100vh;
        background-color: rgba(0, 0, 0, 0.45);
        z-index: 9999;
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        visibility: hidden;
        pointer-events: none;
        transition: opacity 0.2s ease, visibility 0.2s ease;
    }

    .logout-modal-backdrop.show {
        opacity: 1;
        visibility: visible;
        pointer-events: all;
        backdrop-filter: blur(4px);
        -webkit-backdrop-filter: blur(4px);
    }

    .logout-modal-container {
        background-color: #ffffff;
        border-radius: 20px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
        width: 100%;
        max-width: 400px;
        padding: 32px 24px;
        text-align: center;
        transform: scale(0.9);
        transition: transform 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
        margin: 0 16px;
    }

    .logout-modal-backdrop.show .logout-modal-container {
        transform: scale(1);
    }

    .logout-modal-icon {
        width: 64px;
        height: 64px;
        background-color: #FCE8E8;
        color: #E43134;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 32px;
        margin-bottom: 24px;
    }

    .logout-modal-title {
        font-weight: 700;
        color: #1e293b;
        font-size: 22px;
        margin-bottom: 12px;
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    .logout-modal-desc {
        color: #64748b;
        font-size: 15px;
        line-height: 1.5;
        margin-bottom: 32px;
        font-weight: 400;
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    .logout-modal-actions {
        display: flex;
        gap: 12px;
    }

    .logout-btn {
        flex: 1;
        padding: 12px 0;
        border-radius: 12px;
        font-weight: 600;
        font-size: 15px;
        cursor: pointer;
        transition: all 0.2s ease;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    .logout-btn:active {
        transform: scale(0.95);
    }

    .logout-btn-cancel {
        background-color: #f8fafc;
        color: #334155;
        border: 1px solid #94a3b8;
    }

    .logout-btn-cancel:hover {
        background-color: #f1f5f9;
        filter: brightness(0.97);
    }

    .logout-btn-confirm {
        background-color: #E43134;
        color: #ffffff;
        border: none;
    }

    .logout-btn-confirm:hover {
        filter: brightness(1.1);
    }

    /* Mobile Responsive (Bottom Sheet) */
    @media (max-width: 576px) {
                .logout-modal-backdrop {
            align-items: flex-end;
        }

        .logout-modal-container {
            max-width: 100%;
            margin: 0 12px 12px 12px;
            border-radius: 24px 24px 16px 16px;
            padding: 32px 20px 24px 20px;
            transform: translateY(100%);
            transition: transform 0.3s cubic-bezier(0.25, 1, 0.5, 1);
        }

        .logout-modal-backdrop.show .logout-modal-container {
            transform: translateY(0);
        }

        .logout-modal-actions {
            flex-direction: column;
        }

        .logout-btn-confirm {
            order: 1;
        }

        .logout-btn-cancel {
            order: 2;
        }
    }
</style>

<div id="logoutModalBackdrop" class="logout-modal-backdrop">
    <div class="logout-modal-container">
        <div class="logout-modal-icon">
            <i class="bi bi-door-open"></i>
        </div>
        <h3 class="logout-modal-title">Keluar dari Sistem?</h3>
        <p class="logout-modal-desc">
            Apakah Anda yakin ingin mengakhiri sesi ini? Anda perlu login kembali untuk mengakses data alumni.
        </p>
        <div class="logout-modal-actions">
            <button type="button" class="logout-btn logout-btn-cancel" onclick="closeLogoutModal()">
                Batal
            </button>
            <button type="button" class="logout-btn logout-btn-confirm" onclick="processLogout()">
                Keluar
            </button>
        </div>
    </div>
</div>

<script>
    function openLogoutModal() {
        document.getElementById('logoutModalBackdrop').classList.add('show');
    }

    function closeLogoutModal() {
        document.getElementById('logoutModalBackdrop').classList.remove('show');
    }

    // Menutup modal jika area backdrop diklik (luar container)
    document.getElementById('logoutModalBackdrop').addEventListener('click', function(e) {
        if (e.target === this) {
            closeLogoutModal();
        }
    });

    async function processLogout() {
        // Tampilan loading pada tombol saat memproses
        const btn = document.querySelector('.logout-btn-confirm');
        const originalText = btn.innerHTML;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true" style="width: 1.2rem; height: 1.2rem;"></span> Keluar...';
        btn.disabled = true;

        try {
            // Mengambil CSRF token dari form logout (jika ada) atau tag meta
            let token = '';
            const csrfInput = document.querySelector('input[name="_token"]');
            const metaCsrf = document.querySelector('meta[name="csrf-token"]');
            
            if (csrfInput) {
                token = csrfInput.value;
            } else if (metaCsrf) {
                token = metaCsrf.content;
            }

            // 1. Lapor Server: Sistem meminta server mematikan/menghanguskan sesi
            await fetch('{{ route("logout") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': token,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({})
            });

            // 2. Hapus Tiket: Sistem menghapus cookies / local storage
            localStorage.clear();
            sessionStorage.clear();
            
            // 3. Usir (Redirect) & 4. Blokir Riwayat: Gunakan .replace() 
            // agar pengguna tidak bisa kembali menggunakan tombol 'Back'
            window.location.replace('{{ route("login") }}');
        } catch (error) {
            console.error('Terjadi kesalahan saat logout:', error);
            // Fallback jika terjadi masalah jaringan
            window.location.replace('{{ route("login") }}');
        }
    }
</script>
