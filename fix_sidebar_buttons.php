<?php
$files = ['resources/views/alumni/index.blade.php', 'resources/views/admin/index.blade.php'];
foreach ($files as $file) {
    if (file_exists($file)) {
        $html = file_get_contents($file);
        $search = ".sidebar-open .card-zone-4 {\n    flex-direction: column;\n}\n.sidebar-open .card-zone-4 .btn-card-action {\n    width: 100%;\n    justify-content: center;\n}";
        $html = str_replace($search, '', $html);
        
        // Also try replacing with different line endings just in case
        $search2 = ".sidebar-open .card-zone-4 {\r\n    flex-direction: column;\r\n}\r\n.sidebar-open .card-zone-4 .btn-card-action {\r\n    width: 100%;\r\n    justify-content: center;\r\n}";
        $html = str_replace($search2, '', $html);
        
        file_put_contents($file, $html);
        echo "Updated $file\n";
    }
}
?>
