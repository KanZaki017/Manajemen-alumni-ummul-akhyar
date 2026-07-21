<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    /**
     * Display a listing of the admins.
     */
    public function index(\Illuminate\Http\Request $request)
    {
        $query = User::admins();
        
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('role', 'like', "%{$search}%")
                  ->orWhere('username', 'like', "%{$search}%")
                  ->orWhere('jabatan', 'like', "%{$search}%");
            });
        }
        
        $semuaPengelola = $query->orderByRaw("CASE WHEN LOWER(TRIM(role)) IN ('super_admin', 'superadmin') THEN 0 ELSE 1 END")
                      ->orderBy('nama', 'asc')
                      ->get();
                      
        return view('admin.index', compact('semuaPengelola'));
    }

    /**
     * Store a newly created admin in storage.
     */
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

    /**
     * Update the specified admin in storage.
     */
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
        } else {
            unset($validated['foto_profil']);
        }

        $admin->update($validated);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'Data admin berhasil diperbarui!']);
        }

        return redirect()->route('kelola-admin.index')->with('success', 'Data admin berhasil diperbarui!');
    }

    /**
     * Remove the specified admin from storage.
     */
    public function destroy($id)
    {
        // Hanya super admin yang bisa menghapus admin
        if (!Auth::user()->isSuperAdmin()) {
            return response()->json(['success' => false, 'message' => 'Hanya Super Admin yang dapat menghapus data admin.'], 403);
        }

        $isSelfDeletion = (Auth::id() == $id);

        $admin = \App\Models\User::find($id);

        if (!$admin) {
            return response()->json(['success' => false, 'message' => 'Data tidak ditemukan'], 404);
        }

        $admin->delete();

        // Jika yang dihapus adalah akun sendiri, lakukan logout
        if ($isSelfDeletion) {
            Auth::guard('web')->logout();
            request()->session()->invalidate();
            request()->session()->regenerateToken();
            
            return response()->json([
                'success' => true,
                'message' => 'Akun Anda berhasil dihapus.'
            ]);
        }

        session()->flash('success', 'Data admin berhasil dihapus!');
        return response()->json(['success' => true, 'message' => 'Data admin berhasil dihapus!']);
    }
}
