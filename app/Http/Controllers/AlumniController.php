<?php

namespace App\Http\Controllers;

use App\Models\Alumni;
use Illuminate\Http\Request;

class AlumniController extends Controller
{
    /**
     * Display a listing of alumni.
     */
    public function index(Request $request)
    {
        $query = Alumni::query();

        // Filter: search by name
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('angkatan', 'like', "%{$search}%")
                  ->orWhere('jenis_kelamin', 'like', "%{$search}%");
            });
        }

        $alumnis = $query->orderBy('nama', 'asc')->paginate(10)->withQueryString();

        // Fetch distinct angkatan and jenis_kelamin for filter dropdowns
        $angkatanList = Alumni::select('angkatan')
            ->distinct()
            ->whereNotNull('angkatan')
            ->orderByDesc('angkatan')
            ->pluck('angkatan');

        $jenisKelaminList = Alumni::select('jenis_kelamin')
            ->distinct()
            ->whereNotNull('jenis_kelamin')
            ->orderBy('jenis_kelamin', 'asc')
            ->pluck('jenis_kelamin');

        return view('alumni.index', compact('alumnis', 'angkatanList', 'jenisKelaminList'));
    }

    /**
     * Live search alumni by name — returns full data for table/card rendering.
     */
    public function liveSearch(Request $request)
    {
        $q = trim($request->input('q', ''));

        if (strlen($q) < 2) {
            return response()->json([]);
        }

        $results = Alumni::where('nama', 'like', "%{$q}%")
            ->orWhere('angkatan', 'like', "%{$q}%")
            ->orWhere('jenis_kelamin', 'like', "%{$q}%")

            ->orderBy('nama', 'asc')
            ->get();

        return response()->json($results);
    }


    public function create()
    {
        return view('alumni.create');
    }

    /**
     * Store a newly created alumni in storage.
     */
    public function store(Request $request)
    {
        if (auth()->guard('alumni')->check()) {
            abort(403, 'Alumni tidak memiliki akses untuk menambah data.');
        }
        $validated = $request->validate([
            'nama'             => ['required', 'string', 'max:255'],
            'jenis_kelamin'    => ['required', 'in:Laki-laki,Perempuan'],
            'jurusan'          => ['nullable', 'string', 'max:255'],
            'angkatan'         => ['required', 'string', 'max:20'],
            'nis_lokal'        => ['nullable', 'string', 'max:50'],
            'nisn'             => ['nullable', 'string', 'max:50', \Illuminate\Validation\Rule::unique('alumnis', 'nisn')],
            'tempat_lahir'     => ['nullable', 'string', 'max:255'],
            'tanggal_lahir'    => ['nullable', 'date'],
            'password'         => ['nullable', 'string', 'max:255'],
            'alamat'           => ['nullable', 'string'],
            'agama'            => ['nullable', 'string', 'max:50'],
            'status_keluarga'  => ['nullable', 'string', 'max:50'],
            'anak_ke'          => ['nullable', 'integer'],
            'sekolah_asal'     => ['nullable', 'string', 'max:255'],
            'tanggal_terima'   => ['nullable', 'date'],
            'tingkat_awal'     => ['nullable', 'in:X,XI,XII'],
            'nama_ayah'        => ['nullable', 'string', 'max:255'],
            'nama_ibu'         => ['nullable', 'string', 'max:255'],
            'pekerjaan_ayah'   => ['nullable', 'string', 'max:255'],
            'pekerjaan_ibu'    => ['nullable', 'string', 'max:255'],
            'alamat_orang_tua' => ['nullable', 'string'],
            'nama_wali'        => ['nullable', 'string', 'max:255'],
            'pekerjaan_wali'   => ['nullable', 'string', 'max:255'],
            'alamat_wali'      => ['nullable', 'string'],
            'foto_profil'      => ['nullable', 'image', 'max:2048'],
        ]);

        if (empty($validated['password']) && !empty($validated['nisn'])) {
            $validated['password'] = bcrypt(substr($validated['nisn'], -6));
        } elseif (!empty($validated['password'])) {
            $validated['password'] = bcrypt($validated['password']);
        }

        if ($request->hasFile('foto_profil')) {
            $validated['foto_profil'] = $request->file('foto_profil')->store('alumni_fotos', 'public');
        }

        Alumni::create($validated);

        if ($request->ajax() || $request->wantsJson()) {
            session()->flash('success', 'Data alumni berhasil ditambahkan.');
            return response()->json(['success' => true, 'message' => 'Data alumni berhasil ditambahkan.']);
        }

        return redirect()->route('alumni.index')
            ->with('success', 'Data alumni berhasil ditambahkan.');
    }

    /**
     * Display the specified alumni.
     */
    public function show(Request $request, $id)
    {
        $alumni = Alumni::find($id);
        
        if (!$alumni) {
            return response()->json([
                'success' => false,
                'message' => 'Data tidak ditemukan'
            ], 404);
        }
        
        return response()->json([
            'success' => true,
            'data' => $alumni
        ]);
    }

    /**
     * Show the form for editing the specified alumni.
     */
    public function edit(Alumni $alumni)
    {
        if (\Illuminate\Support\Facades\Auth::guard('alumni')->check()) {
            if (\Illuminate\Support\Facades\Auth::guard('alumni')->id() !== $alumni->id) {
                abort(403, 'Anda hanya dapat mengedit data Anda sendiri.');
            }
        }
        return view('alumni.edit', compact('alumni'));
    }

    /**
     * Update the specified alumni in storage.
     */
    public function update(Request $request, $id)
    {
        $alumni = Alumni::find($id);
        
        if (!$alumni) {
            return response()->json(['success' => false, 'message' => 'Data tidak ditemukan'], 404);
        }
        if (\Illuminate\Support\Facades\Auth::guard('alumni')->check()) {
            if (\Illuminate\Support\Facades\Auth::guard('alumni')->id() != $alumni->id) {
                return response()->json(['success' => false, 'message' => 'Anda hanya dapat mengedit data Anda sendiri.'], 403);
            }
        }
        $validated = $request->validate([
            'nama'             => ['required', 'string', 'max:255'],
            'jenis_kelamin'    => ['required', 'in:Laki-laki,Perempuan'],
            'jurusan'          => ['nullable', 'string', 'max:255'],
            'angkatan'         => ['required', 'string', 'max:20'],
            'nis_lokal'        => ['nullable', 'string', 'max:50'],
            'nisn'             => ['nullable', 'string', 'max:50', \Illuminate\Validation\Rule::unique('alumnis')->ignore($alumni->id)],
            'tempat_lahir'     => ['nullable', 'string', 'max:255'],
            'tanggal_lahir'    => ['nullable', 'date'],
            'password'         => ['nullable', 'string', 'max:255'],
            'alamat'           => ['nullable', 'string'],
            'agama'            => ['nullable', 'string', 'max:50'],
            'status_keluarga'  => ['nullable', 'string', 'max:50'],
            'anak_ke'          => ['nullable', 'integer'],
            'sekolah_asal'     => ['nullable', 'string', 'max:255'],
            'tanggal_terima'   => ['nullable', 'date'],
            'tingkat_awal'     => ['nullable', 'in:X,XI,XII'],
            'nama_ayah'        => ['nullable', 'string', 'max:255'],
            'nama_ibu'         => ['nullable', 'string', 'max:255'],
            'pekerjaan_ayah'   => ['nullable', 'string', 'max:255'],
            'pekerjaan_ibu'    => ['nullable', 'string', 'max:255'],
            'alamat_orang_tua' => ['nullable', 'string'],
            'nama_wali'        => ['nullable', 'string', 'max:255'],
            'pekerjaan_wali'   => ['nullable', 'string', 'max:255'],
            'alamat_wali'      => ['nullable', 'string'],
            'foto_profil'      => ['nullable', 'image', 'max:2048'],
        ]);

        if (isset($validated['password'])) {
            if (empty($validated['password'])) {
                unset($validated['password']);
            } else {
                $validated['password'] = bcrypt($validated['password']);
            }
        }

        // Hapus foto jika diminta
        if ($request->input('hapus_foto') == '1' && $alumni->foto_profil) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($alumni->foto_profil);
            $validated['foto_profil'] = null;
        }

        if ($request->hasFile('foto_profil')) {
            // Delete old photo if it exists and we're uploading a new one
            if ($alumni->foto_profil) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($alumni->foto_profil);
            }
            $validated['foto_profil'] = $request->file('foto_profil')->store('alumni_fotos', 'public');
        }

        $alumni->update($validated);

        if ($request->ajax() || $request->wantsJson()) {
            session()->flash('success', 'Data alumni berhasil diperbarui.');
            return response()->json(['success' => true, 'message' => 'Data alumni berhasil diperbarui.']);
        }

        return redirect()->route('alumni.index')
            ->with('success', 'Data alumni berhasil diperbarui.');
    }

    /**
     * Remove the specified alumni from storage.
     */
    public function destroy($id)
    {
        $alumni = Alumni::find($id);

        if (!$alumni) {
            return response()->json(['success' => false, 'message' => 'Data tidak ditemukan'], 404);
        }
        if (\Illuminate\Support\Facades\Auth::guard('alumni')->check()) {
            return response()->json(['success' => false, 'message' => 'Alumni tidak dapat menghapus data.'], 403);
        }

        $nama = $alumni->nama;
        $alumni->delete();
        return response()->json(['success' => true, 'id' => $id, 'nama' => $nama]);
    }

    /**
     * Check if data exists for a specific angkatan.
     */
    public function checkDataByAngkatan(Request $request)
    {
        $angkatan = $request->query('angkatan');
        if (!$angkatan) {
            return response()->json(['hasData' => false]);
        }
        
        $count = Alumni::where('angkatan', $angkatan)->count();
        return response()->json(['hasData' => $count > 0]);
    }

    /**
     * Export data alumni per angkatan to Excel.
     */
    public function exportExcel(Request $request)
    {
        if (!auth()->user()->isAdmin()) {
            abort(403, 'Unauthorized action.');
        }

        $angkatan = $request->query('angkatan');
        if (!$angkatan) {
            return response()->json(['error' => 'Parameter angkatan tidak ditemukan'], 400);
        }

        // Log the download activity
        \Illuminate\Support\Facades\Log::info('Data Alumni Download', [
            'username' => auth()->user()->username,
            'timestamp' => now()->toDateTimeString(),
            'angkatan' => $angkatan,
        ]);

        $filename = 'data-alumni-angkatan-' . $angkatan . '-' . date('Y-m-d') . '.xlsx';
        
        return \Maatwebsite\Excel\Facades\Excel::download(new \App\Exports\AlumniPerAngkatanExport($angkatan), $filename);
    }

    /**
     * Preview data alumni per angkatan for HTML modal before Excel download.
     */
    public function exportPreview(Request $request)
    {
        if (!auth()->user()->isAdmin()) {
            abort(403, 'Unauthorized action.');
        }

        $angkatan = $request->query('angkatan');
        if (!$angkatan) {
            return response()->json(['error' => 'Parameter angkatan tidak ditemukan'], 400);
        }

        $export = new \App\Exports\AlumniPerAngkatanExport($angkatan);
        
        $title = $export->title();
        $headings = $export->headings();
        
        // Use the exact same query and mapping logic
        $alumniData = \App\Models\Alumni::where('angkatan', $angkatan)
            ->orderBy('nama', 'asc')
            ->get();
        $data = [];
        foreach ($alumniData as $alumni) {
            $data[] = $export->map($alumni);
        }

        return response()->json([
            'title' => $title,
            'headings' => $headings,
            'data' => $data
        ]);
    }
}
