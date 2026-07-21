<?php
$alumni = 'resources/views/alumni/index.blade.php';
$admin = 'resources/views/admin/index.blade.php';

// --- ADMIN FILE FIXES ---
if (file_exists($admin)) {
    $c = file_get_contents($admin);
    
    // 1. Bug ikon hapus foto
    $c = str_replace('btn-hapus-foto', 'btn-floating-hapus', $c);
    
    // 2. Tombol simpan modal (btn-primary-action)
    // find the block for .btn-primary-action and replace its background colors.
    // In admin, user said background is #B71C1C. Let's find it.
    // It's safer to use regex to replace within the block, or just simple str_replace if unique enough.
    // Let's replace the block entirely or use preg_replace.
    $c = preg_replace('/(\.btn-primary-action\s*\{[^}]*?background:\s*)#B71C1C/is', '$1#091e99', $c);
    $c = preg_replace('/(\.btn-primary-action:hover\s*\{[^}]*?background:\s*)[^\s;]+/is', '$1#071677', $c);
    // Also fix box-shadow for btn-primary-action in admin if it's red-based
    $c = preg_replace('/(\.btn-primary-action\s*\{[^}]*?box-shadow:[^;]*?)rgba\(\s*183\s*,\s*28\s*,\s*28\s*,\s*0\.2\s*\)/is', '$1rgba(9, 30, 153, 0.2)', $c);
    
    // 3. Tombol FAB (fab-btn)
    $c = preg_replace('/(\.fab-btn\s*\{[^}]*?background:\s*)#E43134/is', '$1#091e99', $c);
    $c = preg_replace('/(\.fab-btn\s*\{[^}]*?box-shadow:[^;]*?)rgba\(\s*228\s*,\s*49\s*,\s*52\s*,\s*0\.4\s*\)/is', '$1rgba(9, 30, 153, 0.4)', $c);
    // And hover for fab-btn? Let's just do global replace for that specific rgba if it's there
    $c = str_replace('rgba(228, 49, 52, 0.4)', 'rgba(9, 30, 153, 0.4)', $c);
    
    // 4. Standardisasi Hapus (.btn-floating-hapus and .btn-card-action hapus)
    $c = preg_replace('/(\.btn-floating-hapus\s*\{[^}]*?background:\s*)#E43134/is', '$1#B71C1C', $c);
    $c = preg_replace('/(\.btn-floating-hapus\s*\{[^}]*?box-shadow:[^;]*?)rgba\(\s*228\s*,\s*49\s*,\s*52\s*,\s*0\.4\s*\)/is', '$1rgba(183, 28, 28, 0.4)', $c);
    
    // the inline style in admin cards: <button class="btn-card-action hapus" ... style="background:#E43134; color:white; border:none;">
    $c = str_replace('background:#E43134;', 'background:#B71C1C;', $c);
    $c = str_replace('background: #E43134;', 'background: #B71C1C;', $c);
    
    file_put_contents($admin, $c);
}

// --- ALUMNI FILE FIXES ---
if (file_exists($alumni)) {
    $c = file_get_contents($alumni);
    
    // 1. Tombol simpan modal (btn-primary-action)
    $c = str_replace('background: #7D5BA6;', 'background: #091e99;', $c);
    $c = str_replace('background:#7D5BA6;', 'background:#091e99;', $c);
    $c = str_replace('background: #6b4c91;', 'background: #071677;', $c);
    $c = str_replace('background:#6b4c91;', 'background:#071677;', $c);
    $c = str_replace('rgba(125, 91, 166, 0.2)', 'rgba(9, 30, 153, 0.2)', $c);
    $c = str_replace('rgba(125,91,166,0.2)', 'rgba(9,30,153,0.2)', $c);
    
    // 2. Tombol FAB (fab-btn)
    $c = preg_replace('/(\.fab-btn\s*\{[^}]*?background:\s*)#E43134/is', '$1#091e99', $c);
    $c = str_replace('rgba(228, 49, 52, 0.4)', 'rgba(9, 30, 153, 0.4)', $c);
    
    // 3. Tombol Download Excel
    // Find btnExport inline styles
    // <button type="button" class="btn-filter" id="btnExport" style="background:#B71C1C; color:#fff; border:none; ...">
    $c = str_replace('id="btnExport" style="background:#B71C1C; color:#fff;', 'id="btnExport" style="background:#D4AF37; color:#000;', $c);
    $c = str_replace('id="btnExport" style="background: #B71C1C; color: #fff;', 'id="btnExport" style="background: #D4AF37; color: #000;', $c);
    
    // btnDownloadConfirm
    // id="btnDownloadConfirm" style="... background:#B71C1C; color:#fff;"
    $c = preg_replace('/(id="btnDownloadConfirm"[^>]*?background:\s*)#B71C1C([^>]*?color:\s*)#fff/is', '$1#D4AF37$2#000', $c);
    // if color and background are ordered differently
    $c = preg_replace('/(id="btnDownloadConfirm".*?)background:\s*#B71C1C/is', '$1background:#D4AF37', $c);
    $c = preg_replace('/(id="btnDownloadConfirm".*?)color:\s*#fff/is', '$1color:#000', $c);
    $c = preg_replace('/(id="btnDownloadConfirm".*?)color:\s*white/is', '$1color:#000', $c);
    
    // $slotRight variable
    $c = str_replace('background:#B71C1C; color:#fff;', 'background:#D4AF37; color:#000;', $c);
    $c = str_replace('background: #B71C1C; color: #fff;', 'background: #D4AF37; color: #000;', $c);
    $c = str_replace('background-color:#B71C1C; color:#fff;', 'background-color:#D4AF37; color:#000;', $c);
    
    // 4. Standardisasi Hapus (.btn-floating-hapus and .btn-card-action hapus)
    $c = preg_replace('/(\.btn-floating-hapus\s*\{[^}]*?background:\s*)#E43134/is', '$1#B71C1C', $c);
    $c = str_replace('rgba(228, 49, 52, 0.4)', 'rgba(183, 28, 28, 0.4)', $c); // If any remaining
    
    $c = str_replace('background:#dc3545;', 'background:#B71C1C;', $c);
    $c = str_replace('background: #dc3545;', 'background: #B71C1C;', $c);
    
    file_put_contents($alumni, $c);
}
echo "Modifications executed.\n";
?>
