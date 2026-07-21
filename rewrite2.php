<?php
$content = file_get_contents('resources/views/alumni/index.blade.php');

$html_pattern = '/<!-- ===== DESKTOP\/TABLET TABLE ===== -->[\s\S]*?<!-- - MOBILE CARD LIST - -->[\s\S]*?<div class="card-list-container" id="mobileCards">[\s\S]*?@endforelse/';
$new_html = <<<'HTML'
<!-- ===== UNIVERSAL CARD LIST ===== -->
            <div class="card-list-container" id="mobileCards">
                @forelse($alumnis as $index => $alumni)
                <div class="alumni-card" id="card-{{ $alumni->id }}" style="animation-delay: {{ $index * 50 }}ms; position:relative;">
                    <div class="card-avatar" style="background: {{ avatarColor($alumni->nama) }}; overflow: hidden; padding: 0;">
                        @if($alumni->foto_profil)
                        <img src="{{ asset('storage/' . $alumni->foto_profil) }}"
                        alt="{{ $alumni->nama }}"
                        style="width: 100%; height: 100%; object-fit: cover;">
                        @else
                        {{ strtoupper(substr($alumni->nama, 0, 1)) }}
                        @endif
                    </div>
                    <div class="card-info">
                        <div class="card-name">{{ $alumni->nama }}</div>
                        <div class="card-meta" style="color: #03105B; font-weight: 600;">NISN: {{ $alumni->nisn ?? '-' }} &bull; Angkatan: {{ $alumni->angkatan ?? '-' }}</div>
                        <div class="card-meta">Lahir: {{ $alumni->tempat_lahir ?? '-' }}, {{ $alumni->tanggal_lahir ? date('d M Y', strtotime($alumni->tanggal_lahir)) : '-' }}</div>
                        <div class="card-gender">{{ $alumni->jenis_kelamin ?? '-' }}</div>
                    </div>
                    <button class="card-kebab" onclick="toggleKebab('kebab-{{ $alumni->id }}', event)">
                        <i class="bi bi-three-dots-vertical"></i>
                    </button>
                    <div class="kebab-menu" id="kebab-{{ $alumni->id }}">
                        <button onclick="openAlumniModal('view', {{ $alumni->id }})" class="kebab-item">
                            <i class="bi bi-eye-fill" style="color:#3CE683;"></i> Lihat
                        </button>
                        @if(Auth::user()->isAdmin())
                        <button onclick="openAlumniModal('edit', {{ $alumni->id }})" class="kebab-item">
                            <i class="bi bi-pencil-fill" style="color:#E6B03C;"></i> Edit
                        </button>
                        <button class="kebab-item del"
                                onclick="openDeleteModal({{ $alumni->id }}, '{{ addslashes($alumni->nama) }}')">
                            <i class="bi bi-trash3-fill"></i> Hapus
                        </button>
                        @endif
                    </div>
                </div>
                @empty
                <div style="text-align:center; padding:40px; color:#888;">
                    <i class="bi bi-inbox" style="font-size:32px; display:block; margin-bottom:8px;"></i>
                    Tidak ada data alumni ditemukan.
                </div>
                @endforelse
HTML;
$content = preg_replace($html_pattern, $new_html, $content);
file_put_contents('resources/views/alumni/index.blade.php', $content);
echo "HTML Replacement Done";
?>
