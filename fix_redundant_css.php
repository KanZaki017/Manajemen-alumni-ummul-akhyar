<?php
$alumni = 'resources/views/alumni/index.blade.php';

if (file_exists($alumni)) {
    $c = file_get_contents($alumni);
    
    // Remove all instances of the injected block
    $block = ".photo-overlay {\n    position: absolute;\n    inset: 0;\n    background: rgba(0,0,0,0.45);\n    border-radius: 14px;\n    display: flex;\n    align-items: center;\n    justify-content: center;\n    color: #fff;\n    font-size: 22px;\n    opacity: 0;\n    pointer-events: none;\n    transition: opacity 0.2s ease;\n    z-index: 5;\n}\n.photo-square.has-photo .photo-overlay { pointer-events: auto; }\n@media (hover: hover) and (pointer: fine) {\n    .photo-square.has-photo:hover .photo-overlay { opacity: 1; }\n}\n.photo-square.has-photo.tapped .photo-overlay { opacity: 1; }\n";
    $c = str_replace($block, "", $c);
    
    // Add it only once at the very first </style>
    $pos = strpos($c, '</style>');
    if ($pos !== false) {
        $c = substr_replace($c, $block . "</style>", $pos, 8);
    }
    
    // Also remove pointer-events: none; from the CSS if it's there? The user specifically requested pointer-events: none;. 
    // Yes, the user's CSS has pointer-events: none; 
    
    // Also fix hapusFotoProfil(event) back to hapusFotoProfil() in alumni just to be safe
    $c = str_replace('onclick="hapusFotoProfil(event)"', 'onclick="hapusFotoProfil()"', $c);
    
    file_put_contents($alumni, $c);
}

// ADMIN
$admin = 'resources/views/admin/index.blade.php';

if (file_exists($admin)) {
    $a = file_get_contents($admin);
    
    $block = ".photo-overlay {\n    position: absolute;\n    inset: 0;\n    background: rgba(0,0,0,0.45);\n    border-radius: 14px;\n    display: flex;\n    align-items: center;\n    justify-content: center;\n    color: #fff;\n    font-size: 22px;\n    opacity: 0;\n    pointer-events: none;\n    transition: opacity 0.2s ease;\n    z-index: 5;\n}\n.photo-square.has-photo .photo-overlay { pointer-events: auto; }\n@media (hover: hover) and (pointer: fine) {\n    .photo-square.has-photo:hover .photo-overlay { opacity: 1; }\n}\n.photo-square.has-photo.tapped .photo-overlay { opacity: 1; }\n";
    $a = str_replace($block, "", $a);
    
    $pos = strpos($a, '</style>');
    if ($pos !== false) {
        $a = substr_replace($a, $block . "</style>", $pos, 8);
    }
    
    file_put_contents($admin, $a);
}

echo "Cleaned up CSS injections.\n";
?>
