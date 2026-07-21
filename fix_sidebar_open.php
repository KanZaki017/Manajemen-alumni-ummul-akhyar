<?php
// 1. Update Sidebar JS
$sidebar = 'resources/views/layouts/partials/sidebar.blade.php';
if (file_exists($sidebar)) {
    $c = file_get_contents($sidebar);
    
    // Add to openSidebar
    $c = str_replace(
        "document.getElementById('sidebar').classList.add('open');",
        "document.getElementById('sidebar').classList.add('open');\n        document.body.classList.add('sidebar-open');",
        $c
    );
    
    // Add to closeSidebar
    $c = str_replace(
        "document.getElementById('sidebar').classList.remove('open');",
        "document.getElementById('sidebar').classList.remove('open');\n        document.body.classList.remove('sidebar-open');",
        $c
    );
    
    // Add to toggleTabletSidebar
    $c = str_replace(
        "sidebar.classList.add('tablet-expanded');\n            tabletExpanded = true;",
        "sidebar.classList.add('tablet-expanded');\n            document.body.classList.add('sidebar-open');\n            tabletExpanded = true;",
        $c
    );
    
    // Add to collapseSidebar
    $c = str_replace(
        "sidebar.classList.remove('tablet-expanded');\n        tabletExpanded = false;",
        "sidebar.classList.remove('tablet-expanded');\n        document.body.classList.remove('sidebar-open');\n        tabletExpanded = false;",
        $c
    );
    
    file_put_contents($sidebar, $c);
}

// 2. Add CSS to Alumni
$alumni = 'resources/views/alumni/index.blade.php';
if (file_exists($alumni)) {
    $c = file_get_contents($alumni);
    $css = <<<CSS
.sidebar-open .card-zone-4 {
    flex-direction: column;
}
.sidebar-open .card-zone-4 .btn-card-action {
    width: 100%;
    justify-content: center;
}
</style>
CSS;
    $c = preg_replace('/<\/style>/is', $css, $c, 1);
    file_put_contents($alumni, $c);
}

// 3. Add CSS to Admin
$admin = 'resources/views/admin/index.blade.php';
if (file_exists($admin)) {
    $c = file_get_contents($admin);
    $css = <<<CSS
.sidebar-open .card-zone-4 {
    flex-direction: column;
}
.sidebar-open .card-zone-4 .btn-card-action {
    width: 100%;
    justify-content: center;
}
</style>
CSS;
    $c = preg_replace('/<\/style>/is', $css, $c, 1);
    file_put_contents($admin, $c);
}

echo "Sidebar open fix applied.\n";
?>
