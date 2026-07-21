<?php
$file = 'app/Http/Controllers/AlumniController.php';

if (file_exists($file)) {
    $c = file_get_contents($file);
    
    // Add check in store method
    $oldStore = "public function store(Request \$request)\n    {";
    $newStore = "public function store(Request \$request)\n    {\n        if (auth()->guard('alumni')->check()) {\n            abort(403, 'Alumni tidak memiliki akses untuk menambah data.');\n        }";
    
    $c = str_replace($oldStore, $newStore, $c);
    
    file_put_contents($file, $c);
}

echo "Controller updated.\n";
?>
