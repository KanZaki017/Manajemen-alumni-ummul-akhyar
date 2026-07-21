<?php
$content = file_get_contents('app/Http/Controllers/AdminController.php');

$oldUpdate = <<<'PHP'
        if ($request->hasFile('foto_profil')) {
            if ($admin->foto_profil) {
                Storage::disk('public')->delete($admin->foto_profil);
            }
            $path = $request->file('foto_profil')->store('admin_photos', 'public');
            $validated['foto_profil'] = $path;
        } elseif ($request->input('hapus_foto') == '1') {
            if ($admin->foto_profil) {
                Storage::disk('public')->delete($admin->foto_profil);
            }
            $validated['foto_profil'] = null;
        }
PHP;

$newUpdate = <<<'PHP'
        if ($request->hasFile('foto_profil')) {
            if ($admin->foto_profil) {
                Storage::disk('public')->delete($admin->foto_profil);
            }
            $path = $request->file('foto_profil')->store('admin_photos', 'public');
            $validated['foto_profil'] = $path;
        } elseif ($request->input('hapus_foto') == '1') {
            if ($admin->foto_profil) {
                Storage::disk('public')->delete($admin->foto_profil);
            }
            $validated['foto_profil'] = null;
        } else {
            unset($validated['foto_profil']);
        }
PHP;
$content = str_replace($oldUpdate, $newUpdate, $content);

file_put_contents('app/Http/Controllers/AdminController.php', $content);
echo "AdminController fixed.";
?>
