<style>
/* ===== DELETE MODAL ===== */
.modal-backdrop-custom {
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0);
    backdrop-filter: blur(0px);
    z-index: 5000;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: background 0.2s ease, backdrop-filter 0.2s ease;
    pointer-events: none;
}

.modal-backdrop-custom.active {
    background: rgba(0,0,0,0.4);
    backdrop-filter: blur(5px);
    pointer-events: all;
}

.modal-box {
    background: #fff;
    border-radius: 16px;
    max-width: 440px;
    width: 90%;
    box-shadow: 0 10px 40px rgba(0,0,0,0.15);
    transform: scale(0.95);
    opacity: 0;
    transition: transform 0.2s ease-out, opacity 0.2s ease;
    overflow: hidden; /* Prevent header gradient from overflowing radius */
}

.modal-backdrop-custom.active .modal-box {
    transform: scale(1);
    opacity: 1;
}

.modal-box.closing {
    transform: scale(0.9) translateY(12px) !important;
    opacity: 0 !important;
    transition: transform 0.2s ease, opacity 0.2s ease !important;
}

/* HEADER */
.modal-header-custom {
    background: linear-gradient(135deg, #091e99, #b71c1c);
    padding: 24px;
    border-bottom: 1px solid #d0dbe3;
}
.modal-title-custom {
    color: #fff;
    font-weight: 750;
    font-size: 24px;
    text-align: center;
    margin: 0;
}

/* BODY */
.modal-body-custom {
    padding: 32px 24px;
    text-align: center;
    background: #fff;
}
.modal-icon { font-size: 52px; color: #B71C1C; margin-bottom: 12px; }
.modal-subtitle { font-size: 14px; color: #666; line-height: 1.6; margin: 0; }
.modal-subtitle strong { color: #B71C1C; }

/* FOOTER */
.modal-footer-custom {
    padding: 16px 24px;
    border-top: 1px solid #e2e8f0;
    background: #f8fafc;
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 12px;
}

.btn-modal-action {
    padding: 10px 20px;
    border-radius: 10px;
    font-weight: 600;
    font-size: 14px;
    cursor: pointer;
    font-family: inherit;
    transition: filter 0.15s, transform 0.15s, box-shadow 0.15s;
    text-align: center;
    width: 100%;
    box-sizing: border-box;
    display: block;
}

.btn-modal-hapus {
    background: #B71C1C;
    color: #fff;
}
.btn-modal-hapus:hover { filter: brightness(1.1); box-shadow: 0 4px 16px rgba(183, 28, 28, 0.4); }
.btn-modal-hapus:active { transform: scale(0.95); }

.btn-secondary-action {
    background: transparent;
    color: #334155;
    border: 1px solid #94a3b8;
    box-sizing: border-box;
}
.btn-secondary-action:hover { background: #f1f5f9; filter: brightness(0.97); }
.btn-secondary-action:active { transform: scale(0.95); }
</style>

<div class="modal-backdrop-custom" id="{{ $deleteModalId }}">
    <div class="modal-box" id="{{ $deleteModalId }}Box">
        <div class="modal-header-custom">
            <h2 class="modal-title-custom">Hapus Data</h2>
        </div>
        <div class="modal-body-custom">
            <div class="modal-icon"><i class="bi bi-trash3-fill"></i></div>
            <div class="modal-subtitle">
                Anda yakin ingin menghapus data <strong id="{{ $deleteNamaId }}">?"</strong>?<br>
                Tindakan ini tidak dapat dibatalkan.
            </div>
        </div>
        <div class="modal-footer-custom">
            <button type="button" class="btn-modal-action btn-secondary-action" onclick="{!! $cancelFn !!}">Batal</button>
            <form id="{{ $deleteModalId }}Form" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-modal-action btn-modal-hapus" id="{{ $confirmBtnId }}">Hapus</button>
            </form>
        </div>
    </div>
</div>
