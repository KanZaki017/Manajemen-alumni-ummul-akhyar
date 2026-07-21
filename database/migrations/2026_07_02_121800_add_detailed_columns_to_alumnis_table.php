<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('alumnis', function (Blueprint $table) {
            $table->string('nis_lokal')->nullable();
            $table->string('nisn')->nullable();
            $table->string('tempat_lahir')->nullable();
            $table->date('tanggal_lahir')->nullable();
            $table->string('password')->nullable();
            $table->text('alamat')->nullable();
            $table->string('agama')->nullable();
            $table->string('status_keluarga')->nullable();
            $table->integer('anak_ke')->nullable();
            $table->string('sekolah_asal')->nullable();
            $table->date('tanggal_terima')->nullable();
            $table->string('tingkat_awal')->nullable();
            $table->string('nama_ayah')->nullable();
            $table->string('nama_ibu')->nullable();
            $table->string('pekerjaan_ayah')->nullable();
            $table->string('pekerjaan_ibu')->nullable();
            $table->text('alamat_orang_tua')->nullable();
            $table->string('nama_wali')->nullable();
            $table->string('pekerjaan_wali')->nullable();
            $table->text('alamat_wali')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('alumnis', function (Blueprint $table) {
            $table->dropColumn([
                'nis_lokal', 'nisn', 'tempat_lahir', 'tanggal_lahir', 'password',
                'alamat', 'agama', 'status_keluarga', 'anak_ke', 'sekolah_asal',
                'tanggal_terima', 'tingkat_awal', 'nama_ayah', 'nama_ibu',
                'pekerjaan_ayah', 'pekerjaan_ibu', 'alamat_orang_tua',
                'nama_wali', 'pekerjaan_wali', 'alamat_wali'
            ]);
        });
    }
};
