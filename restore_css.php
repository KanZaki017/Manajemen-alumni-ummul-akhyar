<?php
$file = 'resources/views/alumni/index.blade.php';
$content = file_get_contents($file);

$missingCSS = <<<CSS
        /* ===== MOBILE RESPONSIVE (<= 768px) ===== */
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
        input:checked + .slider { background-color: #7D5BA6; }
        input:checked + .slider:before { transform: translateX(20px); }
  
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
  
        .alumni-modal-footer .btn-modal-action {
            flex: 1;
            justify-content: center;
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
            background: transparent;
            color: #334155;
            border: 1px solid rgba(0,0,0,0.2);
        }

CSS;

$content = str_replace('/* ===== MOBILE (<= 768px) ===== */', $missingCSS . "\n/* ===== MOBILE (<= 768px) ===== */", $content);

file_put_contents($file, $content);
echo "Restored missing CSS.";
?>
