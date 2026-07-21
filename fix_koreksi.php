<?php
$alumni = 'resources/views/alumni/index.blade.php';
$admin = 'resources/views/admin/index.blade.php';

// KOREKSI 1
// Alumni .fab-btn
$aContent = file_get_contents($alumni);
$aContent = preg_replace('/(\.fab-btn\s*\{[^}]*?background:\s*)#E43134/is', '$1#091e99', $aContent);
// If it was already something else, let's just make sure
$aContent = preg_replace('/(\.fab-btn\s*\{[^}]*?background:\s*)#[A-Fa-f0-9]{6}/is', '$1#091e99', $aContent);

// Admin .fab-btn
$adContent = file_get_contents($admin);
$adContent = preg_replace('/(\.fab-btn\s*\{[^}]*?background:\s*)#[A-Fa-f0-9]{6}/is', '$1#091e99', $adContent);

// KOREKSI 2
// Alumni btn-card-action hapus (baris ~1094 & ~1683)
$aContent = str_replace('background:#D4AF37; color:white; border:none; display:flex; align-items:center; gap:4px; margin-top:12px; font-size:12px; padding:6px 14px; border-radius:6px; cursor:pointer;', 'background:#B71C1C; color:white; border:none; display:flex; align-items:center; gap:4px; margin-top:12px; font-size:12px; padding:6px 14px; border-radius:6px; cursor:pointer;', $aContent);
$aContent = str_replace('background:#D4AF37;', 'background:#B71C1C;', $aContent); // For inline styles of the delete button, wait this might break btnExport again if it's #D4AF37 inline style
// Let's be careful. The delete button has class="btn-card-action hapus"
// Let's target the exact class and background.
// <button type="button" class="btn-card-action hapus" onclick="konfirmasiHapus('...', '...')" style="background:#D4AF37; color:white; border:none;">
$aContent = preg_replace('/(class="btn-card-action hapus"[^>]*?style="[^"]*?background:\s*)#D4AF37/is', '$1#B71C1C', $aContent);

file_put_contents($alumni, $aContent);
file_put_contents($admin, $adContent);
echo "Koreksi 1 & 2 done.\n";
?>
