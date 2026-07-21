<?php
$file = 'resources/views/alumni/index.blade.php';

if (file_exists($file)) {
    $c = file_get_contents($file);
    
    $old = "date('d F Y', strtotime(\$alumni->tanggal_lahir))";
    $new = "\Carbon\Carbon::parse(\$alumni->tanggal_lahir)->locale('id')->translatedFormat('d F Y')";
    
    $c = str_replace($old, $new, $c);
    file_put_contents($file, $c);
}
echo "Date localized.\n";
?>
