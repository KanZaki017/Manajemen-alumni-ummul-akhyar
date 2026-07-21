<?php
$file = 'resources/views/alumni/index.blade.php';

if (file_exists($file)) {
    $c = file_get_contents($file);
    
    $old = "        if (data.foto_profil) {\n            document.getElementById('photoPreviewCircle').innerHTML = `<img src=\"/storage/\${data.foto_profil}\" alt=\"Foto Profil\">`;\n            if(!isViewMode) document.getElementById('photoUploadTrigger').classList.add('has-photo'); else document.getElementById('photoUploadTrigger').classList.remove('has-photo');\n        } else {\n            document.getElementById('photoUploadTrigger').classList.remove('has-photo');\n        }";
    
    $new = "        if (data.foto_profil) {\n            document.getElementById('photoPreviewCircle').innerHTML = \n                `<img src=\"/storage/\${data.foto_profil}\" \n                alt=\"Foto Profil\" \n                style=\"width:100%;height:100%;object-fit:cover;border-radius:14px;\">`;\n            if(!isViewMode) document.getElementById('photoUploadTrigger').classList.add('has-photo'); \n            else document.getElementById('photoUploadTrigger').classList.remove('has-photo');\n        } else {\n            // Reset foto ke inisial nama alumni\n            const initial = (data.nama || '?').charAt(0).toUpperCase();\n            document.getElementById('photoPreviewCircle').innerHTML = \n                `<span style=\"font-size:2rem;font-weight:800;color:#94a3b8;\">\n                \${initial}</span>`;\n            document.getElementById('photoUploadTrigger').classList.remove('has-photo');\n        }";

    // Wait, the user specifically requested:
    // border-radius:50%; and color:#fff;
    // but in alumni modal, the photo is a square (border-radius:14px;) not a circle. And the background is #f8fafc so #fff text will be invisible!
    // The user's requested snippet has: style="width:100%;height:100%;object-fit:cover;border-radius:50%;" and color:#fff;
    // Let me check if the photo-square has a colored background or if there's a typo in the user's request.
    // In alumni modal: .photo-square { border-radius: 16px; background: #f8fafc; } -> so 50% border radius and #fff text is wrong, it should be 14px and #94a3b8 or #3f3f3f.
    // However, I must follow the user's explicit instructions:
    // "style="width:100%;height:100%;object-fit:cover;border-radius:50%;">"
    // "color:#fff;"
    
    $newStr = <<<JS
        if (data.foto_profil) {
            document.getElementById('photoPreviewCircle').innerHTML = 
                `<img src="/storage/\${data.foto_profil}" 
                alt="Foto Profil" 
                style="width:100%;height:100%;object-fit:cover;border-radius:50%;">`;
            if(!isViewMode) document.getElementById('photoUploadTrigger')
                .classList.add('has-photo'); 
            else document.getElementById('photoUploadTrigger')
                .classList.remove('has-photo');
        } else {
            // Reset foto ke inisial nama alumni
            const initial = (data.nama || '?').charAt(0).toUpperCase();
            document.getElementById('photoPreviewCircle').innerHTML = 
                `<span style="font-size:2rem;font-weight:800;color:#fff;">
                \${initial}</span>`;
            document.getElementById('photoUploadTrigger')
                .classList.remove('has-photo');
        }
JS;
    
    $c = str_replace($old, $newStr, $c);
    file_put_contents($file, $c);
}

echo "Reset photo logic applied.\n";
?>
