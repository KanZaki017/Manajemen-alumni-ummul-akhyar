<?php
// Just printing some context to make sure our regex or str_replace will be accurate
$alumniFile = 'resources/views/alumni/index.blade.php';
$adminFile = 'resources/views/admin/index.blade.php';

echo "=== ALUMNI ===\n";
exec("powershell -Command \"Get-Content -Path $alumniFile | Select-String -Pattern '\.btn-primary-action|#7D5BA6|#E43134|btnExport|btnDownloadConfirm|#dc3545|btn-hapus-foto|\.btn-floating-hapus' -Context 0,2\"");

echo "=== ADMIN ===\n";
exec("powershell -Command \"Get-Content -Path $adminFile | Select-String -Pattern '\.btn-primary-action|#B71C1C|#E43134|#dc3545|btn-hapus-foto|\.btn-floating-hapus' -Context 0,2\"");
?>
