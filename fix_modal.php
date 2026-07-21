<?php
$content = file_get_contents('resources/views/alumni/index.blade.php');

// 1. REWRITE MODAL CSS
$oldCssStart = '        /* Photo Upload */';
$oldCssEnd = '        /* ===== MOBILE RESPONSIVE (<= 768px) ===== */';
// We'll extract everything between these two markers and replace it
$patternCss = '/' . preg_quote($oldCssStart, '/') . '[\s\S]*?' . preg_quote($oldCssEnd, '/') . '/';

$newCss = <<<CSS
        /* Modal Profile Layout */
        .modal-profile-area {
            display: grid;
            grid-template-columns: 140px 1fr;
            gap: 32px;
            background: #fff;
            border-radius: 16px;
            padding: 24px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.03);
            border: 1px solid #e2e8f0;
            align-items: start;
        }

        .photo-upload-section {
            position: relative;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .photo-square {
            width: 140px;
            height: 140px;
            border-radius: 16px;
            border: 2px dashed #cbd5e1;
            background: #f8fafc;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            cursor: pointer;
            transition: all 0.2s ease;
            position: relative;
        }

        .photo-square:hover {
            border-color: #7D5BA6;
            background: #f1f5f9;
        }

        .photo-square img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .photo-upload-text {
            font-size: 11.5px;
            color: #64748b;
            margin-top: 10px;
            font-weight: 500;
            text-align: center;
            pointer-events: none;
        }

        .btn-floating-hapus {
            position: absolute;
            top: -8px;
            right: -8px;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: #E43134;
            color: white;
            border: 2px solid white;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: 0 4px 10px rgba(228, 49, 52, 0.4);
            z-index: 10;
            transition: transform 0.2s;
            font-size: 14px;
        }
        .btn-floating-hapus:hover { transform: scale(1.1); }

        .modal-profile-fields {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        /* Modal Details Layout */
        .modal-details-area {
            background: #fff;
            border-radius: 16px;
            padding: 24px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.03);
            border: 1px solid #e2e8f0;
            margin-top: 16px;
        }

        .modal-details-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }
        .modal-details-header {
            grid-column: 1 / -1;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 8px;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 8px;
            padding-bottom: 8px;
            border-bottom: 1px solid #f1f5f9;
        }

        .form-group.full-width { grid-column: 1 / -1; }

        .form-group label {
            display: block;
            font-size: 12.5px;
            color: #475569;
            margin-bottom: 6px;
            font-weight: 600;
        }
        .form-control {
            width: 100%;
            padding: 10px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            font-size: 13.5px;
            font-family: inherit;
            transition: all 0.2s;
            background: #f8fafc;
        }
        .form-control:focus {
            background: #fff;
            border-color: #7D5BA6;
            outline: none;
            box-shadow: 0 0 0 3px rgba(125, 91, 166, 0.1);
        }
        .form-control:disabled, .form-control[readonly] {
            background: #f1f5f9;
            color: #64748b;
        }

        /* Guardian Toggle Modernized */
        .guardian-toggle {
            grid-column: 1 / -1;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: #f8fafc;
            padding: 14px 16px;
            border-radius: 10px;
            border: 1px solid #e2e8f0;
            cursor: pointer;
            margin-top: 8px;
        }
        .guardian-toggle-text { font-size: 13.5px; font-weight: 600; color: #1e293b; }
        .guardian-fields { display: none; grid-template-columns: 1fr 1fr; gap: 16px; grid-column: 1 / -1; margin-top: 8px; }
        .guardian-fields.active { display: grid; }

        /* Mobile specific adjustments */
        @media (max-width: 768px) {
            .modal-profile-area { grid-template-columns: 1fr; justify-items: center; text-align: left; }
            .modal-profile-fields { width: 100%; grid-template-columns: 1fr; }
            .modal-details-grid { grid-template-columns: 1fr; }
        }
        
        /* Switch */
        .switch { position: relative; display: inline-block; width: 44px; height: 24px; }
        .switch input { opacity: 0; width: 0; height: 0; }
        .slider { position: absolute; cursor: pointer; top: 0; left: 0; right: 0; bottom: 0; background-color: #cbd5e1; transition: .3s; border-radius: 24px; }
        .slider:before { position: absolute; content: ""; height: 18px; width: 18px; left: 3px; bottom: 3px; background-color: white; transition: .3s; border-radius: 50%; box-shadow: 0 2px 4px rgba(0,0,0,0.2); }
        input:checked + .slider { background-color: #7D5BA6; }
        input:checked + .slider:before { transform: translateX(20px); }

        /* ===== MOBILE RESPONSIVE (<= 768px) ===== */
CSS;
$content = preg_replace($patternCss, $newCss, $content);

// 2. REWRITE MODAL HTML
$oldHtmlStart = '            <div class="alumni-modal-body">';
$oldHtmlEnd = '            <div class="alumni-modal-footer" id="modalFooterAdd">';
$patternHtml = '/' . preg_quote($oldHtmlStart, '/') . '[\s\S]*?' . preg_quote($oldHtmlEnd, '/') . '/';

$newHtml = <<<HTML
            <div class="alumni-modal-body" style="background:#f8fafc;">
                <!-- AREA 1: PROFIL UTAMA -->
                <div class="modal-profile-area">
                    <!-- Kiri: Foto Profil -->
                    <div class="photo-upload-section">
                        <div class="photo-square" id="photoUploadTrigger">
                            <div id="photoPreviewCircle" style="width:100%; height:100%; display:flex; align-items:center; justify-content:center;">
                                <i class="bi bi-plus-lg" id="photoPlaceholder" style="font-size: 36px; color: #94a3b8;"></i>
                            </div>
                            <input type="file" name="foto_profil" id="fotoProfilInput" style="display:none;" accept="image/jpeg,image/png,image/jpg">
                        </div>
                        <div class="photo-upload-text" id="photoUploadText">Ketuk untuk<br>unggah foto</div>
                        
                        <div id="btnHapusFoto" class="btn-floating-hapus" style="display:none;" onclick="hapusFotoProfil()" title="Hapus Foto">
                            <i class="bi bi-trash3-fill"></i>
                        </div>
                        <input type="hidden" name="hapus_foto" id="hapusFotoInput" value="0">
                    </div>
                    
                    <!-- Kanan: Info Kunci -->
                    <div class="modal-profile-fields">
                        <div class="form-group full-width">
                            <label>Nama Lengkap</label>
                            <input type="text" name="nama" id="form_nama" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>NIS Lokal</label>
                            <input type="text" name="nis_lokal" id="form_nis_lokal" class="form-control">
                        </div>
                        <div class="form-group">
                            <label>NISN</label>
                            <input type="text" name="nisn" id="form_nisn" class="form-control" pattern="[0-9]*" title="Hanya angka">
                        </div>
                        <div class="form-group">
                            <label>Angkatan</label>
                            <select id="form_angkatan_display" class="form-control" disabled>
                                <option value="">- Otomatis -</option>
                            </select>
                            <input type="hidden" name="angkatan" id="form_angkatan">
                        </div>
                        <div class="form-group">
                            <label>Tingkat Awal</label>
                            <select name="tingkat_awal" id="form_tingkat_awal" class="form-control" onchange="calcAngkatan()">
                                <option value="">Pilih...</option>
                                <option value="X">X</option>
                                <option value="XI">XI</option>
                                <option value="XII">XII</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Tanggal Diterima</label>
                            <input type="date" name="tanggal_terima" id="form_tanggal_terima" class="form-control" onchange="calcAngkatan()" oninput="calcAngkatan()">
                        </div>
                    </div>
                </div>

                <!-- AREA 2: DATA TAMBAHAN -->
                <div class="modal-details-area">
                    <div class="modal-details-grid">
                        <div class="modal-details-header"><i class="bi bi-person-lines-fill"></i> Rincian Identitas</div>
                        
                        <div class="form-group">
                            <label>Jenis Kelamin</label>
                            <select name="jenis_kelamin" id="form_jenis_kelamin" class="form-control" required>
                                <option value="" disabled selected>Pilih...</option>
                                <option value="Laki-laki">Laki-laki</option>
                                <option value="Perempuan">Perempuan</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Agama</label>
                            <select name="agama" id="form_agama" class="form-control">
                                <option value="">Pilih...</option>
                                <option value="Islam">Islam</option>
                                <option value="Kristen">Kristen</option>
                                <option value="Katolik">Katolik</option>
                                <option value="Hindu">Hindu</option>
                                <option value="Buddha">Buddha</option>
                                <option value="Konghucu">Konghucu</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Tempat Lahir</label>
                            <input type="text" name="tempat_lahir" id="form_tempat_lahir" class="form-control">
                        </div>
                        <div class="form-group">
                            <label>Tanggal Lahir</label>
                            <input type="date" name="tanggal_lahir" id="form_tanggal_lahir" class="form-control">
                        </div>
                        <div class="form-group full-width">
                            <label>Alamat Siswa</label>
                            <textarea name="alamat" id="form_alamat" class="form-control" rows="2"></textarea>
                        </div>
                        <div class="form-group">
                            <label>Status Keluarga</label>
                            <select name="status_keluarga" id="form_status_keluarga" class="form-control">
                                <option value="">Pilih...</option>
                                <option value="Anak Kandung">Anak Kandung</option>
                                <option value="Anak Angkat">Anak Angkat</option>
                                <option value="Anak Tiri">Anak Tiri</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Anak Ke-</label>
                            <input type="number" name="anak_ke" id="form_anak_ke" class="form-control" min="1">
                        </div>
                        <div class="form-group full-width">
                            <label>Sekolah Asal (Sebelumnya)</label>
                            <input type="text" name="sekolah_asal" id="form_sekolah_asal" class="form-control">
                        </div>

                        <div class="modal-details-header" style="margin-top: 16px;"><i class="bi bi-people-fill"></i> Data Orang Tua</div>
                        
                        <div class="form-group">
                            <label>Nama Ayah</label>
                            <input type="text" name="nama_ayah" id="form_nama_ayah" class="form-control">
                        </div>
                        <div class="form-group">
                            <label>Pekerjaan Ayah</label>
                            <select name="pekerjaan_ayah" id="form_pekerjaan_ayah" class="form-control">
                                <option value="">Pilih...</option>
                                <option value="Petani/Peternak">Petani/Peternak</option>
                                <option value="Wiraswasta/Wirausaha">Wiraswasta/Wirausaha</option>
                                <option value="Pedagang">Pedagang</option>
                                <option value="Lainnya">Lainnya</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Nama Ibu</label>
                            <input type="text" name="nama_ibu" id="form_nama_ibu" class="form-control">
                        </div>
                        <div class="form-group">
                            <label>Pekerjaan Ibu</label>
                            <select name="pekerjaan_ibu" id="form_pekerjaan_ibu" class="form-control">
                                <option value="">Pilih...</option>
                                <option value="Petani/Peternak">Petani/Peternak</option>
                                <option value="Wiraswasta/Wirausaha">Wiraswasta/Wirausaha</option>
                                <option value="Pedagang">Pedagang</option>
                                <option value="Lainnya">Lainnya</option>
                            </select>
                        </div>
                        <div class="form-group full-width">
                            <label>Alamat Orang Tua</label>
                            <textarea name="alamat_orang_tua" id="form_alamat_orang_tua" class="form-control" rows="2"></textarea>
                        </div>

                        <div class="guardian-toggle" id="guardianToggleBox">
                            <div class="guardian-toggle-text">Tambahkan Data Wali</div>
                            <label class="switch">
                                <input type="checkbox" id="toggleWaliCheck">
                                <span class="slider"></span>
                            </label>
                        </div>
                        
                        <div class="guardian-fields" id="guardianFields">
                            <div class="form-group">
                                <label>Nama Wali</label>
                                <input type="text" name="nama_wali" id="form_nama_wali" class="form-control">
                            </div>
                            <div class="form-group">
                                <label>Pekerjaan Wali</label>
                                <select name="pekerjaan_wali" id="form_pekerjaan_wali" class="form-control">
                                    <option value="">Pilih...</option>
                                    <option value="Petani/Peternak">Petani/Peternak</option>
                                    <option value="Wiraswasta/Wirausaha">Wiraswasta/Wirausaha</option>
                                    <option value="Pedagang">Pedagang</option>
                                    <option value="Lainnya">Lainnya</option>
                                </select>
                            </div>
                            <div class="form-group full-width">
                                <label>Alamat Wali</label>
                                <textarea name="alamat_wali" id="form_alamat_wali" class="form-control" rows="2"></textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="alumni-modal-footer" id="modalFooterAdd">
HTML;
$content = preg_replace($patternHtml, $newHtml, $content);

// 3. FIX JS LOGIC FOR PHOTO
$content = str_replace(
    'document.getElementById(\'photoPreviewCircle\').innerHTML = \'<i class="bi bi-person-fill" id="photoPlaceholder"></i>\';',
    'document.getElementById(\'photoPreviewCircle\').innerHTML = \'<i class="bi bi-plus-lg" id="photoPlaceholder" style="font-size:36px;color:#94a3b8;"></i>\';',
    $content
);

file_put_contents('resources/views/alumni/index.blade.php', $content);
echo "Modal layout replaced successfully.\n";
?>
