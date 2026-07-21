<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Alumni extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * fillable
     *
     * @var array
     */
    protected $fillable = [
        'nama',
        'jenis_kelamin',
        'jurusan',
        'angkatan',
        'nis_lokal',
        'nisn',
        'tempat_lahir',
        'tanggal_lahir',
        'password',
        'alamat',
        'agama',
        'status_keluarga',
        'anak_ke',
        'sekolah_asal',
        'tanggal_terima',
        'tingkat_awal',
        'nama_ayah',
        'nama_ibu',
        'pekerjaan_ayah',
        'pekerjaan_ibu',
        'alamat_orang_tua',
        'nama_wali',
        'pekerjaan_wali',
        'alamat_wali',
        'foto_profil',
    ];

    protected $casts = [
        'tanggal_lahir'  => 'date',
        'tanggal_terima' => 'date',
        'password'       => 'hashed',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Check if the user has an admin role.
     */
    public function isAdmin(): bool
    {
        return false;
    }
}
