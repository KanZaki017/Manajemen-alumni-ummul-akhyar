<?php
$content = file_get_contents('resources/views/layouts/partials/sidebar.blade.php');
$search = <<<CSS
        .sidebar.tablet-expanded .nav-item-logout .nav-item { padding: 0.85rem 1.5rem; border-radius: 0 50px 50px 0; justify-content: flex-start; width: auto; }
    }
CSS;
$replace = <<<CSS
        .sidebar.tablet-expanded .nav-item-logout .nav-item { padding: 0.85rem 1.5rem; border-radius: 0 50px 50px 0; justify-content: flex-start; width: auto; }
        .profile-badge-btn { display: none; }
        .sidebar.tablet-expanded .profile-badge-btn { display: flex; }
    }
CSS;
$content = str_replace($search, $replace, $content);
file_put_contents('resources/views/layouts/partials/sidebar.blade.php', $content);
echo "Sidebar CSS updated.";
?>
