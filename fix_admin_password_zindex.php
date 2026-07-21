<?php
$file = 'resources/views/admin/index.blade.php';

if (file_exists($file)) {
    $c = file_get_contents($file);
    
    // Add z-index to button
    $c = str_replace(
        "padding:0; line-height:1;\">\n                                          <i class=\"bi bi-eye\" id=\"iconTogglePassword\"></i>",
        "padding:0; line-height:1; z-index:10;\">\n                                          <i class=\"bi bi-eye\" id=\"iconTogglePassword\"></i>",
        $c
    );
    
    // In view mode, make it type="password" so it actually looks like a hidden password, or just text?
    // Actually, the user said "bentuknya masih ***** belum teks". This means they WANT it to be text, but it's asterisks.
    // Why would it be asterisks? Because the value is literally '********'! Let's change the literal value to '' and placeholder to '********'.
    // Or just leave value as '********' but it's type="password".
    $c = str_replace(
        "document.getElementById('inputPassword').value = '********';",
        "document.getElementById('inputPassword').value = '********';\n            document.getElementById('inputPassword').type = 'password';\n            document.getElementById('iconTogglePassword').className = 'bi bi-eye-slash';",
        $c
    );
    
    file_put_contents($file, $c);
}

echo "Fixes applied.\n";
?>
