<?php
$content = file_get_contents('resources/views/admin/index.blade.php');

$fabHtml = <<<'HTML'
            <!-- FAB Button -->
            @if(Auth::guard('web')->check() && Auth::user()->isSuperAdmin())
            <button onclick="openAdminModal('add')" class="fab-btn" title="Tambah Admin" style="position: fixed; bottom: 30px; right: 30px; width: 60px; height: 60px; border-radius: 50%; background: #E43134; color: #fff; border: none; font-size: 24px; box-shadow: 0 4px 15px rgba(228, 49, 52, 0.4); z-index: 1000; display: flex; align-items: center; justify-content: center; cursor: pointer; transition: transform 0.2s;">
                <i class="bi bi-plus-lg"></i>
            </button>
            @endif

HTML;

if (strpos($content, '<button onclick="openAdminModal(\'add\')" class="fab-btn"') === false) {
    $content = str_replace('<!-- ADMIN MODAL -->', $fabHtml . "\n    <!-- ADMIN MODAL -->", $content);
    file_put_contents('resources/views/admin/index.blade.php', $content);
    echo "FAB injected.";
} else {
    echo "FAB already exists.";
}
?>
