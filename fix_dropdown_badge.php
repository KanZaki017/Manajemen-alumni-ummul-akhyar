<?php
$content = file_get_contents('resources/views/alumni/index.blade.php');

// Replace the Bootstrap dropdown with custom dropdown HTML
$oldDropdown = <<<'HTML'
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
HTML;

$newDropdown = <<<'HTML'
                    @if(Auth::guard('web')->check() && Auth::user()->isAdmin())
                    <style>
                        .dropdown-item-custom:hover { background: #f5f5f5; color: #1a1a1a; }
                    </style>
                    <div class="dropdown-wrap" id="dropExportWrap" style="position:relative; display:inline-block;">
                        <button id="btnExport" onclick="toggleDropdown('dropExport', this)" style="background:#B71C1C; border:none; color:white; padding: 8px 18px; border-radius: 10px; font-weight: 600; display:flex; align-items:center; gap:6px; cursor:pointer; font-size:13px; font-family:inherit; transition: transform 0.15s, filter 0.15s;">
                            <i class="bi bi-file-earmark-excel-fill"></i>
                            <span id="labelExport">Download Excel</span>
                            <i class="bi bi-chevron-down" style="font-size:11px;"></i>
                        </button>
                        <div class="dropdown-menu-custom" id="dropExport" style="display:none; position:absolute; right:0; top:100%; margin-top:8px; background:white; border-radius:10px; box-shadow:0 4px 12px rgba(0,0,0,0.15); padding:8px; z-index:1000; min-width: 160px;">
                            @if(isset($angkatanList) && $angkatanList->isNotEmpty())
                                @foreach($angkatanList as $ang)
                                    <a href="{{ route('alumni.export-excel', ['angkatan' => $ang]) }}" class="dropdown-item-custom" style="display:block; padding:8px 12px; color:#333; text-decoration:none; border-radius:6px; font-size:13px; font-weight:500; font-family:inherit;">Angkatan {{ $ang }}</a>
                                @endforeach
                            @else
                                <div class="dropdown-item-custom" style="color:#aaa; pointer-events:none; padding:8px 12px; font-size:13px; font-weight:500;">Belum ada data</div>
                            @endif
                        </div>
                    </div>
                    <script>
                        function toggleDropdown(id, btn) {
                            var menu = document.getElementById(id);
                            if(menu.style.display === 'none') {
                                menu.style.display = 'block';
                            } else {
                                menu.style.display = 'none';
                            }
                        }
                        document.addEventListener('click', function(e) {
                            if (!e.target.closest('#dropExportWrap')) {
                                var menu = document.getElementById('dropExport');
                                if (menu) menu.style.display = 'none';
                            }
                        });
                    </script>
                    @endif
HTML;

$content = str_replace($oldDropdown, $newDropdown, $content);

// Add ID to total data badge
$oldBadge = '<span style="background: #e2e8f0; color: #475569; padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: 600;">';
$newBadge = '<span id="totalDataBadge" style="background: #e2e8f0; color: #475569; padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: 600;">';
$content = str_replace($oldBadge, $newBadge, $content);

// Remove the old downloadExcel JS function since it's now handled natively by href
$oldJS = <<<'HTML'
            <script>
                function downloadExcel(angkatan) {
                    window.location.href = "{{ route('alumni.export-excel') }}?angkatan=" + angkatan;
                }
            </script>
HTML;
$content = str_replace($oldJS, '', $content);


// Update applyResults and restoreOriginal function
$applyOld = <<<'JS'
        function applyResults(data, q) {
            if (!mobileList) return;

            if (data.length === 0) {
JS;
$applyNew = <<<'JS'
        function applyResults(data, q) {
            if (!mobileList) return;
            
            let badge = document.getElementById('totalDataBadge');
            if(badge) badge.textContent = 'Total: ' + data.length + ' Data';

            if (data.length === 0) {
JS;
$content = str_replace($applyOld, $applyNew, $content);

$restoreOld = <<<'JS'
        function restoreOriginal() {
            
            if (mobileList) mobileList.innerHTML = origCards;
        }
JS;
$restoreNew = <<<'JS'
        function restoreOriginal() {
            let badge = document.getElementById('totalDataBadge');
            if(badge) badge.textContent = 'Total: {{ $alumnis instanceof \Illuminate\Pagination\LengthAwarePaginator ? $alumnis->total() : $alumnis->count() }} Data';
            if (mobileList) mobileList.innerHTML = origCards;
        }
JS;
$content = str_replace($restoreOld, $restoreNew, $content);

file_put_contents('resources/views/alumni/index.blade.php', $content);
echo "Done replacing.";
?>
