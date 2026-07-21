<?php
$content = file_get_contents('resources/views/admin/index.blade.php');
$oldDataKosong = '<div class="p-4 text-center text-muted">Data Kosong</div>';
$newDataKosong = <<<HTML
                            <div class="alumni-card" style="justify-content:center; padding:30px;">
                                <div class="text-center text-muted" style="font-weight:600; font-size:16px;">Data Kosong</div>
                            </div>
HTML;
$content = str_replace($oldDataKosong, $newDataKosong, $content);
file_put_contents('resources/views/admin/index.blade.php', $content);
echo "Data Kosong updated.\n";
?>
