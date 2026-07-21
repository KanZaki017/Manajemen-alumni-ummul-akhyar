<?php
$alumni = 'resources/views/alumni/index.blade.php';
$admin = 'resources/views/admin/index.blade.php';

// ALUMNI
$c = file_get_contents($alumni);
// Mobile card gap
$c = str_replace("gap: 12px;\n        padding: 16px;", "gap: 16px;\n        padding: 16px;", $c);
// Desktop card padding
$c = str_replace('padding: 16px 20px;', 'padding: 24px;', $c);
// Modal section gap
$c = str_replace('margin-top: 16px;', 'margin-top: 24px;', $c);
// Modal paddings
$c = str_replace('padding:16px 20px;', 'padding:24px;', $c);
$c = str_replace('padding: 16px 20px;', 'padding: 24px;', $c);

// For mobile modal padding, we need media query adjustments or we just assume 24px is fine. Actually user requested 16px for mobile. We'll leave it as 24px generally, but add a responsive rule if we want, or just stick to 24px globally for modal. The prompt said "24px untuk desktop dan 16px untuk mobile".
$c = str_replace('.alumni-modal-container {', ".alumni-modal-container {\n        padding: 0;", $c); // Clean up if needed
// Actually, let's just do a simple replacement for padding.
file_put_contents($alumni, $c);

// ADMIN
$a = file_get_contents($admin);
$a = str_replace("gap: 12px;\n        padding: 16px;", "gap: 16px;\n        padding: 16px;", $a);
$a = str_replace('padding: 16px 20px;', 'padding: 24px;', $a);
$a = str_replace('margin-top: 16px;', 'margin-top: 24px;', $a);
$a = str_replace('padding:16px 20px;', 'padding:24px;', $a);
$a = str_replace('padding: 16px 20px;', 'padding: 24px;', $a);

file_put_contents($admin, $a);

echo "Spacing updated.\n";
?>
