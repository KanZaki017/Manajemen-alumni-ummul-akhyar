<?php
$content = file_get_contents('app/Http/Controllers/AdminController.php');

// Add Storage facade
if (strpos($content, 'use Illuminate\Support\Facades\Storage;') === false) {
    $content = str_replace('use Illuminate\Support\Facades\Auth;', "use Illuminate\Support\Facades\Auth;\nuse Illuminate\Support\Facades\Storage;", $content);
}

$oldStore = <<<'PHP'
    public function store(Request $request)
    {
        // Hanya super admin yang bisa menambah admin
        if (!Auth::user()->isSuperAdmin()) {
            return response()->json(['success' => false, 'message' => 'Hanya Super Admin yang dapat menambahkan admin baru.'], 403);
        }

        $validated = $request->validate([
            'nama'     => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255', 'unique:users,username'],
            'password' => ['required', 'string', 'min:6'],
            'jabatan'  => ['nullable', 'string', 'max:255'],
        ]);

        $validated['role'] = 'admin';
        $validated['password'] = Hash::make($validated['password']);

        User::create($validated);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'Admin berhasil ditambahkan!']);
        }

        return redirect()->route('kelola-admin.index')->with('success', 'Admin berhasil ditambahkan!');
    }
PHP;

$newStore = <<<'PHP'
    public function store(Request $request)
    {
        // Hanya super admin yang bisa menambah admin
        if (!Auth::user()->isSuperAdmin()) {
            return response()->json(['success' => false, 'message' => 'Hanya Super Admin yang dapat menambahkan admin baru.'], 403);
        }

        $validated = $request->validate([
            'nama'     => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255', 'unique:users,username'],
            'password' => ['required', 'string', 'min:6'],
            'jabatan'  => ['nullable', 'string', 'max:255'],
            'role'     => ['nullable', 'string', 'in:admin,superadmin'],
            'foto_profil' => ['nullable', 'image', 'max:2048'],
        ]);

        if (empty($validated['role'])) {
            $validated['role'] = 'admin';
        }

        if ($request->hasFile('foto_profil')) {
            $path = $request->file('foto_profil')->store('admin_photos', 'public');
            $validated['foto_profil'] = $path;
        }

        $validated['password'] = Hash::make($validated['password']);

        User::create($validated);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'Admin berhasil ditambahkan!']);
        }

        return redirect()->route('kelola-admin.index')->with('success', 'Admin berhasil ditambahkan!');
    }
PHP;
$content = str_replace($oldStore, $newStore, $content);

$oldUpdate = <<<'PHP'
    public function update(Request $request, $id)
    {
        $admin = User::find($id);

        if (!$admin) {
            return response()->json(['success' => false, 'message' => 'Data tidak ditemukan'], 404);
        }

        // Hanya super admin, ATAU admin yang bersangkutan yang bisa mengedit
        if (!Auth::user()->isSuperAdmin() && Auth::id() != $id) {
            return response()->json(['success' => false, 'message' => 'Anda hanya dapat mengubah data Anda sendiri.'], 403);
        }

        $validated = $request->validate([
            'nama'     => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255', 'unique:users,username,'.$id],
            'jabatan'  => ['nullable', 'string', 'max:255'],
            'password' => ['nullable', 'string', 'min:6'],
        ]);

        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $admin->update($validated);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'Data admin berhasil diperbarui!']);
        }

        return redirect()->route('kelola-admin.index')->with('success', 'Data admin berhasil diperbarui!');
    }
PHP;

$newUpdate = <<<'PHP'
    public function update(Request $request, $id)
    {
        $admin = User::find($id);

        if (!$admin) {
            return response()->json(['success' => false, 'message' => 'Data tidak ditemukan'], 404);
        }

        // Hanya super admin, ATAU admin yang bersangkutan yang bisa mengedit
        if (!Auth::user()->isSuperAdmin() && Auth::id() != $id) {
            return response()->json(['success' => false, 'message' => 'Anda hanya dapat mengubah data Anda sendiri.'], 403);
        }

        $validated = $request->validate([
            'nama'     => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255', 'unique:users,username,'.$id],
            'jabatan'  => ['nullable', 'string', 'max:255'],
            'password' => ['nullable', 'string', 'min:6'],
            'role'     => ['nullable', 'string', 'in:admin,superadmin'],
            'foto_profil' => ['nullable', 'image', 'max:2048'],
        ]);

        // Cegah admin biasa mengubah role diri sendiri menjadi superadmin
        if (!Auth::user()->isSuperAdmin() && isset($validated['role'])) {
            unset($validated['role']);
        }

        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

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

        $admin->update($validated);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'Data admin berhasil diperbarui!']);
        }

        return redirect()->route('kelola-admin.index')->with('success', 'Data admin berhasil diperbarui!');
    }
PHP;
$content = str_replace($oldUpdate, $newUpdate, $content);

file_put_contents('app/Http/Controllers/AdminController.php', $content);
echo "AdminController updated.";
?>
