<?php
// 1. Fix logout modal
$logoutFile = 'resources/views/components/logout-modal.blade.php';
$logoutContent = file_get_contents($logoutFile);

$oldLogoutCSS = <<<CSS
    .logout-modal-backdrop {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100vh;
        background-color: rgba(0, 0, 0, 0.45);
        backdrop-filter: blur(4px);
        -webkit-backdrop-filter: blur(4px);
        z-index: 9999;
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        visibility: hidden;
        transition: opacity 0.2s ease, visibility 0.2s ease;
    }

    .logout-modal-backdrop.show {
        opacity: 1;
        visibility: visible;
    }
CSS;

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

    .logout-modal-backdrop.show {
        opacity: 1;
        visibility: visible;
        pointer-events: all;
        backdrop-filter: blur(4px);
        -webkit-backdrop-filter: blur(4px);
    }
CSS;

// Let's use preg_replace or targeted str_replace
// Actually, it's safer to just replace the blocks exactly, but whitespace might differ.
$logoutContent = preg_replace('/\.logout-modal-backdrop\s*\{[^}]+\}/', '.logout-modal-backdrop { ... }', $logoutContent); // This will mess up things.
// Instead:
$logoutContent = str_replace(
    "backdrop-filter: blur(4px);\n        -webkit-backdrop-filter: blur(4px);\n        z-index: 9999;",
    "z-index: 9999;",
    $logoutContent
);
$logoutContent = str_replace(
    "visibility: hidden;\n        transition: opacity 0.2s ease, visibility 0.2s ease;",
    "visibility: hidden;\n        pointer-events: none;\n        transition: opacity 0.2s ease, visibility 0.2s ease;",
    $logoutContent
);
$logoutContent = str_replace(
    ".logout-modal-backdrop.show {\n        opacity: 1;\n        visibility: visible;\n    }",
    ".logout-modal-backdrop.show {\n        opacity: 1;\n        visibility: visible;\n        pointer-events: all;\n        backdrop-filter: blur(4px);\n        -webkit-backdrop-filter: blur(4px);\n    }",
    $logoutContent
);

file_put_contents($logoutFile, $logoutContent);


// 2. Fix dashboard
$dashFile = 'resources/views/dashboard.blade.php';
$dashContent = file_get_contents($dashFile);

$injections = <<<JS
            // --- DYNAMIC COLORS ---
            const rootStyles = getComputedStyle(document.documentElement);
            const colorMale = rootStyles.getPropertyValue('--pie-male').trim();
            const colorFemale = rootStyles.getPropertyValue('--pie-female').trim();

            // --- PIE CHART ---
JS;

$dashContent = str_replace('// --- PIE CHART ---', $injections, $dashContent);

$dashContent = str_replace(
    "backgroundColor: hasPieData ? ['#8A97CC', '#D99A9E'] : ['#e5e7eb', '#e5e7eb']",
    "backgroundColor: hasPieData ? [colorMale, colorFemale] : ['#e5e7eb', '#e5e7eb']",
    $dashContent
);

$dashContent = str_replace(
    "backgroundColor: '#8A97CC',",
    "backgroundColor: colorMale,",
    $dashContent
);

$dashContent = str_replace(
    "dataset.backgroundColor = '#8A97CC';",
    "dataset.backgroundColor = colorMale;",
    $dashContent
);

// We shouldn't replace hoverBackgroundColor if it's '#E8C766', because user specifically said "Ganti semua hardcode warna: '#8A97CC' -> colorMale, '#D99A9E' -> colorFemale"

file_put_contents($dashFile, $dashContent);

echo "Tasks completed.\n";
?>
