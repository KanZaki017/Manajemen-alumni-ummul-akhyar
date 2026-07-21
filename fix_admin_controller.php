<?php
$file = 'app/Http/Controllers/AdminController.php';
if (file_exists($file)) {
    $c = file_get_contents($file);
    $old = "        \$superAdmins = User::whereIn('role', ['super_admin', 'superadmin'])\n                      ->orderBy('nama', 'asc')\n                      ->get();\n                      \n        \$admins = User::whereIn('role', ['admin', 'administrator'])\n                      ->orderBy('nama', 'asc')\n                      ->get();\n                      \n        return view('admin.index', compact('superAdmins', 'admins'));";
    
    $new = "        \$semuaPengelola = User::admins()\n                      ->orderByRaw(\"CASE WHEN LOWER(TRIM(role)) IN ('super_admin', 'superadmin') THEN 0 ELSE 1 END\")\n                      ->orderBy('nama', 'asc')\n                      ->get();\n                      \n        return view('admin.index', compact('semuaPengelola'));";
    
    $c = str_replace($old, $new, $c);
    file_put_contents($file, $c);
}

$file2 = 'resources/views/admin/index.blade.php';
if (file_exists($file2)) {
    $c2 = file_get_contents($file2);
    $old2 = "                        @php\n                          \$semuaPengelola = \$superAdmins->merge(\$admins);\n                        @endphp\n";
    $c2 = str_replace($old2, "", $c2);
    file_put_contents($file2, $c2);
}

echo "AdminController and view updated.\n";
?>
