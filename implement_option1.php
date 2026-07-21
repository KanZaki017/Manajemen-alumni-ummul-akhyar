<?php
$content = file_get_contents('resources/views/alumni/index.blade.php');

$oldFilterBar = <<<'HTML'
            @include('layouts.partials.filter-bar', [
                'addRoute' => "openAlumniModal('add')",
                'addLabel' => 'Tambah',
                'angkatanList' => $angkatanList,
                'jenisKelaminList' => $jenisKelaminList,
                'currentAngkatan' => request('angkatan'),
                'currentGender' => request('jenis_kelamin'),
                'slotRight' => $slotRight
            ])
HTML;

$newHeader = <<<'HTML'
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; flex-wrap: wrap; gap: 12px;">
                <div style="display: flex; align-items: center; gap: 12px;">
                    <h5 style="margin:0; font-weight:700; color:#1a1a1a;">Daftar Alumni</h5>
                    <span style="background: #e2e8f0; color: #475569; padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: 600;">
                        Total: {{ $alumnis instanceof \Illuminate\Pagination\LengthAwarePaginator ? $alumnis->total() : $alumnis->count() }} Data
                    </span>
                </div>
                
                <div style="display: flex; align-items: center; gap: 12px;">
                    @if(Auth::guard('web')->check() && Auth::user()->isAdmin())
                    <div class="dropdown">
                        <button class="btn btn-outline-success dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false" style="font-size: 13px; font-weight: 600; padding: 8px 16px; border-radius: 8px; display: flex; align-items: center; gap: 8px;">
                            <i class="bi bi-file-earmark-excel-fill"></i> Download Excel
                        </button>
                        <ul class="dropdown-menu shadow-sm" style="border: none; border-radius: 8px;">
                            <li><h6 class="dropdown-header">Pilih Tahun Angkatan</h6></li>
                            @foreach($angkatanList as $angkatanOption)
                            <li>
                                <a class="dropdown-item" href="javascript:void(0)" onclick="downloadExcel('{{ $angkatanOption }}')" style="font-size: 13px;">
                                    Angkatan {{ $angkatanOption }}
                                </a>
                            </li>
                            @endforeach
                            @if($angkatanList->isEmpty())
                            <li><span class="dropdown-item text-muted" style="font-size: 13px;">Belum ada data</span></li>
                            @endif
                        </ul>
                    </div>
                    @endif
                </div>
            </div>

            <!-- FAB Button (for Admin) -->
            @if(Auth::guard('web')->check() && Auth::user()->isAdmin())
            <button onclick="openAlumniModal('add')" class="fab-btn" title="Tambah Alumni" style="position: fixed; bottom: 24px; right: 24px; width: 56px; height: 56px; border-radius: 50%; background: #B71C1C; color: #fff; border: none; font-size: 24px; box-shadow: 0 4px 14px rgba(183, 28, 28, 0.35); z-index: 1000; display: flex; align-items: center; justify-content: center; cursor: pointer; transition: transform 0.2s;">
                <i class="bi bi-plus-lg"></i>
            </button>
            @endif
            
            <script>
                function downloadExcel(angkatan) {
                    window.location.href = "{{ route('alumni.export') }}?angkatan=" + angkatan;
                }
            </script>
HTML;

$content = str_replace($oldFilterBar, $newHeader, $content);
file_put_contents('resources/views/alumni/index.blade.php', $content);
echo "Option 1 UI implemented.\n";
?>
