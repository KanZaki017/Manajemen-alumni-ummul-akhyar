<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $currentYear = date('Y');
        $currentMonth = date('m');

        // Top Cards Data
        $totalAlumni = \App\Models\Alumni::count();
        $alumniTahunIni = \App\Models\Alumni::where('angkatan', $currentYear)->count();
        
        $penggunaBulanIniAdmin = \App\Models\LoginHistory::whereMonth('login_at', $currentMonth)
            ->whereYear('login_at', $currentYear)
            ->whereNotNull('user_id')
            ->distinct('user_id')
            ->count('user_id');

        $penggunaBulanIniAlumni = \App\Models\LoginHistory::whereMonth('login_at', $currentMonth)
            ->whereYear('login_at', $currentYear)
            ->whereNotNull('alumni_id')
            ->distinct('alumni_id')
            ->count('alumni_id');

        $penggunaBulanIni = $penggunaBulanIniAdmin + $penggunaBulanIniAlumni;

        // Pie Chart Data
        $pieDataRaw = \App\Models\Alumni::selectRaw('jenis_kelamin, count(*) as total')
            ->groupBy('jenis_kelamin')
            ->pluck('total', 'jenis_kelamin')
            ->toArray();
        
        $pieData = [
            'Laki-laki' => $pieDataRaw['Laki-laki'] ?? 0,
            'Perempuan' => $pieDataRaw['Perempuan'] ?? 0,
        ];

        // Tabel Pengelola Sistem
        $admins = \App\Models\User::admins()
            ->latest()
            ->take(6)
            ->get()
            ->map(function ($admin) {
                $lastLogin = \App\Models\LoginHistory::where('user_id', $admin->id)
                    ->latest('login_at')
                    ->first();
                $admin->last_activity = $lastLogin ? $lastLogin->login_at : null;
                return $admin;
            });

        // Bar Chart 5 Tahun Terakhir
        $startYear = $currentYear - 4;
        $barChartData = [];
        
        // Inisialisasi tahun agar jika kosong tetap tampil
        for ($i = $startYear; $i <= $currentYear; $i++) {
            $barChartData[$i] = 0;
        }

        $alumniData = \App\Models\Alumni::selectRaw('angkatan, count(*) as total')
            ->whereBetween('angkatan', [$startYear, $currentYear])
            ->groupBy('angkatan')
            ->pluck('total', 'angkatan')
            ->toArray();

        foreach ($alumniData as $year => $total) {
            if (isset($barChartData[$year])) {
                $barChartData[$year] = $total;
            }
        }

        return view('dashboard', compact(
            'totalAlumni',
            'alumniTahunIni',
            'penggunaBulanIni',
            'pieData',
            'admins',
            'barChartData'
        ));
    }
}
