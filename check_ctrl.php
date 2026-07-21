<?php
// Make a GET request locally (if possible, but we don't have session). 
// Let's check the AlumniController exportPreview code.
$file = 'app/Http/Controllers/AlumniController.php';
echo file_get_contents($file);
?>
