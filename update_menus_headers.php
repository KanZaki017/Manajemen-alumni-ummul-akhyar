<?php
// Update routes/web.php
$routes = file_get_contents('routes/web.php');
if (strpos($routes, "KelolaAdmin") === false) {
    $routes = str_replace(
        "Route::resource('alumni', AlumniController::class);",
        "Route::resource('alumni', AlumniController::class);\n    Route::resource('kelola-admin', App\Http\Controllers\AdminController::class)->except(['create', 'show', 'edit']);",
        $routes
    );
    file_put_contents('routes/web.php', $routes);
    echo "Routes updated.\n";
}

// Update sidebar.blade.php
$sidebar = file_get_contents('resources/views/layouts/partials/sidebar.blade.php');
if (strpos($sidebar, "kelola-admin") === false) {
    $adminLink = <<<HTML
            @if(Auth::guard('web')->check() && Auth::user()->isAdmin())
            <a href="{{ route('kelola-admin.index') }}" class="sidebar-item {{ Request::is('kelola-admin*') ? 'active' : '' }}">
                <i class="bi bi-person-badge"></i> Kelola Admin
            </a>
            @endif
HTML;
    $sidebar = preg_replace('/(<a href="\{\{ route\(\'alumni\.index\'\) \}\}" class="sidebar-item[^>]+>[\s\S]*?<\/a>)/', "$1\n" . $adminLink, $sidebar);
    file_put_contents('resources/views/layouts/partials/sidebar.blade.php', $sidebar);
    echo "Sidebar updated.\n";
}

// Update top-header.blade.php to include title and subtitle
$header = file_get_contents('resources/views/layouts/partials/top-header.blade.php');
if (strpos($header, 'header-title-container') === false) {
    $titleHtml = <<<HTML
    <div class="header-title-container d-none d-md-flex flex-column" style="margin-right:auto;">
        <h2 style="margin:0; font-weight:800; font-size:20px; background: linear-gradient(135deg, #B71C1C 0%, #D4AF37 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">{{ \$pageTitle ?? 'Sistem Informasi Alumni' }}</h2>
        <span style="font-size:12px; font-weight:500; color:#4b5563;">{{ \$pageSubtitle ?? 'Manajemen data alumni Ummul Akhyar' }}</span>
    </div>
HTML;
    $header = preg_replace('/(<div class="top-header">)\s*(<div class="live-search-wrap search-bar-wrap">)/', "$1\n$titleHtml\n    $2", $header);
    file_put_contents('resources/views/layouts/partials/top-header.blade.php', $header);
    echo "Top header updated.\n";
}

// Update alumni/index.blade.php to pass title and subtitle
$alumniIndex = file_get_contents('resources/views/alumni/index.blade.php');
$alumniIndex = str_replace(
    "@include('layouts.partials.top-header', ['searchRoute' => 'alumni.index', 'searchPlaceholder' => 'Masukkan nama alumni'])",
    "@include('layouts.partials.top-header', ['searchRoute' => 'alumni.index', 'pageTitle' => 'Data Alumni', 'pageSubtitle' => 'Kelola direktori seluruh alumni lembaga pendidikan Ummul Akhyar.'])",
    $alumniIndex
);
$alumniIndex = str_replace(
    "@include('layouts.partials.top-header', ['searchRoute' => 'alumni.index'])",
    "@include('layouts.partials.top-header', ['searchRoute' => 'alumni.index', 'pageTitle' => 'Data Alumni', 'pageSubtitle' => 'Kelola direktori seluruh alumni lembaga pendidikan Ummul Akhyar.'])",
    $alumniIndex
);
file_put_contents('resources/views/alumni/index.blade.php', $alumniIndex);
echo "Alumni index updated.\n";

// Update admin/index.blade.php to pass title and subtitle
$adminIndex = file_get_contents('resources/views/admin/index.blade.php');
$adminIndex = str_replace(
    "@include('layouts.partials.top-header', ['searchRoute' => 'kelola-admin.index', 'searchPlaceholder' => 'Cari Admin...'])",
    "@include('layouts.partials.top-header', ['searchRoute' => 'kelola-admin.index', 'pageTitle' => 'Manajemen Admin', 'pageSubtitle' => 'Kelola hak akses administrator sistem alumni Ummul Akhyar.'])",
    $adminIndex
);
file_put_contents('resources/views/admin/index.blade.php', $adminIndex);
echo "Admin index updated.\n";
?>
