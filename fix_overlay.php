<?php
$alumni = 'resources/views/alumni/index.blade.php';

if (file_exists($alumni)) {
    $c = file_get_contents($alumni);
    
    // 1. Remove #btnHapusFoto from HTML
    $c = preg_replace('/<button type="button" id="btnHapusFoto"[^>]*>.*?<\/button>/is', '', $c);
    
    // 2. Add photo-overlay HTML right before the closing tag of .photo-square
    // The structure currently is:
    // <div class="photo-square" id="photoUploadTrigger">
    //     <div style="width:100%; height:100%; overflow:hidden; border-radius:14px;"> ... </div>
    // </div>
    $c = str_replace(
        '</style>',
        ".photo-overlay {\n    position: absolute;\n    inset: 0;\n    background: rgba(0,0,0,0.45);\n    border-radius: 14px;\n    display: flex;\n    align-items: center;\n    justify-content: center;\n    color: #fff;\n    font-size: 22px;\n    opacity: 0;\n    pointer-events: none;\n    transition: opacity 0.2s ease;\n    z-index: 5;\n}\n.photo-square.has-photo .photo-overlay { pointer-events: auto; }\n@media (hover: hover) and (pointer: fine) {\n    .photo-square.has-photo:hover .photo-overlay { opacity: 1; }\n}\n.photo-square.has-photo.tapped .photo-overlay { opacity: 1; }\n</style>",
        $c
    );
    
    // Actually, .photo-square closes at:
    //                                     </div>
    //                                 </div>
    // Let's use preg_replace to safely inject the overlay before the closing div of photoUploadTrigger
    $c = preg_replace(
        '/(<div class="photo-square" id="photoUploadTrigger">.*?)(<\/div>\s*<\/div>)/is',
        '$1<div class="photo-overlay" id="photoOverlay" onclick="hapusFotoProfil(event)"><i class="bi bi-trash-fill"></i></div>$2',
        $c
    );

    // 3. Replace JS logic
    $c = str_replace(
        "document.getElementById('btnHapusFoto').style.display = (!isViewMode) ? 'block' : 'none'; // tampilkan tombol hapus",
        "if(!isViewMode) document.getElementById('photoUploadTrigger').classList.add('has-photo'); else document.getElementById('photoUploadTrigger').classList.remove('has-photo');",
        $c
    );
    
    $c = str_replace(
        "document.getElementById('btnHapusFoto').style.display = 'none'; // sembunyikan jika tidak ada foto",
        "document.getElementById('photoUploadTrigger').classList.remove('has-photo');",
        $c
    );
    
    // In reader.onload
    $c = str_replace(
        "const btn = document.getElementById('btnHapusFoto');",
        "",
        $c
    );
    $c = str_replace(
        "if(btn) btn.style.display = 'flex';",
        "document.getElementById('photoUploadTrigger').classList.add('has-photo');",
        $c
    );
    
    // In hapusFotoProfil
    $c = str_replace(
        "document.getElementById('btnHapusFoto').style.display = 'none';",
        "document.getElementById('photoUploadTrigger').classList.remove('has-photo');",
        $c
    );

    // 4. Touch event listener logic (add right before closing script)
    $touchLogic = <<<JS
    
    // Touch Logic for mobile photo overlay
    const photoSquare = document.getElementById('photoUploadTrigger');
    if (photoSquare) {
        photoSquare.addEventListener('click', function(e) {
            if (window.matchMedia('(hover: none)').matches && this.classList.contains('has-photo')) {
                // If it's a tap on mobile and has photo, don't trigger file input yet if it's not tapped
                if (!this.classList.contains('tapped')) {
                    e.preventDefault();
                    e.stopPropagation();
                    this.classList.add('tapped');
                }
            }
        });
        
        document.addEventListener('click', function(e) {
            if (photoSquare && !photoSquare.contains(e.target)) {
                photoSquare.classList.remove('tapped');
            }
        });
    }

JS;
    $c = str_replace('</script>', $touchLogic . "</script>", $c);

    file_put_contents($alumni, $c);
}

// ADMIN
$admin = 'resources/views/admin/index.blade.php';

if (file_exists($admin)) {
    $a = file_get_contents($admin);
    
    // 1. Remove #btnHapusFoto from HTML
    $a = preg_replace('/<button type="button" class="profile-badge-btn badge-hapus" id="btnHapusFoto"[^>]*>.*?<\/button>/is', '', $a);
    
    // 2. Add CSS
    $a = str_replace(
        '</style>',
        ".photo-overlay {\n    position: absolute;\n    inset: 0;\n    background: rgba(0,0,0,0.45);\n    border-radius: 14px;\n    display: flex;\n    align-items: center;\n    justify-content: center;\n    color: #fff;\n    font-size: 22px;\n    opacity: 0;\n    pointer-events: none;\n    transition: opacity 0.2s ease;\n    z-index: 5;\n}\n.photo-square.has-photo .photo-overlay { pointer-events: auto; }\n@media (hover: hover) and (pointer: fine) {\n    .photo-square.has-photo:hover .photo-overlay { opacity: 1; }\n}\n.photo-square.has-photo.tapped .photo-overlay { opacity: 1; }\n</style>",
        $a
    );
    
    // Add photo-overlay HTML
    $a = preg_replace(
        '/(<div class="photo-square" id="photoUploadTrigger">.*?)(<\/div>\s*<\/div>)/is',
        '$1<div class="photo-overlay" id="photoOverlay" onclick="hapusFotoProfil(event)"><i class="bi bi-trash-fill"></i></div>$2',
        $a
    );

    // 3. Replace JS logic
    $a = str_replace(
        "document.getElementById('btnHapusFoto').style.display = 'block';",
        "document.getElementById('photoUploadTrigger').classList.add('has-photo');",
        $a
    );
    
    $a = str_replace(
        "document.getElementById('btnHapusFoto').style.display = 'none';",
        "document.getElementById('photoUploadTrigger').classList.remove('has-photo');",
        $a
    );
    
    $a = str_replace(
        "if(btn) btn.style.display = 'flex';",
        "document.getElementById('photoUploadTrigger').classList.add('has-photo');",
        $a
    );
    $a = str_replace("const btn = document.getElementById('btnHapusFoto');", "", $a);

    // Touch event logic
    $a = str_replace('</script>', $touchLogic . "</script>", $a);

    file_put_contents($admin, $a);
}

echo "Overlay logic completed.\n";
?>
