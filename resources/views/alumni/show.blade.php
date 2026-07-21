@extends('layouts.app')

@section('title', 'Detail Alumni – SIMA Ummul Akhyar')

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-lg-9">
        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-header" style="background:#1A2980; border-radius:16px 16px 0 0; padding:20px 28px;">
                <h5 class="text-white fw-bold mb-0">
                    <i class="bi bi-person-lines-fill me-2"></i>Detail Data Alumni
                </h5>
            </div>
            <div class="card-body p-4">
                <!-- Avatar -->
                <div class="text-center mb-4">
                    <div class="mx-auto d-flex align-items-center justify-content-center rounded-circle mb-3"
                         style="width:80px; height:80px; background:{{ avatarColor($alumni->nama) }}; font-size:32px; font-weight:700; color:#fff;">
                        {{ strtoupper(substr($alumni->nama, 0, 1)) }}
                    </div>
                    <h4 class="fw-bold">{{ $alumni->nama }}</h4>
                    <span class="badge" style="background:#7D5BA6;">{{ $alumni->angkatan ?? '-' }}</span>
                </div>

                <div class="row g-3">
                    @foreach([
                        ['label' => 'NIS Lokal',        'value' => $alumni->nis_lokal],
                        ['label' => 'NISN',              'value' => $alumni->nisn],
                        ['label' => 'Angkatan',          'value' => $alumni->angkatan],
                        ['label' => 'Jenis Kelamin',     'value' => $alumni->jenis_kelamin],
                        ['label' => 'Tempat Lahir',      'value' => $alumni->tempat_lahir],
                        ['label' => 'Tanggal Lahir',     'value' => $alumni->tanggal_lahir?->format('d F Y')],
                        ['label' => 'Alamat',            'value' => $alumni->alamat],
                        ['label' => 'Agama',             'value' => $alumni->agama],
                        ['label' => 'Status Keluarga',   'value' => $alumni->status_keluarga],
                        ['label' => 'Anak ke',           'value' => $alumni->anak_ke],
                        ['label' => 'Sekolah Asal',      'value' => $alumni->sekolah_asal],
                        ['label' => 'Tanggal Terima',    'value' => $alumni->tanggal_terima?->format('d F Y')],
                        ['label' => 'Tingkat Awal',      'value' => $alumni->tingkat_awal],
                        ['label' => 'Nama Ayah',         'value' => $alumni->nama_ayah],
                        ['label' => 'Nama Ibu',          'value' => $alumni->nama_ibu],
                        ['label' => 'Pekerjaan Ayah',    'value' => $alumni->pekerjaan_ayah],
                        ['label' => 'Pekerjaan Ibu',     'value' => $alumni->pekerjaan_ibu],
                        ['label' => 'Alamat Orang Tua',  'value' => $alumni->alamat_orang_tua],
                        ['label' => 'Nama Wali',         'value' => $alumni->nama_wali],
                        ['label' => 'Pekerjaan Wali',    'value' => $alumni->pekerjaan_wali],
                        ['label' => 'Alamat Wali',       'value' => $alumni->alamat_wali],
                    ] as $field)
                    <div class="col-12 col-sm-6">
                        <div class="p-3 rounded-3" style="background:#f8f9fa;">
                            <div class="text-muted small fw-semibold mb-1">{{ $field['label'] }}</div>
                            <div class="fw-medium" style="color:#222;">{{ $field['value'] ?? '—' }}</div>
                        </div>
                    </div>
                    @endforeach
                </div>

                <div class="mt-4 d-flex gap-2">
                    <a href="{{ route('alumni.index') }}" class="btn btn-secondary rounded-3">
                        <i class="bi bi-arrow-left me-1"></i> Kembali
                    </a>
                    @if(Auth::user()->isAdmin())
                    <a href="{{ route('alumni.edit', $alumni->id) }}" class="btn text-white rounded-3"
                       style="background:#E6B03C;">
                        <i class="bi bi-pencil-fill me-1"></i> Edit
                    </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
