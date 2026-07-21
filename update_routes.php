<?php
$file = 'routes/web.php';

if (file_exists($file)) {
    $c = file_get_contents($file);
    
    // Remove from auth:web,alumni group
    $c = str_replace("    Route::resource('kelola-admin', App\Http\Controllers\AdminController::class)->except(['create', 'show', 'edit']);\n", "", $c);
    
    // Add new group
    $newGroup = "\n// Admin Only Routes\nRoute::middleware(['auth:web'])->group(function () {\n    Route::resource('kelola-admin', App\Http\Controllers\AdminController::class)->except(['create', 'show', 'edit']);\n});\n";
    $c .= $newGroup;
    
    file_put_contents($file, $c);
}

echo "Routes updated.\n";
?>
