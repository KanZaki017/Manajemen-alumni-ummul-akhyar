<?php
$logoutFile = 'resources/views/components/logout-modal.blade.php';
$logoutContent = file_get_contents($logoutFile);

$newLogoutCSS = <<<CSS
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
CSS;

$mobileLogoutCSS = <<<CSS
        .logout-modal-backdrop {
            align-items: flex-end;
        }
CSS;

// First replacement (main CSS)
$logoutContent = preg_replace('/\.logout-modal-backdrop\s*\{\s*\.\.\.\s*\}/', $newLogoutCSS, $logoutContent, 1);

// Second replacement (mobile CSS)
$logoutContent = preg_replace('/\.logout-modal-backdrop\s*\{\s*\.\.\.\s*\}/', $mobileLogoutCSS, $logoutContent, 1);

file_put_contents($logoutFile, $logoutContent);
echo "Fixed CSS syntax.\n";
?>
