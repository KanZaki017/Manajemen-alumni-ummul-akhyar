<?php
$alumni = 'resources/views/alumni/index.blade.php';

if (file_exists($alumni)) {
    $c = file_get_contents($alumni);
    
    // Fix all btnHapusFoto null references
    $c = preg_replace(
        '/document\.getElementById\(\'btnHapusFoto\'\)\.style\.display\s*=\s*\(\!isViewMode\)\s*\?\s*\'block\'\s*:\s*\'none\';\s*\/\/.*?\n/is',
        "if(!isViewMode) { document.getElementById('photoUploadTrigger').classList.add('has-photo'); } else { document.getElementById('photoUploadTrigger').classList.remove('has-photo'); }\n",
        $c
    );
    
    $c = preg_replace(
        '/document\.getElementById\(\'btnHapusFoto\'\)\.style\.display\s*=\s*\'none\';.*?\n/is',
        "document.getElementById('photoUploadTrigger').classList.remove('has-photo');\n",
        $c
    );
    
    $c = preg_replace(
        '/const btn\s*=\s*document\.getElementById\(\'btnHapusFoto\'\);\s*\n/is',
        "",
        $c
    );
    
    $c = preg_replace(
        '/if\s*\(btn\)\s*btn\.style\.display\s*=\s*\'flex\';/is',
        "document.getElementById('photoUploadTrigger').classList.add('has-photo');",
        $c
    );

    file_put_contents($alumni, $c);
}

// ADMIN
$admin = 'resources/views/admin/index.blade.php';

if (file_exists($admin)) {
    $a = file_get_contents($admin);
    
    $a = preg_replace(
        '/document\.getElementById\(\'btnHapusFoto\'\)\.style\.display\s*=\s*\'flex\';/is',
        "document.getElementById('photoUploadTrigger').classList.add('has-photo');",
        $a
    );
    
    $a = preg_replace(
        '/document\.getElementById\(\'btnHapusFoto\'\)\.style\.display\s*=\s*\'none\';/is',
        "document.getElementById('photoUploadTrigger').classList.remove('has-photo');",
        $a
    );
    
    $a = preg_replace(
        '/if\s*\(e\.target\.closest\(\'#btnHapusFoto\'\)\)\s*return;/is',
        "if(e.target.closest('#photoOverlay')) return;",
        $a
    );

    file_put_contents($admin, $a);
}

echo "JS errors fixed.\n";
?>
