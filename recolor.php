<?php
function replaceInFile($file, $replacements) {
    if (!file_exists($file)) return;
    $content = file_get_contents($file);
    foreach ($replacements as $pattern => $replacement) {
        $content = preg_replace($pattern, $replacement, $content);
    }
    file_put_contents($file, $content);
}

// 1. Sidebar
replaceInFile('resources/views/layouts/partials/sidebar.blade.php', [
    '/#E43134/' => '#B71C1C',
    '/#E6B03C/' => '#D4AF37',
    '/--sidebar-active-bg: #C8E1F1;/' => '--sidebar-active-bg: #D4AF37;',
    '/--sidebar-hover-bg: rgba\(200,225,241,0\.1\);/' => '--sidebar-hover-bg: rgba(212,175,55,0.15);',
    '/#03105B/' => '#B71C1C',
    '/#b12224/' => '#8b1515',
    '/#8b1c1e/' => '#5e0e0e'
]);

// 2. Dashboard
replaceInFile('resources/views/dashboard.blade.php', [
    '/#03105B/' => '#B71C1C'
]);

// 3. Alumni Index (Colors and Modal Buttons)
$indexReplacements = [
    '/#207245/' => '#B71C1C', // btn-tambah-data & btn-filter base
    '/#1d633c/' => '#8B1515', // hover
    '/#195734/' => '#5E0E0E', // active
    '/rgba\(32,114,69,0\.3\)/' => 'rgba(183,28,28,0.3)',
    
    // Action buttons in table/card
    '/#28a745/' => '#D4AF37', // Lihat (Green to Yellow)
    '/#ffc107/' => '#D4AF37', // Edit (Yellow remains Yellow)
    '/#dc3545/' => '#B71C1C', // Hapus (Red to Red Theme)
    
    // btn-secondary-action (Cancel)
    '/\.btn-secondary-action \{\s*background: #f1f5f9;\s*color: #475569;\s*border: none;\s*\}/' => 
    ".btn-secondary-action {\n                background: #f8fafc;\n                color: #334155;\n                border: 1px solid #e2e8f0;\n            }",
    '/\.btn-secondary-action:hover \{\s*background: #e2e8f0;\s*color: #1e293b;\s*\}/' => 
    ".btn-secondary-action:hover {\n                background: #f1f5f9;\n                filter: brightness(0.97);\n            }",
];
replaceInFile('resources/views/alumni/index.blade.php', $indexReplacements);

// 4. Delete Modal
$deleteModalReplacements = [
    '/#dc3545/' => '#B71C1C', // btn-modal-hapus base
    '/#c82333/' => '#8B1515', // btn-modal-hapus hover
    '/\.btn-modal-kembali \{\s*background: #f1f3f5;\s*color: #495057;\s*border: none;\s*\}/' => 
    ".btn-modal-kembali {\n            background: #f8fafc;\n            color: #334155;\n            border: 1px solid #e2e8f0;\n        }",
    '/\.btn-modal-kembali:hover \{\s*background: #e9ecef;\s*color: #212529;\s*\}/' => 
    ".btn-modal-kembali:hover {\n            background: #f1f5f9;\n            filter: brightness(0.97);\n        }"
];
replaceInFile('resources/views/layouts/partials/delete-modal.blade.php', $deleteModalReplacements);

// 5. Logout Modal
replaceInFile('resources/views/components/logout-modal.blade.php', [
    '/#03105B/' => '#B71C1C', // icon bg
    '/#C8E1F1/' => 'rgba(212,175,55,0.2)', // icon bg wrapper
    '/#2563eb/' => '#B71C1C', // btn-confirm base
    '/#1d4ed8/' => '#8B1515'  // btn-confirm hover
]);

// 6. Login Page
replaceInFile('resources/views/auth/login.blade.php', [
    '/#03105B/' => '#B71C1C',
    '/#020830/' => '#8B1515'
]);

echo "Theme colors applied globally.\n";
?>
