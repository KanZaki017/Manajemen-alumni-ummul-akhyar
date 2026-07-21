<?php
$content = file_get_contents('resources/views/alumni/index.blade.php');

// 1. DELETE THE ORIGINAL MOBILE FAB BUTTON (which is causing the vertical box issue)
$oldFabPattern = '/<!-- - FAB \(mobile admin only\) - -->\s*@if\(Auth::user\(\)->isAdmin\(\)\)\s*<button onclick="openAlumniModal\(\'add\'\)" class="fab-btn" title="Tambah Alumni">\s*<i class="bi bi-plus-lg"><\/i>\s*<\/button>\s*@endif/';
$content = preg_replace($oldFabPattern, '', $content);

// 2. FIX SCROLLING (Change .content-area overflow: hidden to overflow-y: auto)
$content = str_replace(
    ".content-area {\n            flex: 1;\n            display: flex;\n            flex-direction: column;\n            overflow: hidden;",
    ".content-area {\n            flex: 1;\n            display: flex;\n            flex-direction: column;\n            overflow-y: auto;",
    $content
);

// 3. REMOVE BADGE FROM DAFTAR ALUMNI AND MAKE IT NORMAL TEXT
$oldTitleHtml = <<<'HTML'
                    <div style="display: flex; align-items: center; gap: 12px;">
                        <h5 style="margin:0; font-weight:700; color:#1a1a1a;">Daftar Alumni</h5>
                        <span id="totalDataBadge" style="background: #e2e8f0; color: #475569; padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: 600;">
                            Total: {{ $alumnis instanceof \Illuminate\Pagination\LengthAwarePaginator ? $alumnis->total() : $alumnis->count() }} Data
                        </span>
                    </div>
HTML;
$newTitleHtml = <<<'HTML'
                    <div style="display: flex; align-items: center;">
                        <h5 style="margin:0; font-weight:700; color:#1a1a1a; font-size:16px;">
                            Daftar Alumni : <span id="totalDataBadge">{{ $alumnis instanceof \Illuminate\Pagination\LengthAwarePaginator ? $alumnis->total() : $alumnis->count() }} Data</span>
                        </h5>
                    </div>
HTML;
$content = str_replace($oldTitleHtml, $newTitleHtml, $content);

// Update JS for dynamic total data
$oldJsBadge = "if(badge) badge.textContent = 'Total: ' + data.length + ' Data';";
$newJsBadge = "if(badge) badge.textContent = data.length + ' Data';";
$content = str_replace($oldJsBadge, $newJsBadge, $content);

file_put_contents('resources/views/alumni/index.blade.php', $content);
echo "Issues fixed.";
?>
