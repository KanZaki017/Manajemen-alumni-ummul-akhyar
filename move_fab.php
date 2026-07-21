<?php
$content = file_get_contents('resources/views/admin/index.blade.php');

// Extract FAB
$fabPattern = '/<!-- FAB Button -->\s*@if\(Auth::guard\(\'web\'\)->check\(\) && Auth::user\(\)->isSuperAdmin\(\)\)\s*<button onclick="openAdminModal\(\'add\'\)" class="fab-btn" .*?<\/button>\s*@endif/s';
if (preg_match($fabPattern, $content, $matches)) {
    $fabCode = $matches[0];
    // Remove it from current location
    $content = str_replace($fabCode, '', $content);
    // Put it before </body>
    $content = str_replace('</body>', $fabCode . "\n</body>", $content);
    file_put_contents('resources/views/admin/index.blade.php', $content);
    echo "FAB moved.";
} else {
    echo "FAB pattern not found.";
}
?>
