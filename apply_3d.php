<?php
$content = file_get_contents('resources/views/layouts/partials/sidebar.blade.php');

// 1. Remove duplicate username
$content = preg_replace('/<div class="profile-username">\{\{ Auth::user\(\)->nama \?\? Auth::user\(\)->username \}\}<\/div>/', '', $content);

// 2. Enlarge Logo
$content = preg_replace('/(\.sidebar-brand-logo \{[\s\S]*?width:\s*)45px(;[\s\S]*?height:\s*)45px/', '${1}65px${2}65px', $content);

// 3. Add drop-shadow to logo
$content = preg_replace('/(\.sidebar-brand-logo \{[\s\S]*?object-fit: contain;)/', "$1\n        filter: drop-shadow(2px 4px 6px rgba(0,0,0,0.4));", $content);

// 4. Enlarge Text and add 3D text shadow
$content = preg_replace('/(\.sidebar-brand-text \{[\s\S]*?font-size:\s*)16px(;)/', "${1}20px${2}\n        text-shadow: 1px 1px 0px #b12224, 2px 2px 0px #8b1c1e, 3px 3px 6px rgba(0,0,0,0.6);", $content);

// 5. Add box-shadow below header
$content = preg_replace('/(\.sidebar-brand-header \{[\s\S]*?border-bottom: 1px solid rgba\(255,255,255,0\.2\);)/', "$1\n        box-shadow: 0 6px 15px -4px rgba(0, 0, 0, 0.4);", $content);

// 6. Update max-width for tablet mini mode so larger text doesn't get clipped
$content = preg_replace('/(\.sidebar\.tablet-expanded \.sidebar-brand-text \{ opacity: 1; max-width:\s*)120px(;\s*\})/', '${1}160px$2', $content);
$content = preg_replace('/(\.sidebar-brand-text \{[\s\S]*?max-width:\s*)120px(;)/', '${1}160px$2', $content);

file_put_contents('resources/views/layouts/partials/sidebar.blade.php', $content);
echo "Changes applied.\n";
?>
